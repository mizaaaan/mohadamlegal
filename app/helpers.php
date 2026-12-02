<?php
declare(strict_types=1);

function config(string $key, $default = null)
{
    $value = $GLOBALS['config'];
    foreach (explode('.', $key) as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return $default;
        }
        $value = $value[$part];
    }
    return $value;
}

/** HTML-escape */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Absolute-path URL inside the site */
function url(string $path = ''): string
{
    return '/' . ltrim($path, '/');
}

function full_url(string $path = ''): string
{
    return rtrim((string) config('base_url', ''), '/') . url($path);
}

/** Cache-busted asset URL */
function asset(string $path): string
{
    $file = ROOT . '/assets/' . ltrim($path, '/');
    $v = is_file($file) ? filemtime($file) : 1;
    return url('assets/' . ltrim($path, '/')) . '?v=' . $v;
}

function redirect(string $to, int $code = 302): never
{
    header('Location: ' . $to, true, $code);
    exit;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function json_response($data, int $code = 200): never
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Render a view. Variables are extracted into the view scope.
 * Public pages are wrapped in the site layout; admin pages in the admin layout.
 */
function view(string $name, array $data = [], ?string $layout = 'layout'): void
{
    extract($data, EXTR_SKIP);
    ob_start();
    require APP . '/views/' . $name . '.php';
    $content = ob_get_clean();
    if ($layout === null) {
        echo $content;
        return;
    }
    require APP . '/views/' . $layout . '.php';
}

function slugify(string $text): string
{
    $text = mb_strtolower(trim($text));
    $text = str_replace(["'", '’', '‘', '`'], '', $text);
    $text = preg_replace('~[^\pL\pN]+~u', '-', $text) ?? '';
    $text = trim($text, '-');
    if (function_exists('iconv')) {
        $converted = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
        if ($converted !== false && $converted !== '') {
            $text = preg_replace('~[^a-z0-9-]+~', '', strtolower($converted)) ?? $text;
        }
    }
    $text = preg_replace('~-+~', '-', $text) ?? '';
    return $text !== '' ? substr($text, 0, 90) : 'article-' . time();
}

function reading_time(string $html): int
{
    $words = str_word_count(strip_tags($html));
    return max(1, (int) round($words / 220));
}

function format_date(?string $date, string $format = 'j F Y'): string
{
    if (!$date) {
        return '';
    }
    $ts = strtotime($date);
    return $ts ? date($format, $ts) : '';
}

function excerpt(string $html, int $length = 180): string
{
    $text = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($html), ENT_QUOTES, 'UTF-8')) ?? '');
    if (mb_strlen($text) <= $length) {
        return $text;
    }
    return rtrim(mb_substr($text, 0, $length), " ,.;:") . '…';
}

/* ---------------- Flash messages ---------------- */

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function take_flashes(): array
{
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}

/* ---------------- Old input (forms) ---------------- */

function old(string $key, string $default = ''): string
{
    return (string) ($_SESSION['old'][$key] ?? $default);
}

function remember_input(array $input): void
{
    $_SESSION['old'] = $input;
}

function clear_old(): void
{
    unset($_SESSION['old']);
}

/* ---------------- CSRF ---------------- */

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = $_POST['_csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(419);
        if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
            json_response(['error' => 'Your session expired. Please refresh the page.'], 419);
        }
        exit('Your session expired. Please go back, refresh the page and try again.');
    }
}

/* ---------------- Settings ---------------- */

function settings(): array
{
    static $cache = null;
    if ($cache === null) {
        $cache = default_settings();
        try {
            foreach (db()->query('SELECT setting_key, setting_value FROM settings')->fetchAll() as $row) {
                $cache[$row['setting_key']] = $row['setting_value'];
            }
        } catch (Throwable $e) {
            // Tables may not exist yet (before setup)
        }
    }
    return $cache;
}

function setting(string $key, string $default = ''): string
{
    $s = settings();
    return isset($s[$key]) && $s[$key] !== '' ? (string) $s[$key] : $default;
}

