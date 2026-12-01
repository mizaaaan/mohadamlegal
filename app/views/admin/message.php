<a class="back" href="<?= url('admin/messages') ?>">← All messages</a>
<article class="panel message">
  <header class="message__head">
    <div>
      <h2><?= e($message['subject'] ?: 'Enquiry') ?></h2>
      <p><strong><?= e($message['name']) ?></strong> · <a href="mailto:<?= e($message['email']) ?>"><?= e($message['email']) ?></a><?php if ($message['phone']): ?> · <a href="tel:<?= e($message['phone']) ?>"><?= e($message['phone']) ?></a><?php endif; ?></p>
    </div>
    <time><?= e(format_date($message['created_at'], 'j F Y, H:i')) ?></time>
  </header>
  <div class="message__body"><?= nl2br(e($message['message'])) ?></div>
  <footer class="actions">
    <a class="abtn abtn--primary" href="mailto:<?= e($message['email']) ?>?subject=<?= rawurlencode('Re: ' . ($message['subject'] ?: 'Your enquiry')) ?>">Reply by email</a>
    <?php $wa = preg_replace('/\D/', '', (string) $message['phone']); if ($wa): ?>
      <a class="abtn" href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener">WhatsApp</a>
    <?php endif; ?>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="unread"><button class="abtn" type="submit">Mark as unread</button></form>
    <form method="post" data-confirm="Delete this message?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><button class="abtn abtn--danger" type="submit">Delete</button></form>
  </footer>
</article>
