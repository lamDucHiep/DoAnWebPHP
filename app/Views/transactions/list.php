<?php
// app/Views/transactions/list.php
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Transactions — Finance App</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center">
    <h4>Lịch sử giao dịch</h4>
    <div>
      <a href="<?= e(BASE_URL . 'index.php?page=transaction_create') ?>" class="btn btn-success">Thêm giao dịch</a>
      <a href="<?= e(BASE_URL . 'index.php?page=dashboard') ?>" class="btn btn-outline-secondary">Dashboard</a>
    </div>
  </div>

  <?php if ($msg = flash('error')): ?>
    <div class="alert alert-danger mt-3"><?= e($msg) ?></div>
  <?php endif; ?>
  <?php if ($msg = flash('success')): ?>
    <div class="alert alert-success mt-3"><?= e($msg) ?></div>
  <?php endif; ?>

  <div class="card mt-3">
    <div class="card-body p-0">
      <?php if (empty($transactions)): ?>
        <p class="p-3">Không có giao dịch.</p>
      <?php else: ?>
        <table class="table table-striped mb-0">
          <thead>
            <tr>
              <th>#</th>
              <th>Ngày</th>
              <th>Loại</th>
              <th>Danh mục</th>
              <th>Số tiền</th>
              <th>Ghi chú</th>
              <th>Hành động</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($transactions as $t): ?>
            <tr>
              <td><?= e($t['id']) ?></td>
              <td><?= e($t['occurred_at']) ?></td>
              <td><?= e($t['type']) ?></td>
              <td><?= e($t['category_name'] ?? '-') ?></td>
              <td><?= number_format($t['amount'],2) ?></td>
              <td><?= e($t['note']) ?></td>
              <td>
                <a href="<?= e(BASE_URL . 'index.php?page=transaction_edit&id=' . $t['id']) ?>" class="btn btn-sm btn-primary">Sửa</a>

                <form method="post" action="<?= e(BASE_URL . 'index.php?page=transaction_delete') ?>" style="display:inline" onsubmit="return confirm('Xác nhận xóa?')">
                  <input type="hidden" name="id" value="<?= e($t['id']) ?>">
                  <button class="btn btn-sm btn-danger" type="submit">Xóa</button>
                </form>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>
</div>
</body>
</html>
<?php

$editing = !empty($transaction);
$title = $editing ? 'Chỉnh sửa giao dịch' : 'Thêm giao dịch';
$action = $editing ? 'index.php?page=transaction_update' : 'index.php?page=transaction_store';
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= e($title) ?> — Finance App</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">


  <?php if ($msg = flash('error')): ?>
    <div class="alert alert-danger mt-3"><?= e($msg) ?></div>
  <?php endif; ?>

      </form>
    </div>
  </div>
</div>
</body>
</html>
