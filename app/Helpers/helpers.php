<?php
// app/Helpers/helpers.php

// flash message (store in session)
function flash($key, $message = null) {
    if ($message === null) {
        if (isset($_SESSION['flash'][$key])) {
            $msg = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]);
            return $msg;
        }
        return null;
    }
    $_SESSION['flash'][$key] = $message;
}

// redirect helper
function redirect($url) {
    header("Location: $url");
    exit;
}

// escape for output
function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

// old value for form
function old($key) {
    return isset($_POST[$key]) ? e($_POST[$key]) : '';
}

// simple auth helpers
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function currentUserId() {
    return $_SESSION['user_id'] ?? null;
}

// require login (redirect to login if not)
function requireLogin() {
    if (!isLoggedIn()) {
        flash('error', 'Bạn cần đăng nhập để truy cập trang này.');
        redirect(BASE_URL . 'index.php?page=login');
    }
}
