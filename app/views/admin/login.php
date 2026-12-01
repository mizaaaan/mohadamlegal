<div class="auth__card">
  <div class="auth__mark">MA</div>
  <h1 class="auth__title">Sign in</h1>
  <p class="auth__sub">Website dashboard</p>
  <?php if ($error): ?><div class="flash flash--error"><?= e($error) ?></div><?php endif; ?>
  <form method="post" class="stack">
    <?= csrf_field() ?>
    <label class="f"><span>Email</span><input name="email" type="email" required autofocus autocomplete="username" value="<?= e($_POST['email'] ?? '') ?>"></label>
    <label class="f"><span>Password</span><input name="password" type="password" required autocomplete="current-password"></label>
    <button class="abtn abtn--primary abtn--block" type="submit">Sign in</button>
  </form>
  <a class="auth__back" href="<?= url('/') ?>">← Back to website</a>
</div>