function default_settings(): array
{
    return [
        'site_name'        => 'Mohammad Adam',
        'site_title'       => 'Sports Lawyer & Legal Advisor',
        'tagline'          => 'Protecting the game. Advancing the athlete.',
        'meta_description' => 'Mohammad Adam is a sports lawyer and legal advisor to a Qatar sports club, specialising in player contracts, transfers, sports arbitration and club governance.',
        'email'            => 'contact@mohaddam.com',
        'phone'            => '+974 0000 0000',
        'whatsapp'         => '',
        'address'          => 'Doha, State of Qatar',
        'office_hours'     => 'Sunday – Thursday, 9:00 – 17:00',
        'linkedin'         => '',
        'instagram'        => '',
        'x'                => '',
        'notify_email'     => '',
        'portrait'         => '',
        // Arabic versions (used on /ar pages)
        'site_name_ar'        => 'محمد آدم',
        'site_title_ar'       => 'محامٍ رياضي ومستشار قانوني',
        'tagline_ar'          => 'نحمي اللعبة، ونرتقي بالرياضي.',
        'meta_description_ar' => 'محمد آدم محامٍ رياضي ومستشار قانوني لنادٍ رياضي في قطر، متخصص في عقود اللاعبين والانتقالات والتحكيم الرياضي وحوكمة الأندية.',
        'address_ar'          => 'الدوحة، دولة قطر',
        'office_hours_ar'     => 'الأحد – الخميس، 9:00 – 17:00',
        'years'            => '10',
        'cases'            => '150',
        'clubs'            => '25',
        'countries'        => '12',
    ];
}

/* ---------------- Misc ---------------- */

function client_ip(): string
{
    return substr((string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'), 0, 45);
}

function now(): string
{
    return date('Y-m-d H:i:s');
}

function active(string $path, string $current): string
{
    if ($path === '/') {
        return $current === '/' ? ' is-active' : '';
    }
    return str_starts_with($current, $path) ? ' is-active' : '';
}

function abort(int $code = 404): never
{
    http_response_code($code);
    view('404', ['pageTitle' => t('404.title'), 'bodyClass' => 'page-404']);
    exit;
}

/* ---------------- Colour themes ---------------- */

/** name => [label, background swatch, accent swatch] */
function themes(): array
{
    return [
        'champagne' => ['Champagne (original)', '#0b0d10', '#c6a15b'],
        'royal'     => ['Royal Gold', '#050505', '#d4af37'],
        'maroon'    => ['Qatar Maroon', '#300c18', '#d9b25f'],
        'emerald'   => ['Emerald', '#0a2920', '#d6b25e'],
        'platinum'  => ['Midnight Platinum', '#111a2f', '#e6eaf0'],
    ];
}

/**
 * Active theme. "?theme=name" starts a colour preview for this visitor only
 * (stored in a cookie); "?theme=reset" ends it. Otherwise the theme chosen
 * in Dashboard → Settings is used.
 */
function current_theme(): string
{
    static $theme = null;
    if ($theme !== null) {
        return $theme;
    }
    $saved = setting('theme', 'champagne');
    $theme = isset(themes()[$saved]) ? $saved : 'champagne';

    $q = $_GET['theme'] ?? null;
    if (is_string($q)) {
        if ($q === 'reset') {
            setcookie('ma_theme', '', ['expires' => time() - 3600, 'path' => '/', 'samesite' => 'Lax']);
            unset($_COOKIE['ma_theme']);
        } elseif (isset(themes()[$q])) {
            setcookie('ma_theme', $q, ['expires' => time() + 86400 * 30, 'path' => '/', 'samesite' => 'Lax']);
            $_COOKIE['ma_theme'] = $q;
        }
    }
    if (isset($_GET['themes']) && empty($_COOKIE['ma_theme'])) {
        setcookie('ma_theme', $theme, ['expires' => time() + 86400 * 30, 'path' => '/', 'samesite' => 'Lax']);
        $_COOKIE['ma_theme'] = $theme;
    }
    $preview = $_COOKIE['ma_theme'] ?? '';
    if (is_string($preview) && isset(themes()[$preview])) {
        $theme = $preview;
    }
    return $theme;
}

function theme_preview_active(): bool
{
    current_theme();
    return isset($_COOKIE['ma_theme']) && isset(themes()[$_COOKIE['ma_theme']]);
}

/** Current URL with ?theme=... (other query parameters kept) */
function theme_url(string $name): string
{
    $path = strtok($_SERVER['REQUEST_URI'] ?? '/', '?') ?: '/';
    $qs = $_GET;
    unset($qs['themes']);
    $qs['theme'] = $name;
    return $path . '?' . http_build_query($qs);
}
