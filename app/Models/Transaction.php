<?php
// app/Models/Transaction.php

class Transaction {
    protected $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function allByUser($userId, $limit = 100, $offset = 0) {
        $stmt = $this->pdo->prepare("
            SELECT t.*, c.name as category_name
            FROM transactions t
            LEFT JOIN categories c ON t.category_id = c.id
            WHERE t.user_id = :user_id
            ORDER BY t.occurred_at DESC, t.created_at DESC
            LIMIT :limit OFFSET :offset
        ");
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id, $userId) {
        $stmt = $this->pdo->prepare("SELECT * FROM transactions WHERE id = :id AND user_id = :user_id LIMIT 1");
        $stmt->execute(['id' => $id, 'user_id' => $userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($userId, $categoryId, $amount, $type, $note, $occurred_at) {
        $stmt = $this->pdo->prepare("
            INSERT INTO transactions (user_id, category_id, amount, type, note, occurred_at)
            VALUES (:user_id, :category_id, :amount, :type, :note, :occurred_at)
        ");
        return $stmt->execute([
            'user_id' => $userId,
            'category_id' => $categoryId ?: null,
            'amount' => $amount,
            'type' => $type,
            'note' => $note,
            'occurred_at' => $occurred_at
        ]);
    }

    public function update($id, $userId, $categoryId, $amount, $type, $note, $occurred_at) {
        $stmt = $this->pdo->prepare("
            UPDATE transactions
            SET category_id = :category_id, amount = :amount, type = :type, note = :note, occurred_at = :occurred_at
            WHERE id = :id AND user_id = :user_id
        ");
        return $stmt->execute([
            'category_id' => $categoryId ?: null,
            'amount' => $amount,
            'type' => $type,
            'note' => $note,
            'occurred_at' => $occurred_at,
            'id' => $id,
            'user_id' => $userId
        ]);
    }

    public function delete($id, $userId) {
        $stmt = $this->pdo->prepare("DELETE FROM transactions WHERE id = :id AND user_id = :user_id");
        return $stmt->execute(['id' => $id, 'user_id' => $userId]);
    }

    public function summaryByMonth($userId, $yearMonth) {
        // optional helper: sum income/expense for a month like '2025-12'
        $stmt = $this->pdo->prepare("
            SELECT type, SUM(amount) as total
            FROM transactions
            WHERE user_id = :user_id AND DATE_FORMAT(occurred_at, '%Y-%m') = :ym
            GROUP BY type
        ");
        $stmt->execute(['user_id' => $userId, 'ym' => $yearMonth]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
