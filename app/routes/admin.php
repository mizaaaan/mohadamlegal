<?php
declare(strict_types=1);

function admin_view(string $name, array $data = []): void
{
    header('X-Robots-Tag: noindex, nofollow');
    view('admin/' . $name, $data, 'admin/layout');
}

function admin_dispatch(string $path): void
{
    header('Cache-Control: no-store');

    if ($path === '/admin/setup') {
        admin_setup();
        return;
    }
    if (!q_value('SELECT COUNT(*) FROM users')) {
        redirect(url('admin/setup'));
    }
    if ($path === '/admin/login') {
        admin_login();
        return;
    }
    if ($path === '/admin/logout') {
        if (is_post()) {
            verify_csrf();
            logout();
        }
        redirect(url('admin/login'));
    }

    require_login();

    switch (true) {
        case $path === '/admin':
            admin_dashboard();
            return;
        case $path === '/admin/sample-content':
            admin_sample_content();
            return;
        case $path === '/admin/articles':
            admin_articles();
            return;
        case $path === '/admin/articles/new':
            admin_article_form(null);
            return;
        case (bool) preg_match('~^/admin/articles/(\d+)$~', $path, $m):
            admin_article_form((int) $m[1]);
            return;
        case (bool) preg_match('~^/admin/articles/(\d+)/delete$~', $path, $m):
            admin_article_delete((int) $m[1]);
            return;
        case $path === '/admin/upload-image':
            admin_editor_upload();
            return;
        case $path === '/admin/gallery':
            admin_gallery();
            return;
        case $path === '/admin/gallery/upload':
            admin_gallery_upload();
            return;
        case $path === '/admin/gallery/reorder':
            admin_gallery_reorder();
            return;
        case (bool) preg_match('~^/admin/gallery/(\d+)$~', $path, $m):
            admin_gallery_update((int) $m[1]);
            return;
        case (bool) preg_match('~^/admin/gallery/(\d+)/delete$~', $path, $m):
            admin_gallery_delete((int) $m[1]);
            return;
        case $path === '/admin/messages':
            admin_messages();
            return;
        case (bool) preg_match('~^/admin/messages/(\d+)$~', $path, $m):
            admin_message((int) $m[1]);
            return;
        case $path === '/admin/settings':
            admin_settings();
            return;
    }
    abort(404);
}

/* ------------------------------------------------------------------ */
/*  Setup & authentication                                            */
/* ------------------------------------------------------------------ */

function admin_setup(): void
{
    if (!schema_installed()) {
        install_schema();
    }
    migrate_schema();
    if (q_value('SELECT COUNT(*) FROM users')) {
        redirect(url('admin/login'));
    }

    $errors = [];
    if (is_post()) {
        verify_csrf();
        $name  = trim((string) ($_POST['name'] ?? ''));
        $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
        $pass  = (string) ($_POST['password'] ?? '');
        $pass2 = (string) ($_POST['password_confirm'] ?? '');

        if ($name === '') {
            $errors[] = 'Please enter a name.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email.';
        }
        if (strlen($pass) < 10) {
            $errors[] = 'The password must be at least 10 characters.';
        }
        if ($pass !== $pass2) {
            $errors[] = 'The passwords do not match.';
        }

        if (!$errors) {
            q('INSERT INTO users (name, email, password_hash, created_at) VALUES (?, ?, ?, ?)',
                [$name, $email, password_hash($pass, PASSWORD_DEFAULT), now()]);
            if (!empty($_POST['demo'])) {
                seed_demo_content();
            }
            attempt_login($email, $pass);
            flash('success', 'Welcome! Your website is ready.');
            redirect(url('admin'));
        }
    }
    admin_view('setup', ['title' => 'Setup', 'errors' => $errors, 'bare' => true]);
}

function admin_login(): void
{
    if (current_user()) {
        redirect(url('admin'));
    }
    $error = null;
    if (is_post()) {
        verify_csrf();
        if (too_many_attempts()) {
            $error = 'Too many attempts. Please wait ' . LOGIN_WINDOW_MINUTES . ' minutes and try again.';
        } elseif (attempt_login((string) ($_POST['email'] ?? ''), (string) ($_POST['password'] ?? ''))) {
            $to = $_SESSION['intended'] ?? url('admin');
            unset($_SESSION['intended']);
            redirect(str_starts_with($to, '/admin') ? $to : url('admin'));
        } else {
            $error = 'The email or password is incorrect.';
        }
    }
    admin_view('login', ['title' => 'Sign in', 'error' => $error, 'bare' => true]);
}

