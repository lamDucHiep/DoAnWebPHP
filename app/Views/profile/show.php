<?php
// app/Views/profile/show.php
// $user được controller truyền
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Profile — Finance App</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center">
    <h4>Thông tin cá nhân</h4>
    <div>
      <a href="<?= e(BASE_URL . 'index.php?page=profile_edit') ?>" class="btn btn-primary">Chỉnh sửa</a>
      <a href="<?= e(BASE_URL . 'index.php?page=dashboard') ?>" class="btn btn-outline-secondary">Dashboard</a>
    </div>
  </div>

  <?php if ($msg = flash('success')): ?>
    <div class="alert alert-success mt-3"><?= e($msg) ?></div>
  <?php endif; ?>

  <div class="card mt-3">
    <div class="card-body">
      <p><strong>Họ và tên:</strong> <?= e($user['name']) ?></p>
      <p><strong>Email:</strong> <?= e($user['email']) ?></p>
      <p><strong>Ngày tạo:</strong> <?= e($user['created_at']) ?></p>
    </div>
  </div>
</div>
</body>
</html>
