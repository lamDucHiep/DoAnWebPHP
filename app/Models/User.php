<?php
// app/Models/User.php

class User {
    protected $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function findByEmail($email) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($name, $email, $passwordHash) {
        $stmt = $this->pdo->prepare("INSERT INTO users (name, email, password) VALUES (:name, :email, :password)");
        return $stmt->execute([
            'name' => $name,
            'email' => $email,
            'password' => $passwordHash
        ]);
    }

    // kiểm tra email tồn tại (ngoại trừ 1 id nếu cần)
    public function emailExists($email, $exceptUserId = null) {
        if ($exceptUserId) {
            $stmt = $this->pdo->prepare("SELECT id FROM users WHERE email = :email AND id != :id LIMIT 1");
            $stmt->execute(['email' => $email, 'id' => $exceptUserId]);
        } else {
            $stmt = $this->pdo->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
            $stmt->execute(['email' => $email]);
        }
        return (bool)$stmt->fetch();
    }

    // cập nhật name & email, và optional passwordHash (nếu null thì không đổi mật khẩu)
    public function update($id, $name, $email, $passwordHash = null) {
        if ($passwordHash !== null) {
            $stmt = $this->pdo->prepare("UPDATE users SET name = :name, email = :email, password = :password WHERE id = :id");
            return $stmt->execute([
                'name' => $name,
                'email' => $email,
                'password' => $passwordHash,
                'id' => $id
            ]);
        } else {
            $stmt = $this->pdo->prepare("UPDATE users SET name = :name, email = :email WHERE id = :id");
            return $stmt->execute([
                'name' => $name,
                'email' => $email,
                'id' => $id
            ]);
        }
    }
}