/* ------------------------------------------------------------------ */
/*  Dashboard                                                          */
/* ------------------------------------------------------------------ */

function admin_dashboard(): void
{
    admin_view('dashboard', [
        'title'     => 'Dashboard',
        'stats'     => [
            'published' => (int) q_value("SELECT COUNT(*) FROM articles WHERE status = 'published'"),
            'drafts'    => (int) q_value("SELECT COUNT(*) FROM articles WHERE status = 'draft'"),
            'photos'    => (int) q_value('SELECT COUNT(*) FROM gallery'),
            'unread'    => (int) q_value('SELECT COUNT(*) FROM messages WHERE is_read = 0'),
        ],
        'articles'  => q_all('SELECT id, title, status, updated_at FROM articles ORDER BY updated_at DESC LIMIT 5'),
        'messages'  => q_all('SELECT id, name, subject, is_read, created_at FROM messages ORDER BY created_at DESC LIMIT 5'),
    ]);
}

/** Adds sample articles and/or photos, only where none exist yet */
function admin_sample_content(): void
{
    if (!is_post()) {
        abort(405);
    }
    verify_csrf();
    $noArticles = !(int) q_value('SELECT COUNT(*) FROM articles');
    $noPhotos = !(int) q_value('SELECT COUNT(*) FROM gallery');
    if ($noArticles || $noPhotos) {
        seed_demo_content($noArticles, $noPhotos);
        flash('success', 'Sample content added. Replace or delete it whenever you are ready.');
    }
    redirect(url('admin'));
}

/* ------------------------------------------------------------------ */
/*  Articles                                                           */
/* ------------------------------------------------------------------ */

function admin_articles(): void
{
    $status = (string) ($_GET['status'] ?? '');
    $sql = 'SELECT id, title, slug, category, status, featured, published_at, updated_at, cover FROM articles';
    $params = [];
    if (in_array($status, ['draft', 'published'], true)) {
        $sql .= ' WHERE status = ?';
        $params[] = $status;
    }
    $sql .= ' ORDER BY COALESCE(published_at, created_at) DESC';
    admin_view('articles', ['title' => 'Articles', 'articles' => q_all($sql, $params), 'status' => $status]);
}

