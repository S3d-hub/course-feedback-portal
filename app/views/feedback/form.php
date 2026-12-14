<section class="card narrow">
  <h1><?= e($title) ?></h1>
  <form method="post" action="<?= e($action) ?>" data-validate novalidate>
    <?= csrf_field() ?>
    <label for="course_id">Course</label>
    <select id="course_id" name="course_id" required>
      <option value="">— Choose a course —</option>
      <?php foreach ($courses as $c): ?>
        <option value="<?= (int)$c['id'] ?>" <?= (string)$old['course_id'] === (string)$c['id'] ? 'selected' : '' ?>><?= e($c['code'] . ' – ' . $c['title']) ?></option>
      <?php endforeach; ?>
    </select>
    <small class="field-error" data-for="course_id"><?= e($errors['course_id'] ?? '') ?></small>

    <fieldset class="rating" id="rating-group">
      <legend>Rating</legend>
      <div class="stars-input">
      <?php for ($i = 5; $i >= 1; $i--): ?>
        <input type="radio" id="r<?= $i ?>" name="rating" value="<?= $i ?>" <?= (string)$old['rating'] === (string)$i ? 'checked' : '' ?> required>
        <label for="r<?= $i ?>" title="<?= $i ?> star<?= $i > 1 ? 's' : '' ?>">★<span class="sr-only"><?= $i ?> stars</span></label>
      <?php endfor; ?>
      </div>
    </fieldset>
    <small class="field-error" data-for="rating"><?= e($errors['rating'] ?? '') ?></small>

    <label for="comment">Comment <span class="hint">(10–1000 characters)</span></label>
    <textarea id="comment" name="comment" rows="6" required minlength="10" maxlength="1000"><?= e($old['comment']) ?></textarea>
    <small class="counter" data-counter="comment"></small>
    <small class="field-error" data-for="comment"><?= e($errors['comment'] ?? '') ?></small>

    <label class="check"><input type="checkbox" name="is_anonymous" value="1" <?= !empty($old['is_anonymous']) ? 'checked' : '' ?>> Post anonymously (instructors will not see your name)</label>

    <div class="row">
      <button type="submit" class="btn primary">Save</button>
      <a class="btn" href="<?= e(url('feedback/index')) ?>">Cancel</a>
    </div>
  </form>
</section>
