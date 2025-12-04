<?php
// app/Views/auth/register.php
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Đăng ký — Finance App</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container">
  <div class="row justify-content-center mt-5">
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <h4 class="card-title mb-4">Tạo tài khoản</h4>

          <?php if ($msg = flash('error')): ?>
            <div class="alert alert-danger"><?= e($msg) ?></div>
          <?php endif; ?>
          <?php if ($msg = flash('success')): ?>
            <div class="alert alert-success"><?= e($msg) ?></div>
          <?php endif; ?>

          <form method="post" action="<?= e(BASE_URL . 'index.php?page=register_action') ?>">
            <div class="mb-3">
              <label class="form-label">Họ và tên</label>
              <input type="text" name="name" class="form-control" value="<?= old('name') ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" value="<?= old('email') ?>" required>
            </div>
            <div class="mb-3 row">
              <div class="col">
                <label class="form-label">Mật khẩu</label>
                <input type="password" name="password" class="form-control" required>
              </div>
              <div class="col">
                <label class="form-label">Xác nhận</label>
                <input type="password" name="password_confirm" class="form-control" required>
              </div>
            </div>
            <div class="d-grid gap-2">
              <button class="btn btn-success" type="submit">Đăng ký</button>
            </div>
          </form>

          <hr>
          <p class="mb-0">Đã có tài khoản? <a href="<?= e(BASE_URL . 'index.php?page=login') ?>">Đăng nhập</a></p>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
