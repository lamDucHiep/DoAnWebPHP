<?php
// app/Views/profile/edit.php
// $user được controller truyền
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Chỉnh sửa Profile — Finance App</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center">
    <h4>Chỉnh sửa thông tin</h4>
    <div>
      <a href="<?= e(BASE_URL . 'index.php?page=profile') ?>" class="btn btn-outline-secondary">Hủy</a>
    </div>
  </div>

  <?php if ($msg = flash('error')): ?>
    <div class="alert alert-danger mt-3"><?= e($msg) ?></div>
  <?php endif; ?>

  <div class="card mt-3">
    <div class="card-body">
      <form method="post" action="<?= e(BASE_URL . 'index.php?page=profile_update') ?>">
        <div class="mb-3">
          <label class="form-label">Họ và tên</label>
          <input type="text" name="name" class="form-control" value="<?= e($user['name']) ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" value="<?= e($user['email']) ?>" required>
        </div>

        <hr>
        <h6>Đổi mật khẩu (tuỳ chọn)</h6>
        <div class="mb-3">
          <label class="form-label">Mật khẩu hiện tại</label>
          <input type="password" name="current_password" class="form-control" placeholder="Nhập mật khẩu hiện tại nếu muốn đổi">
        </div>
        <div class="mb-3 row">
          <div class="col">
            <label class="form-label">Mật khẩu mới</label>
            <input type="password" name="new_password" class="form-control" placeholder="Mật khẩu mới (>=6 ký tự)">
          </div>
          <div class="col">
            <label class="form-label">Xác nhận mật khẩu mới</label>
            <input type="password" name="new_password_confirm" class="form-control" placeholder="Nhập lại mật khẩu mới">
          </div>
        </div>

        <div class="d-grid gap-2 d-md-block">
          <button class="btn btn-success" type="submit">Lưu thay đổi</button>
        </div>
      </form>
    </div>
  </div>
</div>
</body>
</html>
