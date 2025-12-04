<?php
// app/Views/dashboard.php
// DÙNG DỮ LIỆU do DashboardController truyền: $recent, $summary
$userName = $_SESSION['user_name'] ?? 'User';
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dashboard — Finance App</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center">
    <h3>Xin chào, <?= e($userName) ?></h3>
    <div>
      <a href="<?= e(BASE_URL . 'index.php?page=profile') ?>" class="btn btn-outline-primary">
            Profile
        </a>
      <a href="<?= e(BASE_URL . 'index.php?page=transactions') ?>" class="btn btn-outline-primary">Lịch sử giao dịch</a>
      <a href="<?= e(BASE_URL . 'index.php?page=logout') ?>" class="btn btn-outline-secondary">Logout</a>
    </div>
  </div>

  <div class="row mt-4">
    <div class="col-md-4">
      <div class="card">
        <div class="card-body">
          <h6>Tổng thu (tháng)</h6>
          <h4><?= number_format($summary['income'] ?? 0, 2) ?></h4>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card">
        <div class="card-body">
          <h6>Tổng chi (tháng)</h6>
          <h4><?= number_format($summary['expense'] ?? 0, 2) ?></h4>
        </div>
      </div>
    </div>
  </div>

  <div class="card mt-4">
    <div class="card-body">
      <h5 class="card-title">Giao dịch gần đây</h5>
      <?php if (empty($recent)): ?>
        <p>Chưa có giao dịch nào.</p>
      <?php else: ?>
        <table class="table table-sm">
          <thead>
            <tr>
              <th>Ngày</th>
              <th>Loại</th>
              <th>Danh mục</th>
              <th>Số tiền</th>
              <th>Ghi chú</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($recent as $t): ?>
            <tr>
              <td><?= e($t['occurred_at']) ?></td>
              <td><?= e($t['type']) ?></td>
              <td><?= e($t['category_name'] ?? '-') ?></td>
              <td><?= number_format($t['amount'], 2) ?></td>
              <td><?= e($t['note']) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>
  <canvas id="incomeExpenseChart" height="80"></canvas>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    const labels = <?= json_encode($chartLabels) ?>;
    const incomeData = <?= json_encode($chartIncome) ?>;
    const expenseData = <?= json_encode($chartExpense) ?>;

    const ctx = document.getElementById('incomeExpenseChart').getContext('2d');
    new Chart(ctx, {
      type: 'line',
      data: {
        labels: labels,
        datasets: [
          { label: 'Thu', data: incomeData, fill: false, tension: 0.2 },
          { label: 'Chi', data: expenseData, fill: false, tension: 0.2 }
        ]
      },
      options: {
        responsive: true,
        interaction: { mode: 'index', intersect: false },
        scales: { y: { beginAtZero: true } }
      }
    });
  </script>

</div>
</body>
</html>
