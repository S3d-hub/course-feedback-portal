<section class="card narrow">
  <h1><?= e($title) ?></h1>
  <form method="post" action="<?= e($action) ?>" data-validate novalidate>
    <?= csrf_field() ?>
    <label for="code">Course code <span class="hint">(e.g. SENG 362)</span></label>
    <input id="code" name="code" required data-rule="course-code" value="<?= e($old['code']) ?>">
    <small class="field-error" data-for="code"><?= e($errors['code'] ?? '') ?></small>

    <label for="title">Title</label>
    <input id="title" name="title" required minlength="3" maxlength="150" value="<?= e($old['title']) ?>">
    <small class="field-error" data-for="title"><?= e($errors['title'] ?? '') ?></small>

    <label for="instructor">Instructor</label>
    <input id="instructor" name="instructor" required minlength="3" maxlength="100" value="<?= e($old['instructor']) ?>">
    <small class="field-error" data-for="instructor"><?= e($errors['instructor'] ?? '') ?></small>

    <div class="row">
      <button type="submit" class="btn primary">Save</button>
      <a class="btn" href="<?= e(url('course/index')) ?>">Cancel</a>
    </div>
  </form>
</section>
