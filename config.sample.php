<?php
/**
 * Copy this file to `config.php` (on the server, via Hostinger File Manager)
 * and fill in your real values. `config.php` is ignored by Git, so your
 * password is never pushed to GitHub and deployments never overwrite it.
 */
return [
    // Public URL of the site, without a trailing slash
    'base_url' => 'https://mohaddam.com',

    // 'mysql' on Hostinger. 'sqlite' is only for local development.
    'db' => [
        'driver'   => 'mysql',
        'host'     => 'localhost',
        'port'     => 3306,
        'name'     => 'u123456789_mohaddam',   // Hostinger: Databases -> MySQL Databases
        'user'     => 'u123456789_admin',
        'pass'     => 'CHANGE_ME',
        // 'path'  => __DIR__ . '/storage/database.sqlite', // sqlite only
    ],

    // Address that the contact form sends from (create it in Hostinger Emails)
    'mail_from' => 'no-reply@mohaddam.com',

    // Preview mode: hides the site from Google while it runs on Hostinger's
    // temporary domain. Set to false once mohaddam.com is connected.
    'noindex' => true,

    // Show detailed errors (keep false on the live site)
    'debug' => false,
];
