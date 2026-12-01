<?php
declare(strict_types=1);

const IMAGE_MAX_BYTES = 15 * 1024 * 1024; // 15 MB per photo
const IMAGE_ALLOWED_MIME = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

/**
 * Validate an uploaded image, auto-rotate it, resize it and save it as WebP.
 * Returns ['file' => path, 'thumb' => path, 'width' => int, 'height' => int].
 *
 * @param array  $upload  One entry from $_FILES
 * @param string $folder  Sub-folder inside /uploads (e.g. "gallery")
 * @param int    $maxSize Longest edge of the large image
 * @param int    $thumbSize Longest edge of the thumbnail (0 = no thumbnail)
 */
function process_image_upload(array $upload, string $folder, int $maxSize = 2000, int $thumbSize = 800): array
{
    if (($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new RuntimeException(upload_error_message((int) ($upload['error'] ?? UPLOAD_ERR_NO_FILE)));
    }
    if (!is_uploaded_file($upload['tmp_name']) && PHP_SAPI !== 'cli') {
        throw new RuntimeException('Invalid upload.');
    }
    if ($upload['size'] > IMAGE_MAX_BYTES) {
        throw new RuntimeException('The image is larger than 15 MB.');
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($upload['tmp_name']) ?: '';
    if (!in_array($mime, IMAGE_ALLOWED_MIME, true)) {
        throw new RuntimeException('Only JPG, PNG, WebP or GIF images are allowed.');
    }
    $info = @getimagesize($upload['tmp_name']);
    if (!$info) {
        throw new RuntimeException('This file is not a valid image.');
    }

    @ini_set('memory_limit', '512M');

    $src = match ($mime) {
        'image/jpeg' => @imagecreatefromjpeg($upload['tmp_name']),
        'image/png'  => @imagecreatefrompng($upload['tmp_name']),
        'image/webp' => @imagecreatefromwebp($upload['tmp_name']),
        'image/gif'  => @imagecreatefromgif($upload['tmp_name']),
    };
    if (!$src) {
        throw new RuntimeException('The image could not be read.');
    }

    // Respect phone camera rotation
    if ($mime === 'image/jpeg' && function_exists('exif_read_data')) {
        $exif = @exif_read_data($upload['tmp_name']);
        $orientation = (int) ($exif['Orientation'] ?? 1);
        $src = match ($orientation) {
            3 => imagerotate($src, 180, 0),
            6 => imagerotate($src, -90, 0),
            8 => imagerotate($src, 90, 0),
            default => $src,
        };
    }

    $dir = ROOT . '/uploads/' . trim($folder, '/') . '/' . date('Y/m');
    if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
        throw new RuntimeException('Could not create the uploads folder. Check folder permissions.');
    }

    $name = bin2hex(random_bytes(8));
    $large = save_resized($src, $dir . '/' . $name . '.webp', $maxSize, 82);
    $result = [
        'file'   => relative_upload_path($dir . '/' . $name . '.webp'),
        'thumb'  => null,
        'width'  => $large[0],
        'height' => $large[1],
    ];
    if ($thumbSize > 0) {
        save_resized($src, $dir . '/' . $name . '-thumb.webp', $thumbSize, 78);
        $result['thumb'] = relative_upload_path($dir . '/' . $name . '-thumb.webp');
    }
    imagedestroy($src);
    return $result;
}

/** @return array{0:int,1:int} */
function save_resized(GdImage $src, string $dest, int $max, int $quality): array
{
    $w = imagesx($src);
    $h = imagesy($src);
    $scale = min(1, $max / max($w, $h));
    $nw = max(1, (int) round($w * $scale));
    $nh = max(1, (int) round($h * $scale));

    $dst = imagecreatetruecolor($nw, $nh);
    imagealphablending($dst, false);
    imagesavealpha($dst, true);
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);

    if (!imagewebp($dst, $dest, $quality)) {
        imagedestroy($dst);
        throw new RuntimeException('Could not save the image.');
    }
    imagedestroy($dst);
    return [$nw, $nh];
}

function relative_upload_path(string $absolute): string
{
    return '/' . ltrim(str_replace('\\', '/', substr($absolute, strlen(ROOT))), '/');
}

/** Delete an uploaded file only if it is inside /uploads */
function delete_upload(?string $path): void
{
    if (!$path || !str_starts_with($path, '/uploads/')) {
        return;
    }
    $real = realpath(ROOT . $path);
    $base = realpath(ROOT . '/uploads');
    if ($real && $base && str_starts_with($real, $base) && is_file($real)) {
        @unlink($real);
    }
}

function upload_error_message(int $code): string
{
    return match ($code) {
        UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'The file is larger than the server allows.',
        UPLOAD_ERR_PARTIAL => 'The upload was interrupted. Please try again.',
        UPLOAD_ERR_NO_FILE => 'No file was selected.',
        default => 'The upload failed. Please try again.',
    };
}

/** Normalise $_FILES['x'] with multiple files into a list */
function normalize_files(array $files): array
{
    if (!is_array($files['name'] ?? null)) {
        return [$files];
    }
    $out = [];
    foreach ($files['name'] as $i => $name) {
        $out[] = [
            'name'     => $name,
            'type'     => $files['type'][$i],
            'tmp_name' => $files['tmp_name'][$i],
            'error'    => $files['error'][$i],
            'size'     => $files['size'][$i],
        ];
    }
    return $out;
}
