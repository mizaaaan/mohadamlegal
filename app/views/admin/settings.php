<?php
$field = function (string $key, string $label, string $type = 'text', string $hint = '') use ($s) {
    $v = e((string) ($s[$key] ?? ''));
    $h = $hint ? '<small>' . e($hint) . '</small>' : '';
    if ($type === 'textarea') {
        return "<label class=\"f\"><span>$label</span><textarea name=\"$key\" rows=\"3\">$v</textarea>$h</label>";
    }
    return "<label class=\"f\"><span>$label</span><input type=\"$type\" name=\"$key\" value=\"$v\">$h</label>";
};
?>
<?php foreach ($errors as $err): ?><div class="flash flash--error"><?= e($err) ?></div><?php endforeach; ?>

<form method="post" enctype="multipart/form-data" class="settings">
  <?= csrf_field() ?>
  <input type="hidden" name="section" value="site">

  <section class="panel">
    <h3 class="panel__title">Profile</h3>
    <div class="portrait-field">
      <div class="portrait-field__img">
        <?php if (!empty($s['portrait'])): ?><img src="<?= e($s['portrait']) ?>" alt="" data-cover-preview><?php else: ?><img alt="" data-cover-preview hidden><span>MA</span><?php endif; ?>
      </div>
      <div>
        <label class="f"><span>Portrait photo</span><input type="file" name="portrait" accept="image/jpeg,image/png,image/webp" data-cover-input>
          <small>A professional, high-quality portrait (vertical) looks best. Shown on the home, about and article pages.</small></label>
        <?php if (!empty($s['portrait'])): ?><label class="check"><input type="checkbox" name="remove_portrait" value="1"> <span>Remove portrait</span></label><?php endif; ?>
      </div>
    </div>
    <div class="grid-2">
      <?= $field('site_name', 'Name') ?>
      <?= $field('site_title', 'Title', 'text', 'e.g. Sports Lawyer & Legal Advisor') ?>
    </div>
    <?= $field('tagline', 'Tagline') ?>
    <?= $field('meta_description', 'Google description', 'textarea', 'The short description shown in Google search results (about 160 characters).') ?>
  </section>

  <section class="panel" dir="rtl" lang="ar">
    <h3 class="panel__title" dir="ltr" lang="en">Arabic version <small class="muted">(shown on the Arabic site, /ar)</small></h3>
    <div class="grid-2">
      <?= $field('site_name_ar', 'الاسم') ?>
      <?= $field('site_title_ar', 'المسمّى المهني') ?>
      <?= $field('address_ar', 'عنوان المكتب') ?>
      <?= $field('office_hours_ar', 'ساعات العمل') ?>
    </div>
    <?= $field('tagline_ar', 'الشعار') ?>
    <?= $field('meta_description_ar', 'وصف الموقع في جوجل', 'textarea') ?>
  </section>

  <section class="panel">
    <h3 class="panel__title">Website colours</h3>
    <div class="theme-picker">
      <?php $curTheme = $s['theme'] ?? 'champagne'; foreach (themes() as $tName => [$tLabel, $tBg, $tAccent]): ?>
        <label class="theme-option">
          <input type="radio" name="theme" value="<?= e($tName) ?>" <?= $curTheme === $tName ? 'checked' : '' ?>>
          <span class="theme-option__swatch" style="background: linear-gradient(135deg, <?= e($tBg) ?> 0 55%, <?= e($tAccent) ?> 55% 100%)"></span>
          <span class="theme-option__label"><?= e($tLabel) ?></span>
        </label>
      <?php endforeach; ?>
    </div>
    <p class="hint">Want to compare first? Open <a href="<?= url('/') ?>?themes" target="_blank" rel="noopener">the website in colour preview mode ↗</a> and click the colour dots at the bottom of the screen. Previewing changes nothing for visitors.</p>
  </section>

  <section class="panel">
    <h3 class="panel__title">Home page numbers</h3>
    <div class="grid-4">
      <?= $field('years', 'Years of practice', 'number') ?>
      <?= $field('cases', 'Matters handled', 'number') ?>
      <?= $field('clubs', 'Clubs advised', 'number') ?>
      <?= $field('countries', 'Jurisdictions', 'number') ?>
    </div>
  </section>

  <section class="panel">
    <h3 class="panel__title">Contact details</h3>
    <div class="grid-2">
      <?= $field('email', 'Public email', 'email') ?>
      <?= $field('phone', 'Phone') ?>
      <?= $field('whatsapp', 'WhatsApp number', 'text', 'With country code, e.g. +974 5555 5555') ?>
      <?= $field('notify_email', 'Send contact-form messages to', 'email', 'Leave empty to use the public email') ?>
      <?= $field('address', 'Office address') ?>
      <?= $field('office_hours', 'Office hours') ?>
    </div>
  </section>

  <section class="panel">
    <h3 class="panel__title">Social media</h3>
    <div class="grid-3">
      <?= $field('linkedin', 'LinkedIn URL', 'url') ?>
      <?= $field('instagram', 'Instagram URL', 'url') ?>
      <?= $field('x', 'X (Twitter) URL', 'url') ?>
    </div>
  </section>

  <div class="sticky-save"><button class="abtn abtn--primary" type="submit">Save settings</button></div>
</form>

<form method="post" class="panel" id="account">
  <?= csrf_field() ?>
  <input type="hidden" name="section" value="account">
  <h3 class="panel__title">Account &amp; password</h3>
  <div class="grid-2">
    <label class="f"><span>Your name</span><input name="name" value="<?= e($user['name']) ?>"></label>
    <label class="f"><span>Sign-in email</span><input type="email" name="email" value="<?= e($user['email']) ?>" required autocomplete="username"></label>
    <label class="f"><span>New password</span><input type="password" name="new_password" minlength="10" autocomplete="new-password"><small>Leave empty to keep the current password</small></label>
    <label class="f"><span>Confirm new password</span><input type="password" name="new_password_confirm" autocomplete="new-password"></label>
  </div>
  <label class="f"><span>Current password (required to save changes)</span><input type="password" name="current_password" required autocomplete="current-password"></label>
  <button class="abtn" type="submit">Update account</button>
</form>
