<?php
// app/Controllers/AuthController.php

class AuthController {
    protected $pdo;
    protected $userModel;

    public function __construct() {
        // $pdo is defined in app/config.php
        global $pdo;
        $this->pdo = $pdo;
        $this->userModel = new User($this->pdo);
    }

    public function showLogin() {
        require __DIR__ . '/../Views/auth/login.php';
    }

    public function login() {
        // simple POST handling
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            flash('error', 'Vui lòng nhập email và mật khẩu.');
            redirect(BASE_URL . 'index.php?page=login');
        }

        $user = $this->userModel->findByEmail($email);
        if (!$user) {
            flash('error', 'Email hoặc mật khẩu không đúng.');
            redirect(BASE_URL . 'index.php?page=login');
        }

        if (!password_verify($password, $user['password'])) {
            flash('error', 'Email hoặc mật khẩu không đúng.');
            redirect(BASE_URL . 'index.php?page=login');
        }

        // login success: set session
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];

        flash('success', 'Đăng nhập thành công. Chào ' . $user['name'] . '!');
        redirect(BASE_URL . 'index.php?page=dashboard');
    }

    public function showRegister() {
        require __DIR__ . '/../Views/auth/register.php';
    }

    public function register() {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $password_confirm = $_POST['password_confirm'] ?? '';

        if ($name === '' || $email === '' || $password === '') {
            flash('error', 'Vui lòng điền đầy đủ thông tin.');
            redirect(BASE_URL . 'index.php?page=register');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Email không hợp lệ.');
            redirect(BASE_URL . 'index.php?page=register');
        }

        if ($password !== $password_confirm) {
            flash('error', 'Mật khẩu và xác nhận mật khẩu không khớp.');
            redirect(BASE_URL . 'index.php?page=register');
        }

        // check email exists
        if ($this->userModel->findByEmail($email)) {
            flash('error', 'Email đã được sử dụng.');
            redirect(BASE_URL . 'index.php?page=register');
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $ok = $this->userModel->create($name, $email, $passwordHash);

        if ($ok) {
            flash('success', 'Đăng ký thành công. Bạn có thể đăng nhập ngay.');
            redirect(BASE_URL . 'index.php?page=login');
        } else {
            flash('error', 'Đăng ký thất bại, thử lại sau.');
            redirect(BASE_URL . 'index.php?page=register');
        }
    }

    public function logout() {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
        redirect(BASE_URL . 'index.php?page=login');
    }
}
