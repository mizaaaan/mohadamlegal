<div class="welcome">
  <div>
    <h2>Good <?= (int) date('G') < 12 ? 'morning' : ((int) date('G') < 18 ? 'afternoon' : 'evening') ?>, <?= e(explode(' ', current_user()['name'])[0]) ?>.</h2>
    <p>What would you like to do today?</p>
  </div>
  <div class="actions">
    <a class="abtn abtn--primary" href="<?= url('admin/articles/new') ?>">+ Write an article</a>
    <a class="abtn" href="<?= url('admin/gallery') ?>">Upload photos</a>
  </div>
</div>

<?php $noArticles = ($stats['published'] + $stats['drafts']) === 0; $noPhotos = $stats['photos'] === 0; ?>
<?php if ($noArticles || $noPhotos): ?>
  <section class="panel sample-panel">
    <div>
      <h3>Preview the full design</h3>
      <p>Your website has no <?= $noArticles && $noPhotos ? 'articles or photos' : ($noArticles ? 'articles' : 'gallery photos') ?> yet, so some sections are hidden.
      Add sample content to see how everything looks. You can edit or delete it later.</p>
    </div>
    <form method="post" action="<?= url('admin/sample-content') ?>">
      <?= csrf_field() ?>
      <button class="abtn" type="submit">Add sample content</button>
    </form>
  </section>
<?php endif; ?>

<div class="stat-cards">
  <a class="stat-card" href="<?= url('admin/articles?status=published') ?>"><span>Published articles</span><strong><?= $stats['published'] ?></strong></a>
  <a class="stat-card" href="<?= url('admin/articles?status=draft') ?>"><span>Drafts</span><strong><?= $stats['drafts'] ?></strong></a>
  <a class="stat-card" href="<?= url('admin/gallery') ?>"><span>Gallery photos</span><strong><?= $stats['photos'] ?></strong></a>
  <a class="stat-card<?= $stats['unread'] ? ' stat-card--alert' : '' ?>" href="<?= url('admin/messages') ?>"><span>Unread messages</span><strong><?= $stats['unread'] ?></strong></a>
</div>

<div class="grid-2 grid-2--gap">
  <section class="panel">
    <div class="panel__head"><h3>Recent articles</h3><a href="<?= url('admin/articles') ?>">View all</a></div>
    <?php if (!$articles): ?><p class="empty-note">No articles yet. <a href="<?= url('admin/articles/new') ?>">Write the first one →</a></p><?php endif; ?>
    <ul class="list">
      <?php foreach ($articles as $a): ?>
        <li><a href="<?= url('admin/articles/' . $a['id']) ?>"><span><?= e($a['title']) ?></span><em class="pill pill--<?= e($a['status']) ?>"><?= e(ucfirst($a['status'])) ?></em></a></li>
      <?php endforeach; ?>
    </ul>
  </section>
  <section class="panel">
    <div class="panel__head"><h3>Latest messages</h3><a href="<?= url('admin/messages') ?>">View all</a></div>
    <?php if (!$messages): ?><p class="empty-note">No messages yet. Messages from the contact form will appear here.</p><?php endif; ?>
    <ul class="list">
      <?php foreach ($messages as $m): ?>
        <li><a href="<?= url('admin/messages/' . $m['id']) ?>" class="<?= $m['is_read'] ? '' : 'is-unread' ?>"><span><?= e($m['name']) ?> — <?= e($m['subject'] ?: 'Enquiry') ?></span><em><?= e(format_date($m['created_at'], 'j M')) ?></em></a></li>
      <?php endforeach; ?>
    </ul>
  </section>
</div>
