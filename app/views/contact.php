<?php
$eyebrow = 'Contact';
$num = '05';
$heading = 'Let’s discuss<br><em>your matter</em>';
$lead = 'All enquiries are treated in strict confidence. Expect a reply within one business day.';
require APP . '/views/partials/page-hero.php';
$err = fn ($k) => isset($errors[$k]) ? '<span class="field__error">' . e($errors[$k]) . '</span>' : '';
$wa = preg_replace('/\D/', '', setting('whatsapp'));
?>

<section class="section section--tight">
  <div class="container contact-grid">
    <div class="contact-info">
      <div class="contact-item" data-reveal>
        <span class="contact-item__label">Email</span>
        <a class="contact-item__value link-underline" href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a>
      </div>
      <div class="contact-item" data-reveal>
        <span class="contact-item__label">Phone</span>
        <a class="contact-item__value link-underline" href="tel:<?= e(preg_replace('/[^\d+]/', '', setting('phone'))) ?>"><?= e(setting('phone')) ?></a>
      </div>
      <?php if ($wa): ?>
      <div class="contact-item" data-reveal>
        <span class="contact-item__label">WhatsApp</span>
        <a class="contact-item__value link-underline" href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener">Message on WhatsApp</a>
      </div>
      <?php endif; ?>
      <div class="contact-item" data-reveal>
        <span class="contact-item__label">Office</span>
        <span class="contact-item__value"><?= e(setting('address')) ?></span>
        <span class="muted small"><?= e(setting('office_hours')) ?></span>
      </div>
      <div class="contact-map img-reveal" data-reveal-img>
        <iframe title="Office location map" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
          src="https://www.google.com/maps?q=<?= urlencode(setting('address', 'Doha, Qatar')) ?>&z=12&output=embed"></iframe>
      </div>
    </div>

    <div class="contact-form-wrap" id="contact-form">
      <?php if ($sent): ?>
        <div class="form-success" data-reveal>
          <svg viewBox="0 0 64 64" fill="none" aria-hidden="true"><circle cx="32" cy="32" r="30" stroke="currentColor"/><path d="M20 33l8 8 16-18" stroke="currentColor" stroke-width="1.6" data-draw/></svg>
          <h2>Thank you.</h2>
          <p>Your message has been received. You will hear back shortly.</p>
          <a class="link-arrow" href="<?= url('/') ?>">Back to home <i aria-hidden="true">→</i></a>
        </div>
      <?php else: ?>
        <form class="form" method="post" action="<?= url('contact') ?>#contact-form" novalidate data-reveal>
          <?= csrf_field() ?>
          <input type="hidden" name="_ts" value="<?= time() ?>">
          <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

          <?php if (isset($errors['form'])): ?><p class="form__alert"><?= e($errors['form']) ?></p><?php endif; ?>

          <div class="form__row">
            <div class="field<?= isset($errors['name']) ? ' has-error' : '' ?>">
              <input id="f-name" name="name" type="text" placeholder=" " value="<?= e(old('name')) ?>" required autocomplete="name">
              <label for="f-name">Full name *</label><?= $err('name') ?>
            </div>
            <div class="field<?= isset($errors['email']) ? ' has-error' : '' ?>">
              <input id="f-email" name="email" type="email" placeholder=" " value="<?= e(old('email')) ?>" required autocomplete="email">
              <label for="f-email">Email *</label><?= $err('email') ?>
            </div>
          </div>
          <div class="form__row">
            <div class="field">
              <input id="f-phone" name="phone" type="tel" placeholder=" " value="<?= e(old('phone')) ?>" autocomplete="tel">
              <label for="f-phone">Phone</label><?= $err('phone') ?>
            </div>
            <div class="field field--select">
              <select id="f-subject" name="subject">
                <?php foreach (['General enquiry', 'Player contract', 'Transfer', 'Dispute / arbitration', 'Club governance', 'Sponsorship & image rights', 'Media / speaking'] as $opt): ?>
                  <option <?= old('subject') === $opt ? 'selected' : '' ?>><?= e($opt) ?></option>
                <?php endforeach; ?>
              </select>
              <label for="f-subject">Subject</label>
            </div>
          </div>
          <div class="field<?= isset($errors['message']) ? ' has-error' : '' ?>">
            <textarea id="f-message" name="message" rows="6" placeholder=" " required><?= e(old('message')) ?></textarea>
            <label for="f-message">How can I help? *</label><?= $err('message') ?>
          </div>
          <p class="form__note">By sending this form you agree to be contacted regarding your enquiry. Sending a message does not create a lawyer–client relationship.</p>
          <button class="btn btn--gold btn--lg" type="submit" data-magnetic><span>Send message</span> <i aria-hidden="true">→</i></button>
        </form>
      <?php endif; ?>
    </div>
  </div>
</section>
