<?php
// app/Controllers/TransactionController.php

class TransactionController {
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
        $userId = currentUserId();
        // basic pagination params (optional)
        $limit = 100;
        $transactions = $this->transactionModel->allByUser($userId, $limit, 0);
        require __DIR__ . '/../Views/transactions/list.php';
    }

    public function create() {
        $categories = $this->categoryModel->getByUser(currentUserId());
        $transaction = null; // empty form
        require __DIR__ . '/../Views/transactions/form.php';
    }

    public function store() {
        $userId = currentUserId();
        $categoryId = $_POST['category_id'] ?? null;
        $amount = $_POST['amount'] ?? '';
        $type = $_POST['type'] ?? 'expense';
        $note = $_POST['note'] ?? '';
        $occurred_at = $_POST['occurred_at'] ?? date('Y-m-d');

        // simple validation
        if (!is_numeric($amount) || $amount <= 0) {
            flash('error', 'Số tiền không hợp lệ.');
            redirect(BASE_URL . 'index.php?page=transaction_create');
        }
        if (!in_array($type, ['income', 'expense'])) {
            flash('error', 'Loại giao dịch không hợp lệ.');
            redirect(BASE_URL . 'index.php?page=transaction_create');
        }

        $ok = $this->transactionModel->create($userId, $categoryId, $amount, $type, $note, $occurred_at);
        if ($ok) {
            flash('success', 'Thêm giao dịch thành công.');
        } else {
            flash('error', 'Thêm giao dịch thất bại.');
        }
        redirect(BASE_URL . 'index.php?page=transactions');
    }

    public function edit() {
        $id = $_GET['id'] ?? null;
        $userId = currentUserId();
        if (!$id) {
            redirect(BASE_URL . 'index.php?page=transactions');
        }
        $transaction = $this->transactionModel->find($id, $userId);
        if (!$transaction) {
            flash('error', 'Giao dịch không tồn tại.');
            redirect(BASE_URL . 'index.php?page=transactions');
        }
        $categories = $this->categoryModel->getByUser($userId);
        require __DIR__ . '/../Views/transactions/form.php';
    }

    public function update() {
        $id = $_POST['id'] ?? null;
        $userId = currentUserId();
        if (!$id) redirect(BASE_URL . 'index.php?page=transactions');

        $categoryId = $_POST['category_id'] ?? null;
        $amount = $_POST['amount'] ?? '';
        $type = $_POST['type'] ?? 'expense';
        $note = $_POST['note'] ?? '';
        $occurred_at = $_POST['occurred_at'] ?? date('Y-m-d');

        if (!is_numeric($amount) || $amount <= 0) {
            flash('error', 'Số tiền không hợp lệ.');
            redirect(BASE_URL . 'index.php?page=transaction_edit&id=' . $id);
        }

        $ok = $this->transactionModel->update($id, $userId, $categoryId, $amount, $type, $note, $occurred_at);
        if ($ok) flash('success', 'Cập nhật giao dịch thành công.');
        else flash('error', 'Cập nhật thất bại.');

        redirect(BASE_URL . 'index.php?page=transactions');
    }

    public function delete() {
        $id = $_POST['id'] ?? null;
        $userId = currentUserId();
        if (!$id) redirect(BASE_URL . 'index.php?page=transactions');

        $ok = $this->transactionModel->delete($id, $userId);
        if ($ok) flash('success', 'Xóa giao dịch thành công.');
        else flash('error', 'Xóa thất bại.');

        redirect(BASE_URL . 'index.php?page=transactions');
    }
}
