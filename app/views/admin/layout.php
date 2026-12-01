<?php
$current = $GLOBALS['current_path'] ?? '/admin';
$user = current_user();
$unread = $user ? (int) q_value('SELECT COUNT(*) FROM messages WHERE is_read = 0') : 0;
$flashes = take_flashes();
$links = [
    '/admin'          => ['Dashboard', '<path d="M3 13h8V3H3zM13 21h8V11h-8zM3 21h8v-6H3zM13 3v6h8V3z"/>'],
    '/admin/articles' => ['Articles', '<path d="M4 4h16v16H4z"/><path d="M8 8h8M8 12h8M8 16h5"/>'],
    '/admin/gallery'  => ['Gallery', '<rect x="3" y="3" width="18" height="18" rx="1"/><circle cx="9" cy="9" r="2"/><path d="M21 15l-5-5L5 21"/>'],
    '/admin/messages' => ['Messages', '<path d="M4 4h16v12H5.2L4 17.2z"/>'],
    '/admin/settings' => ['Settings', '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.6 1.6 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.6 1.6 0 0 0-1.8-.3 1.6 1.6 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.6 1.6 0 0 0-1-1.5 1.6 1.6 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.6 1.6 0 0 0 .3-1.8 1.6 1.6 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.6 1.6 0 0 0 1.5-1 1.6 1.6 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.6 1.6 0 0 0 1.8.3H9a1.6 1.6 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.6 1.6 0 0 0 1 1.5 1.6 1.6 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.6 1.6 0 0 0-.3 1.8V9a1.6 1.6 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.6 1.6 0 0 0-1.5 1z"/>'],
];
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
  <title><?= e($title ?? 'Dashboard') ?> — <?= e(setting('site_name')) ?> Admin</title>
  <link rel="icon" href="<?= asset('img/favicon.svg') ?>" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;1,400&family=Manrope:wght@400;500;600&family=IBM+Plex+Sans+Arabic:wght@400;500&family=Amiri:wght@400;700&display=swap" rel="stylesheet">
  <?php if (!empty($editor)): ?><link rel="stylesheet" href="<?= asset('vendor/quill.snow.css') ?>"><?php endif; ?>
  <link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
</head>
<body class="admin<?= !empty($bare) ? ' admin--bare' : '' ?>">
<?php if (!empty($bare)): ?>
  <main class="auth"><?= $content ?></main>
<?php else: ?>
  <aside class="sidebar" data-sidebar>
    <a class="sidebar__brand" href="<?= url('admin') ?>">
      <span class="sidebar__mark">MA</span>
      <span><strong><?= e(setting('site_name')) ?></strong><small>Website dashboard</small></span>
    </a>
    <nav class="sidebar__nav">
      <?php foreach ($links as $href => [$label, $icon]): ?>
        <?php $isActive = $href === '/admin' ? $current === '/admin' : str_starts_with($current, $href); ?>
        <a class="sidebar__link<?= $isActive ? ' is-active' : '' ?>" href="<?= url($href) ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><?= $icon ?></svg>
          <span><?= e($label) ?></span>
          <?php if ($href === '/admin/messages' && $unread): ?><em class="badge"><?= $unread ?></em><?php endif; ?>
        </a>
      <?php endforeach; ?>
    </nav>
    <div class="sidebar__foot">
      <a class="sidebar__link" href="<?= url('/') ?>" target="_blank" rel="noopener">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M14 4h6v6M20 4l-9 9M18 14v6H4V6h6"/></svg><span>View website</span>
      </a>
      <form method="post" action="<?= url('admin/logout') ?>">
        <?= csrf_field() ?>
        <button class="sidebar__link" type="submit">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 21H4V3h5M16 17l5-5-5-5M21 12H9"/></svg><span>Sign out</span>
        </button>
      </form>
    </div>
  </aside>

  <div class="shell">
    <header class="topbar">
      <button class="topbar__menu" type="button" data-sidebar-toggle aria-label="Open menu">☰</button>
      <h1 class="topbar__title"><?= e($title ?? '') ?></h1>
      <span class="topbar__user">Signed in as <strong><?= e($user['name'] ?? '') ?></strong></span>
    </header>
    <main class="content">
      <?php foreach ($flashes as $f): ?>
        <div class="flash flash--<?= e($f['type']) ?>" data-flash><?= e($f['message']) ?></div>
      <?php endforeach; ?>
      <?= $content ?>
    </main>
  </div>
<?php endif; ?>
<?php if (!empty($editor)): ?><script src="<?= asset('vendor/quill.js') ?>"></script><?php endif; ?>
<script src="<?= asset('js/admin.js') ?>"></script>
</body>
</html>
