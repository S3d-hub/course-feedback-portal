<section class="card narrow">
  <h1>Create an account</h1>
  <form method="post" action="<?= e(url('auth/register')) ?>" data-validate novalidate>
    <?= csrf_field() ?>
    <label for="name">Full name</label>
    <input id="name" name="name" required minlength="3" maxlength="100" value="<?= e($old['name']) ?>" autocomplete="name">
    <small class="field-error" data-for="name"><?= e($errors['name'] ?? '') ?></small>

    <label for="email">Email</label>
    <input id="email" name="email" type="email" required value="<?= e($old['email']) ?>" autocomplete="email">
    <small class="field-error" data-for="email"><?= e($errors['email'] ?? '') ?></small>

    <label for="password">Password <span class="hint">(8+ characters, a letter and a number)</span></label>
    <input id="password" name="password" type="password" required minlength="8" data-rule="password" autocomplete="new-password">
    <small class="field-error" data-for="password"><?= e($errors['password'] ?? '') ?></small>

    <label for="confirm_password">Confirm password</label>
    <input id="confirm_password" name="confirm_password" type="password" required data-match="password" autocomplete="new-password">
    <small class="field-error" data-for="confirm_password"><?= e($errors['confirm_password'] ?? '') ?></small>

    <button type="submit" class="btn primary">Register</button>
  </form>
  <p>Already registered? <a href="<?= e(url('auth/login')) ?>">Log in</a>.</p>
</section>
