<?php
$eyebrow = t('contact.eyebrow');
$num = '05';
$heading = t('contact.title');
$lead = t('contact.lead');
require APP . '/views/partials/page-hero.php';
$err = fn ($k) => isset($errors[$k]) ? '<span class="field__error">' . e($errors[$k]) . '</span>' : '';
$wa = preg_replace('/\D/', '', setting('whatsapp'));
?>

<section class="section section--tight">
  <div class="container contact-grid">
    <div class="contact-info">
      <div class="contact-item" data-reveal>
        <span class="contact-item__label"><?= e(t('contact.email')) ?></span>
        <a class="contact-item__value link-underline" href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a>
      </div>
      <div class="contact-item" data-reveal>
        <span class="contact-item__label"><?= e(t('contact.phone')) ?></span>
        <a class="contact-item__value link-underline" href="tel:<?= e(preg_replace('/[^\d+]/', '', setting('phone'))) ?>" dir="ltr"><?= e(setting('phone')) ?></a>
      </div>
      <?php if ($wa): ?>
      <div class="contact-item" data-reveal>
        <span class="contact-item__label"><?= e(t('contact.whatsapp')) ?></span>
        <a class="contact-item__value link-underline" href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener"><?= e(t('contact.wa_link')) ?></a>
      </div>
      <?php endif; ?>
      <div class="contact-item" data-reveal>
        <span class="contact-item__label"><?= e(t('contact.office')) ?></span>
        <span class="contact-item__value"><?= e(sl('address')) ?></span>
        <span class="muted small"><?= e(sl('office_hours')) ?></span>
      </div>
      <div class="contact-map img-reveal" data-reveal-img>
        <iframe title="<?= e(t('contact.map')) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
          src="https://www.google.com/maps?q=<?= urlencode(setting('address', 'Doha, Qatar')) ?>&z=12&hl=<?= lang() ?>&output=embed"></iframe>
      </div>
    </div>

    <div class="contact-form-wrap" id="contact-form">
      <?php if ($sent): ?>
        <div class="form-success" data-reveal>
          <svg viewBox="0 0 64 64" fill="none" aria-hidden="true"><circle cx="32" cy="32" r="30" stroke="currentColor"/><path d="M20 33l8 8 16-18" stroke="currentColor" stroke-width="1.6" data-draw/></svg>
          <h2><?= e(t('form.thanks')) ?></h2>
          <p><?= e(t('form.thanks_text')) ?></p>
          <a class="link-arrow" href="<?= lurl('/') ?>"><?= e(t('form.back_home')) ?> <i aria-hidden="true">→</i></a>
        </div>
      <?php else: ?>
        <form class="form" method="post" action="<?= lurl('contact') ?>#contact-form" novalidate data-reveal>
          <?= csrf_field() ?>
          <input type="hidden" name="_ts" value="<?= time() ?>">
          <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

          <?php if (isset($errors['form'])): ?><p class="form__alert"><?= e($errors['form']) ?></p><?php endif; ?>

          <div class="form__row">
            <div class="field<?= isset($errors['name']) ? ' has-error' : '' ?>">
              <input id="f-name" name="name" type="text" placeholder=" " value="<?= e(old('name')) ?>" required autocomplete="name">
              <label for="f-name"><?= e(t('form.name')) ?></label><?= $err('name') ?>
            </div>
            <div class="field<?= isset($errors['email']) ? ' has-error' : '' ?>">
              <input id="f-email" name="email" type="email" placeholder=" " value="<?= e(old('email')) ?>" required autocomplete="email" dir="ltr">
              <label for="f-email"><?= e(t('form.email')) ?></label><?= $err('email') ?>
            </div>
          </div>
          <div class="form__row">
            <div class="field">
              <input id="f-phone" name="phone" type="tel" placeholder=" " value="<?= e(old('phone')) ?>" autocomplete="tel" dir="ltr">
              <label for="f-phone"><?= e(t('form.phone')) ?></label><?= $err('phone') ?>
            </div>
            <div class="field field--select">
              <select id="f-subject" name="subject">
                <?php foreach (t('form.subjects') as $opt): ?>
                  <option <?= old('subject') === $opt ? 'selected' : '' ?>><?= e($opt) ?></option>
                <?php endforeach; ?>
              </select>
              <label for="f-subject"><?= e(t('form.subject')) ?></label>
            </div>
          </div>
          <div class="field<?= isset($errors['message']) ? ' has-error' : '' ?>">
            <textarea id="f-message" name="message" rows="6" placeholder=" " required><?= e(old('message')) ?></textarea>
            <label for="f-message"><?= e(t('form.message')) ?></label><?= $err('message') ?>
          </div>
          <p class="form__note"><?= e(t('form.note')) ?></p>
          <button class="btn btn--gold btn--lg" type="submit" data-magnetic><span><?= e(t('form.send')) ?></span> <i aria-hidden="true">→</i></button>
        </form>
      <?php endif; ?>
    </div>
  </div>
</section>
