<?php
// app/Controllers/DashboardController.php

class DashboardController {
    protected $pdo;
    protected $transactionModel;
    protected $categoryModel;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
        $this->transactionModel = new Transaction($this->pdo);
        $this->categoryModel = new Category($this->pdo);
    }

    public function index() {
        // đảm bảo đã login trước (router của bạn gọi requireLogin() rồi)
        $userId = currentUserId();

        // Tải dữ liệu dashboard: tổng thu/chi tháng này + 10 giao dịch gần đây
        $month = date('Y-m');
        $summaryRows = $this->transactionModel->summaryByMonth($userId, $month);
        $summary = ['income' => 0, 'expense' => 0];
        foreach ($summaryRows as $r) {
            if ($r['type'] === 'income') $summary['income'] = $r['total'];
            if ($r['type'] === 'expense') $summary['expense'] = $r['total'];
        }

        $recent = $this->transactionModel->allByUser($userId, 10, 0);

        // đảm bảo user có vài category mặc định (không bắt buộc)
        $this->categoryModel->ensureDefaults($userId);

        $days = 14;
        $dataByDay = [];
        for ($i = $days-1; $i >= 0; $i--) {
            $day = date('Y-m-d', strtotime("-{$i} days"));
            $dataByDay[$day] = ['income' => 0, 'expense' => 0];
        }
        $stmt = $this->pdo->prepare("
            SELECT DATE(occurred_at) as day, type, SUM(amount) as total
            FROM transactions
            WHERE user_id = :uid AND occurred_at >= :start
            GROUP BY day, type
        ");
        $start = date('Y-m-d', strtotime("-".($days-1)." days"));
        $stmt->execute(['uid' => $userId, 'start' => $start]);
        while ($r = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $dataByDay[$r['day']][$r['type']] = (float)$r['total'];
        }
        $chartLabels = array_keys($dataByDay);
        $chartIncome = array_map(fn($d) => $d['income'], $dataByDay);
        $chartExpense = array_map(fn($d) => $d['expense'], $dataByDay);

        // truyền dữ liệu vào view
        require __DIR__ . '/../Views/dashboard.php';
    }
}
