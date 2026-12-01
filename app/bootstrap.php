<?php
declare(strict_types=1);

define('ROOT', dirname(__DIR__));
define('APP', __DIR__);

$configFile = ROOT . '/config.php';
if (!is_file($configFile)) {
    http_response_code(503);
    echo '<!doctype html><meta charset="utf-8"><title>Setup required</title>'
       . '<body style="font-family:system-ui;background:#0b0d10;color:#f4efe6;display:grid;place-items:center;min-height:100vh;margin:0">'
       . '<div style="max-width:520px;padding:24px"><h1 style="font-weight:400">Almost there</h1>'
       . '<p>Copy <code>config.sample.php</code> to <code>config.php</code> and enter your database details. '
       . 'See <code>DEPLOYMENT.md</code> for step-by-step instructions.</p></div></body>';
    exit;
}

$GLOBALS['config'] = require $configFile;

if (!empty($GLOBALS['config']['debug'])) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
}

// Preview mode: keep search engines away (e.g. on a temporary domain)
if (!empty($GLOBALS['config']['noindex']) && !headers_sent()) {
    header('X-Robots-Tag: noindex, nofollow');
}

date_default_timezone_set('Asia/Qatar');
mb_internal_encoding('UTF-8');

require APP . '/helpers.php';
require APP . '/db.php';
require APP . '/auth.php';
require APP . '/sanitize.php';
require APP . '/images.php';
require APP . '/schema.php';
require APP . '/i18n.php';

// Session (secure cookie settings)
$https = (($_SERVER['HTTPS'] ?? '') !== '' && $_SERVER['HTTPS'] !== 'off')
      || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
session_name('ma_session');
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => $https,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();