function admin_article_form(?int $id): void
{
    $article = $id ? q_one('SELECT * FROM articles WHERE id = ?', [$id]) : null;
    if ($id && !$article) {
        abort(404);
    }
    $errors = [];

    if (is_post()) {
        verify_csrf();
        $data = [
            'title'            => trim((string) ($_POST['title'] ?? '')),
            'slug'             => trim((string) ($_POST['slug'] ?? '')),
            'excerpt'          => trim((string) ($_POST['excerpt'] ?? '')),
            'body'             => sanitize_html((string) ($_POST['body'] ?? '')),
            'category'         => trim((string) ($_POST['category'] ?? '')),
            'status'           => ($_POST['status'] ?? 'draft') === 'published' ? 'published' : 'draft',
            'featured'         => !empty($_POST['featured']) ? 1 : 0,
            'meta_title'       => trim((string) ($_POST['meta_title'] ?? '')),
            'meta_description' => trim((string) ($_POST['meta_description'] ?? '')),
            'published_at'     => trim((string) ($_POST['published_at'] ?? '')),
            // Arabic version (optional)
            'title_ar'            => trim((string) ($_POST['title_ar'] ?? '')),
            'excerpt_ar'          => trim((string) ($_POST['excerpt_ar'] ?? '')),
            'body_ar'             => sanitize_html((string) ($_POST['body_ar'] ?? '')),
            'meta_title_ar'       => trim((string) ($_POST['meta_title_ar'] ?? '')),
            'meta_description_ar' => trim((string) ($_POST['meta_description_ar'] ?? '')),
        ];

        $hasBody = fn (string $html) => trim(strip_tags($html, '<img>')) !== '';
        if (!$hasBody($data['body_ar'])) {
            $data['body_ar'] = '';
        }
        if ($data['title'] === '' && $data['title_ar'] === '') {
            $errors[] = 'Please add a title (in English, Arabic or both).';
        }
        if (!$hasBody($data['body']) && !$hasBody($data['body_ar'])) {
            $errors[] = 'The article body is empty.';
        }
        if ($data['title_ar'] !== '' && !$hasBody($data['body_ar'])) {
            $errors[] = 'The Arabic version has a title but no text. Write the Arabic text or clear the Arabic title.';
        }
        // Arabic-only article: the English columns fall back to the Arabic text
        if ($data['title'] === '' && $data['title_ar'] !== '') {
            $data['title'] = $data['title_ar'];
        }
        if (!$hasBody($data['body']) && $hasBody($data['body_ar'])) {
            $data['body'] = $data['body_ar'];
            $data['excerpt'] = $data['excerpt'] ?: $data['excerpt_ar'];
        }

        $data['slug'] = slugify($data['slug'] !== '' ? $data['slug'] : $data['title']);
        $base = $data['slug'];
        $n = 2;
        while (q_value('SELECT id FROM articles WHERE slug = ? AND id <> ?', [$data['slug'], $id ?? 0])) {
            $data['slug'] = $base . '-' . $n++;
        }

        $publishedAt = $data['published_at'] !== '' ? strtotime($data['published_at']) : false;
        $data['published_at'] = $publishedAt ? date('Y-m-d H:i:s', $publishedAt)
            : ($data['status'] === 'published' ? ($article['published_at'] ?? now()) : ($article['published_at'] ?? null));

        $cover = $article['cover'] ?? null;
        if (!empty($_POST['remove_cover'])) {
            delete_upload($cover);
            $cover = null;
        }
        if (!empty($_FILES['cover']['name'])) {
            try {
                $img = process_image_upload($_FILES['cover'], 'articles', 1800, 0);
                delete_upload($article['cover'] ?? null);
                $cover = $img['file'];
            } catch (RuntimeException $e) {
                $errors[] = 'Cover image: ' . $e->getMessage();
            }
        }

        if (!$errors) {
            $values = [
                $data['title'], $data['slug'], mb_substr($data['excerpt'], 0, 500), $data['body'], $cover,
                $data['category'] ?: null, $data['status'], $data['featured'],
                mb_substr($data['meta_title'], 0, 255) ?: null, mb_substr($data['meta_description'], 0, 320) ?: null,
                $data['published_at'], now(),
                mb_substr($data['title_ar'], 0, 255) ?: null, mb_substr($data['excerpt_ar'], 0, 500) ?: null, $data['body_ar'] ?: null,
                mb_substr($data['meta_title_ar'], 0, 255) ?: null, mb_substr($data['meta_description_ar'], 0, 320) ?: null,
            ];
            if ($article) {
                q('UPDATE articles SET title=?, slug=?, excerpt=?, body=?, cover=?, category=?, status=?, featured=?, meta_title=?, meta_description=?, published_at=?, updated_at=?, title_ar=?, excerpt_ar=?, body_ar=?, meta_title_ar=?, meta_description_ar=? WHERE id=?',
                    [...$values, $article['id']]);
                $savedId = (int) $article['id'];
            } else {
                q('INSERT INTO articles (title, slug, excerpt, body, cover, category, status, featured, meta_title, meta_description, published_at, updated_at, title_ar, excerpt_ar, body_ar, meta_title_ar, meta_description_ar, created_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                    [...$values, now()]);
                $savedId = (int) db()->lastInsertId();
            }
            flash('success', $data['status'] === 'published' ? 'Article published.' : 'Draft saved.');
            redirect(url('admin/articles/' . $savedId));
        }
        $article = array_merge($article ?? [], $data, ['cover' => $cover]);
    }

    $categories = array_column(q_all("SELECT DISTINCT category FROM articles WHERE category IS NOT NULL AND category <> '' ORDER BY category"), 'category');
    admin_view('article-form', [
        'title'      => $id ? 'Edit article' : 'New article',
        'editor'     => true,
        'article'    => $article,
        'errors'     => $errors,
        'categories' => array_values(array_unique(array_merge($categories, ['Arbitration', 'Commercial', 'Governance', 'Transfers', 'News']))),
    ]);
}

function admin_article_delete(int $id): void
{
    if (!is_post()) {
        abort(405);
    }
    verify_csrf();
    $article = q_one('SELECT * FROM articles WHERE id = ?', [$id]);
    if ($article) {
        delete_upload($article['cover']);
        q('DELETE FROM articles WHERE id = ?', [$id]);
        flash('success', 'Article deleted.');
    }
    redirect(url('admin/articles'));
}

/** Image upload from inside the article editor (returns JSON) */
function admin_editor_upload(): void
{
    if (!is_post()) {
        abort(405);
    }
    verify_csrf();
    try {
        $img = process_image_upload($_FILES['image'] ?? [], 'articles', 1600, 0);
        json_response(['url' => $img['file']]);
    } catch (RuntimeException $e) {
        json_response(['error' => $e->getMessage()], 422);
    }
}

/* ------------------------------------------------------------------ */
/*  Gallery                                                            */
/* ------------------------------------------------------------------ */

function admin_gallery(): void
{
    $items = q_all('SELECT * FROM gallery ORDER BY sort_order ASC, id DESC');
    $albums = array_values(array_unique(array_filter(array_merge(
        array_map(fn ($i) => (string) $i['album'], $items),
        ['Awards', 'Conferences', 'Events', 'Lectures']
    ))));
    sort($albums);
    admin_view('gallery', ['title' => 'Gallery', 'items' => $items, 'albums' => $albums]);
}

function admin_gallery_upload(): void
{
    if (!is_post()) {
        abort(405);
    }
    verify_csrf();
    $album = trim((string) ($_POST['album'] ?? '')) ?: null;
    $files = isset($_FILES['photos']) ? normalize_files($_FILES['photos']) : [];
    if (!$files) {
        json_response(['error' => 'No file received. The photo may be larger than the server upload limit.'], 422);
    }

    // New photos go to the top
    $min = (int) (q_value('SELECT MIN(sort_order) FROM gallery') ?? 0);
    $saved = [];
    $errors = [];
    foreach ($files as $file) {
        try {
            $img = process_image_upload($file, 'gallery', 2200, 900);
            $caption = pathinfo((string) $file['name'], PATHINFO_FILENAME);
            $caption = ucfirst(trim(preg_replace('/[_\-]+/', ' ', $caption) ?? ''));
            $caption = preg_match('/^(img|dsc|image|photo|whatsapp|pxl)?\s?[\d\s]+/i', $caption) ? '' : mb_substr($caption, 0, 200);
            q('INSERT INTO gallery (file, thumb, width, height, caption, album, sort_order, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                [$img['file'], $img['thumb'], $img['width'], $img['height'], $caption ?: null, $album, --$min, now()]);
            $saved[] = ['id' => (int) db()->lastInsertId(), 'thumb' => $img['thumb'], 'caption' => $caption, 'album' => $album];
        } catch (RuntimeException $e) {
            $errors[] = $file['name'] . ': ' . $e->getMessage();
        }
    }
    json_response(['saved' => $saved, 'errors' => $errors], $saved ? 200 : 422);
}

function admin_gallery_reorder(): void
{
    if (!is_post()) {
        abort(405);
    }
    verify_csrf();
    $ids = json_decode((string) file_get_contents('php://input'), true)['ids'] ?? ($_POST['ids'] ?? []);
    if (!is_array($ids)) {
        json_response(['error' => 'Invalid data'], 422);
    }
    db()->beginTransaction();
    foreach (array_values($ids) as $pos => $id) {
        q('UPDATE gallery SET sort_order = ? WHERE id = ?', [$pos, (int) $id]);
    }
    db()->commit();
    json_response(['ok' => true]);
}

function admin_gallery_update(int $id): void
{
    if (!is_post()) {
        abort(405);
    }
    verify_csrf();
    q('UPDATE gallery SET caption = ?, caption_ar = ?, album = ? WHERE id = ?', [
        mb_substr(trim((string) ($_POST['caption'] ?? '')), 0, 255) ?: null,
        mb_substr(trim((string) ($_POST['caption_ar'] ?? '')), 0, 255) ?: null,
        mb_substr(trim((string) ($_POST['album'] ?? '')), 0, 80) ?: null,
        $id,
    ]);
    if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
        json_response(['ok' => true]);
    }
    flash('success', 'Photo updated.');
    redirect(url('admin/gallery'));
}

function admin_gallery_delete(int $id): void
{
    if (!is_post()) {
        abort(405);
    }
    verify_csrf();
    $item = q_one('SELECT * FROM gallery WHERE id = ?', [$id]);
    if ($item) {
        delete_upload($item['file']);
        delete_upload($item['thumb']);
        q('DELETE FROM gallery WHERE id = ?', [$id]);
    }
    if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
        json_response(['ok' => true]);
    }
    flash('success', 'Photo deleted.');
    redirect(url('admin/gallery'));
}

