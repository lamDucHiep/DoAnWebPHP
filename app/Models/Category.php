<?php
// app/Models/Category.php

class Category {
    protected $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getByUser($userId) {
        $stmt = $this->pdo->prepare("SELECT * FROM categories WHERE user_id = :user_id ORDER BY name ASC");
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // optional helper to create default categories for a user
    public function ensureDefaults($userId) {
        $defaults = [
            ['name' => 'Lương', 'type' => 'income'],
            ['name' => 'Quà tặng', 'type' => 'income'],
            ['name' => 'Ăn uống', 'type' => 'expense'],
            ['name' => 'Đi lại', 'type' => 'expense'],
            ['name' => 'Hóa đơn', 'type' => 'expense']
        ];
        foreach ($defaults as $d) {
            $stmt = $this->pdo->prepare("SELECT id FROM categories WHERE user_id = :uid AND name = :name LIMIT 1");
            $stmt->execute(['uid' => $userId, 'name' => $d['name']]);
            if (!$stmt->fetch()) {
                $i = $this->pdo->prepare("INSERT INTO categories (user_id, name, type) VALUES (:uid, :name, :type)");
                $i->execute(['uid' => $userId, 'name' => $d['name'], 'type' => $d['type']]);
            }
        }
    }
}
