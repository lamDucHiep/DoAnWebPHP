<?php
// app/Controllers/ProfileController.php

class ProfileController {
    protected $pdo;
    protected $userModel;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
        $this->userModel = new User($this->pdo);
    }

    // Hiển thị trang profile
    public function show() {
        $userId = currentUserId();
        $user = $this->userModel->findById($userId);
        require __DIR__ . '/../Views/profile/show.php';
    }

    // Hiển thị form edit
    public function edit() {
        $userId = currentUserId();
        $user = $this->userModel->findById($userId);
        require __DIR__ . '/../Views/profile/edit.php';
    }

    // Xử lý cập nhật (name + email; optional đổi mật khẩu)
    public function update() {
        $userId = currentUserId();
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $new_password_confirm = $_POST['new_password_confirm'] ?? '';

        if ($name === '' || $email === '') {
            flash('error', 'Vui lòng điền tên và email.');
            redirect(BASE_URL . 'index.php?page=profile_edit');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Email không hợp lệ.');
            redirect(BASE_URL . 'index.php?page=profile_edit');
        }

        // check email đã dùng bởi user khác chưa
        if ($this->userModel->emailExists($email, $userId)) {
            flash('error', 'Email đã được sử dụng bởi tài khoản khác.');
            redirect(BASE_URL . 'index.php?page=profile_edit');
        }

        // nếu user muốn đổi mật khẩu: cần nhập current_password và confirm new password
        $passwordHash = null;
        if ($new_password !== '' || $new_password_confirm !== '') {
            if ($new_password !== $new_password_confirm) {
                flash('error', 'Mật khẩu mới và xác nhận không khớp.');
                redirect(BASE_URL . 'index.php?page=profile_edit');
            }
            // verify current password
            $user = $this->userModel->findById($userId);
            if (!$user || !password_verify($current_password, $user['password'])) {
                flash('error', 'Mật khẩu hiện tại không đúng.');
                redirect(BASE_URL . 'index.php?page=profile_edit');
            }
            if (strlen($new_password) < 6) {
                flash('error', 'Mật khẩu mới phải >= 6 kí tự.');
                redirect(BASE_URL . 'index.php?page=profile_edit');
            }
            $passwordHash = password_hash($new_password, PASSWORD_DEFAULT);
        }

        $ok = $this->userModel->update($userId, $name, $email, $passwordHash);
        if ($ok) {
            // update session name/email if needed
            $_SESSION['user_name'] = $name;
            flash('success', 'Cập nhật thông tin thành công.');
            redirect(BASE_URL . 'index.php?page=profile');
        } else {
            flash('error', 'Cập nhật thất bại, thử lại.');
            redirect(BASE_URL . 'index.php?page=profile_edit');
        }
    }
}
