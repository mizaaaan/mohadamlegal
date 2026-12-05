<?php
/**
 * Front controller — every page request on the site comes through here.
 */
declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = '/' . trim(rawurldecode($path), '/');
$GLOBALS['current_path'] = $path;

// Built-in PHP dev server: serve real files directly
if (PHP_SAPI === 'cli-server' && $path !== '/' && is_file(__DIR__ . $path)) {
    if (preg_match('~^/(app|storage)/~', $path) || str_ends_with($path, '.php')) {
        abort(403);
    }
    return false;
}

// First run: send the visitor to the setup page
if (!schema_installed() && $path !== '/admin/setup') {
    redirect(url('admin/setup'));
}

// Upgrade the database when new columns are added (runs once per version).
// On a fresh install the setup page creates the tables and runs this itself.
if (schema_installed()) {
    migrate_schema();
}

// Language: "/ar/..." is Arabic, everything else English
set_lang('en');
if ($path === '/ar' || str_starts_with($path, '/ar/')) {
    set_lang('ar');
    $path = '/' . ltrim(substr($path, 3), '/');
    $GLOBALS['current_path'] = $path;
}

if ($path === '/admin' || str_starts_with($path, '/admin/')) {
    require APP . '/routes/admin.php';
    admin_dispatch($path);
    exit;
}

require APP . '/routes/public.php';
public_dispatch($path);
