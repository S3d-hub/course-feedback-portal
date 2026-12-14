<?php $u = current_user(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Course Feedback Portal – students rate and review their courses.">
  <title><?= e(($title ?? '') ? $title . ' · ' . APP_NAME : APP_NAME) ?></title>
  <link rel="stylesheet" href="css/style.css">
  <script src="js/validation.js" defer></script>
</head>
<body>
<header class="topbar">
  <a class="brand" href="<?= e(url('feedback/index')) ?>">📋 <?= e(APP_NAME) ?></a>
  <?php if ($u): ?>
  <nav aria-label="Main">
    <a href="<?= e(url('feedback/index')) ?>"><?= $u['role'] === 'admin' ? 'All feedback' : 'My feedback' ?></a>
    <a href="<?= e(url('course/index')) ?>">Courses</a>
    <a href="<?= e(url('feedback/create')) ?>">Give feedback</a>
    <form method="post" action="<?= e(url('auth/logout')) ?>" class="inline">
      <?= csrf_field() ?>
      <button type="submit" class="link">Log out (<?= e($u['name']) ?>)</button>
    </form>
  </nav>
  <?php endif; ?>
</header>
<main class="container">
<?php if ($m = flash('success')): ?><p class="alert success" role="status"><?= e($m) ?></p><?php endif; ?>
<?php if ($m = flash('error')): ?><p class="alert error" role="alert"><?= e($m) ?></p><?php endif; ?>
