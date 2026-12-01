<?php if (!$messages): ?>
  <div class="panel empty-state">
    <h3>No messages yet</h3>
    <p>When someone fills in the contact form on the website, their message appears here<?= setting('notify_email') || setting('email') ? ' and is also emailed to ' . e(setting('notify_email', setting('email'))) : '' ?>.</p>
  </div>
<?php else: ?>
  <div class="table">
    <?php foreach ($messages as $m): ?>
      <a class="row row--link<?= $m['is_read'] ? '' : ' is-unread' ?>" href="<?= url('admin/messages/' . $m['id']) ?>">
        <span class="row__dot" aria-hidden="true"></span>
        <div class="row__main">
          <span class="row__title"><?= e($m['name']) ?> <small><?= e($m['email']) ?></small></span>
          <div class="row__meta"><span><?= e($m['subject'] ?: 'Enquiry') ?></span><span><?= e(excerpt($m['message'], 90)) ?></span></div>
        </div>
        <time class="row__date"><?= e(format_date($m['created_at'], 'j M Y, H:i')) ?></time>
      </a>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
