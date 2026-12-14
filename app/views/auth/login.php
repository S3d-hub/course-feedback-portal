<section class="card narrow">
  <h1>Log in</h1>
  <?php if (!empty($errors['login'])): ?><p class="alert error" role="alert"><?= e($errors['login']) ?></p><?php endif; ?>
  <form method="post" action="<?= e(url('auth/login')) ?>" data-validate novalidate>
    <?= csrf_field() ?>
    <label for="email">Email</label>
    <input id="email" name="email" type="email" required value="<?= e($email) ?>" autocomplete="email">
    <small class="field-error" data-for="email"></small>

    <label for="password">Password</label>
    <input id="password" name="password" type="password" required autocomplete="current-password">
    <small class="field-error" data-for="password"></small>

    <button type="submit" class="btn primary">Log in</button>
  </form>
  <p>No account? <a href="<?= e(url('auth/register')) ?>">Register here</a>.</p>
</section>
