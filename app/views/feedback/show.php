<article class="card">
  <p class="muted"><a href="<?= e(url('feedback/index')) ?>">← Back to list</a></p>
  <h1><?= e($item['code']) ?> – <?= e($item['course_title']) ?></h1>
  <p class="stars big" aria-label="<?= (int)$item['rating'] ?> out of 5"><?= stars((int)$item['rating']) ?></p>
  <p class="comment"><?= nl2br(e($item['comment'])) ?></p>
  <dl class="meta">
    <dt>By</dt><dd><?= $item['is_anonymous'] ? 'Anonymous' : e($item['author']) ?></dd>
    <dt>Submitted</dt><dd><?= e(date('d M Y, H:i', strtotime($item['created_at']))) ?></dd>
    <?php if ($item['updated_at'] !== $item['created_at']): ?>
      <dt>Last edited</dt><dd><?= e(date('d M Y, H:i', strtotime($item['updated_at']))) ?></dd>
    <?php endif; ?>
  </dl>
  <div class="row">
    <a class="btn" href="<?= e(url('feedback/edit', ['id' => $item['id']])) ?>">Edit</a>
    <form method="post" action="<?= e(url('feedback/delete', ['id' => $item['id']])) ?>" class="inline" data-confirm="Delete this feedback?">
      <?= csrf_field() ?><button type="submit" class="btn danger">Delete</button>
    </form>
  </div>
</article>