/* ------------------------------------------------------------------ */
/*  Messages                                                           */
/* ------------------------------------------------------------------ */

function admin_messages(): void
{
    admin_view('messages', [
        'title'    => 'Messages',
        'messages' => q_all('SELECT * FROM messages ORDER BY created_at DESC LIMIT 500'),
    ]);
}

function admin_message(int $id): void
{
    $message = q_one('SELECT * FROM messages WHERE id = ?', [$id]);
    if (!$message) {
        abort(404);
    }
    if (is_post()) {
        verify_csrf();
        $action = $_POST['action'] ?? '';
        if ($action === 'delete') {
            q('DELETE FROM messages WHERE id = ?', [$id]);
            flash('success', 'Message deleted.');
            redirect(url('admin/messages'));
        }
        if ($action === 'unread') {
            q('UPDATE messages SET is_read = 0 WHERE id = ?', [$id]);
            redirect(url('admin/messages'));
        }
    }
    if (!$message['is_read']) {
        q('UPDATE messages SET is_read = 1 WHERE id = ?', [$id]);
    }
    admin_view('message', ['title' => 'Message', 'message' => $message]);
}

/* ------------------------------------------------------------------ */
/*  Settings                                                           */
/* ------------------------------------------------------------------ */

function admin_settings(): void
{
    $errors = [];
    if (is_post()) {
        verify_csrf();
        $section = $_POST['section'] ?? 'site';

        if ($section === 'site') {
            $keys = ['site_name', 'site_title', 'tagline', 'meta_description', 'email', 'phone', 'whatsapp', 'address',
                     'office_hours', 'linkedin', 'instagram', 'x', 'notify_email', 'years', 'cases', 'clubs', 'countries',
                     'site_name_ar', 'site_title_ar', 'tagline_ar', 'meta_description_ar', 'address_ar', 'office_hours_ar'];
            foreach ($keys as $k) {
                save_setting($k, mb_substr(trim((string) ($_POST[$k] ?? '')), 0, 1000));
            }
            $chosen = (string) ($_POST['theme'] ?? 'champagne');
            save_setting('theme', isset(themes()[$chosen]) ? $chosen : 'champagne');
            if (!empty($_POST['remove_portrait'])) {
                delete_upload(setting('portrait'));
                save_setting('portrait', '');
            }
            if (!empty($_FILES['portrait']['name'])) {
                try {
                    $img = process_image_upload($_FILES['portrait'], 'site', 1600, 0);
                    delete_upload(setting('portrait'));
                    save_setting('portrait', $img['file']);
                } catch (RuntimeException $e) {
                    $errors[] = 'Portrait: ' . $e->getMessage();
                }
            }
            if (!$errors) {
                flash('success', 'Settings saved.');
                redirect(url('admin/settings'));
            }
        }

        if ($section === 'account') {
            $user = q_one('SELECT * FROM users WHERE id = ?', [current_user()['id']]);
            $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
            $name = trim((string) ($_POST['name'] ?? ''));
            $current = (string) ($_POST['current_password'] ?? '');
            $new = (string) ($_POST['new_password'] ?? '');

            if (!password_verify($current, $user['password_hash'])) {
                $errors[] = 'Your current password is incorrect.';
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Please enter a valid email.';
            }
            if ($new !== '' && strlen($new) < 10) {
                $errors[] = 'The new password must be at least 10 characters.';
            }
            if ($new !== '' && $new !== (string) ($_POST['new_password_confirm'] ?? '')) {
                $errors[] = 'The new passwords do not match.';
            }
            if (!$errors) {
                q('UPDATE users SET name = ?, email = ? WHERE id = ?', [$name ?: $user['name'], $email, $user['id']]);
                if ($new !== '') {
                    q('UPDATE users SET password_hash = ? WHERE id = ?', [password_hash($new, PASSWORD_DEFAULT), $user['id']]);
                    session_regenerate_id(true);
                }
                flash('success', 'Account updated.');
                redirect(url('admin/settings') . '#account');
            }
        }
    }
    admin_view('settings', ['title' => 'Settings', 'errors' => $errors, 's' => settings(), 'user' => current_user()]);
}
