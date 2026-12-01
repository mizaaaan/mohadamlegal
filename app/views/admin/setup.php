<div class="auth__card auth__card--wide">
  <div class="auth__mark">MA</div>
  <h1 class="auth__title">Welcome</h1>
  <p class="auth__sub">Create the administrator account for the website dashboard. You only need to do this once.</p>

  <?php foreach ($errors as $err): ?><div class="flash flash--error"><?= e($err) ?></div><?php endforeach; ?>

  <form method="post" class="stack">
    <?= csrf_field() ?>
    <label class="f"><span>Full name</span><input name="name" required value="<?= e($_POST['name'] ?? 'Mohammad Adam') ?>"></label>
    <label class="f"><span>Email (used to sign in)</span><input name="email" type="email" required value="<?= e($_POST['email'] ?? '') ?>" autocomplete="username"></label>
    <div class="grid-2">
      <label class="f"><span>Password (min. 10 characters)</span><input name="password" type="password" required minlength="10" autocomplete="new-password"></label>
      <label class="f"><span>Confirm password</span><input name="password_confirm" type="password" required minlength="10" autocomplete="new-password"></label>
    </div>
    <label class="check"><input type="checkbox" name="demo" value="1" checked> <span>Add sample articles and gallery photos (you can delete them later)</span></label>
    <button class="abtn abtn--primary abtn--block" type="submit">Create account &amp; open dashboard</button>
  </form>
</div>
