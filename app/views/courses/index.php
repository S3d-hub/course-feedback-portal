<div class="page-head">
  <h1>Courses</h1>
  <?php if ($user['role'] === 'admin'): ?>
    <a class="btn primary" href="<?= e(url('course/create')) ?>">+ Add course</a>
  <?php endif; ?>
</div>

<div class="grid">
<?php foreach ($courses as $c): ?>
  <article class="card course">
    <h2><?= e($c['code']) ?></h2>
    <p><?= e($c['title']) ?></p>
    <p class="muted">Instructor: <?= e($c['instructor']) ?></p>
    <p>
      <?php if ($c['feedback_count']): ?>
        <span class="stars"><?= stars((int)round((float)$c['avg_rating'])) ?></span>
        <?= e($c['avg_rating']) ?>/5 · <?= (int)$c['feedback_count'] ?> review<?= $c['feedback_count'] == 1 ? '' : 's' ?>
      <?php else: ?>
        <span class="muted">No reviews yet</span>
      <?php endif; ?>
    </p>
    <div class="row">
      <a class="btn" href="<?= e(url('feedback/create', ['course_id' => $c['id']])) ?>">Rate</a>
      <?php if ($user['role'] === 'admin'): ?>
        <a class="btn" href="<?= e(url('feedback/index', ['course_id' => $c['id']])) ?>">Reviews</a>
        <a class="btn" href="<?= e(url('course/edit', ['id' => $c['id']])) ?>">Edit</a>
        <form method="post" action="<?= e(url('course/delete', ['id' => $c['id']])) ?>" class="inline" data-confirm="Delete this course and all its feedback?">
          <?= csrf_field() ?><button type="submit" class="btn danger">Delete</button>
        </form>
      <?php endif; ?>
    </div>
  </article>
<?php endforeach; ?>
</div>
