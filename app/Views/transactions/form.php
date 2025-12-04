<?php
// app/Views/transactions/form.php
// variables: $transaction (null or array), $categories (array)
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
<div class="container mt-4">
  <div class="d-flex justify-content-between">
    <h4><?= e($title) ?></h4>
    <a href="<?= e(BASE_URL . 'index.php?page=transactions') ?>" class="btn btn-outline-secondary">Quay lại</a>
  </div>

  <?php if ($msg = flash('error')): ?>
    <div class="alert alert-danger mt-3"><?= e($msg) ?></div>
  <?php endif; ?>

  <div class="card mt-3">
    <div class="card-body">
      <form method="post" action="<?= e(BASE_URL . $action) ?>">
        <?php if ($editing): ?>
          <input type="hidden" name="id" value="<?= e($transaction['id']) ?>">
        <?php endif; ?>

        <div class="row mb-3">
          <div class="col-md-3">
            <label class="form-label">Ngày</label>
            <input type="date" name="occurred_at" class="form-control" value="<?= e($transaction['occurred_at'] ?? date('Y-m-d')) ?>" required>
          </div>
          <div class="col-md-3">
            <label class="form-label">Loại</label>
            <select name="type" class="form-select">
              <option value="expense" <?= (isset($transaction['type']) && $transaction['type']=='expense') ? 'selected' : '' ?>>Chi (expense)</option>
              <option value="income" <?= (isset($transaction['type']) && $transaction['type']=='income') ? 'selected' : '' ?>>Thu (income)</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">Số tiền</label>
            <input type="number" step="0.01" min="0" name="amount" class="form-control" value="<?= e($transaction['amount'] ?? '') ?>" required>
          </div>
          <div class="col-md-3">
            <label class="form-label">Danh mục</label>
            <select name="category_id" class="form-select">
              <option value="">-- Không chọn --</option>
              <?php foreach($categories as $c): ?>
                <option value="<?= e($c['id']) ?>" <?= (isset($transaction['category_id']) && $transaction['category_id']==$c['id']) ? 'selected' : '' ?>>
                  <?= e($c['name']) ?> (<?= e($c['type']) ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label">Ghi chú</label>
          <textarea name="note" class="form-control"><?= e($transaction['note'] ?? '') ?></textarea>
        </div>

        <div class="d-grid gap-2 d-md-block">
          <button class="btn btn-primary" type="submit"><?= $editing ? 'Lưu' : 'Thêm' ?></button>
          <a class="btn btn-secondary" href="<?= e(BASE_URL . 'index.php?page=transactions') ?>">Hủy</a>
        </div>
      </form>
    </div>
  </div>
</div>
</body>
</html>
