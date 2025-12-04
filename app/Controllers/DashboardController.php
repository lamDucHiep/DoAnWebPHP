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

        // truyền dữ liệu vào view
        require __DIR__ . '/../Views/dashboard.php';
    }
}
