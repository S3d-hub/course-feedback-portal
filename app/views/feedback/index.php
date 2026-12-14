<div class="page-head">
  <h1><?= e($title) ?></h1>
  <a class="btn primary" href="<?= e(url('feedback/create')) ?>">+ Give feedback</a>
</div>

<form method="get" class="filter">
  <input type="hidden" name="route" value="feedback/index">
  <label for="course_filter">Course</label>
  <select id="course_filter" name="course_id" onchange="this.form.submit()">
    <option value="">All courses</option>
    <?php foreach ($courses as $c): ?>
      <option value="<?= (int)$c['id'] ?>" <?= $courseId === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['code'] . ' – ' . $c['title']) ?></option>
    <?php endforeach; ?>
  </select>
  <noscript><button type="submit" class="btn">Filter</button></noscript>
</form>

<?php if (!$items): ?>
  <p class="empty">No feedback yet. <a href="<?= e(url('feedback/create')) ?>">Write the first one</a>.</p>
<?php else: ?>
<div class="table-wrap">
<table>
  <thead>
    <tr>
      <th scope="col">Course</th>
      <th scope="col">Rating</th>
      <th scope="col">Comment</th>
      <?php if ($user['role'] === 'admin'): ?><th scope="col">Student</th><?php endif; ?>
      <th scope="col">Date</th>
      <th scope="col"><span class="sr-only">Actions</span></th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($items as $f): ?>
    <tr>
      <td data-label="Course"><strong><?= e($f['code']) ?></strong><br><span class="muted"><?= e($f['course_title']) ?></span></td>
      <td data-label="Rating" class="stars" aria-label="<?= (int)$f['rating'] ?> out of 5"><?= stars((int)$f['rating']) ?></td>
      <td data-label="Comment"><?= e(mb_strimwidth($f['comment'], 0, 90, '…')) ?></td>
      <?php if ($user['role'] === 'admin'): ?>
        <td data-label="Student"><?= $f['is_anonymous'] ? '<em>Anonymous</em>' : e($f['author']) ?></td>
      <?php endif; ?>
      <td data-label="Date"><?= e(date('d M Y', strtotime($f['created_at']))) ?></td>
      <td class="actions">
        <a href="<?= e(url('feedback/show', ['id' => $f['id']])) ?>">View</a>
        <a href="<?= e(url('feedback/edit', ['id' => $f['id']])) ?>">Edit</a>
        <form method="post" action="<?= e(url('feedback/delete', ['id' => $f['id']])) ?>" class="inline" data-confirm="Delete this feedback?">
          <?= csrf_field() ?><button type="submit" class="link danger">Delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php endif; ?>
