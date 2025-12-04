<?php
require_once __DIR__ . '/../app/config.php';

$page = $_GET['page'] ?? 'dashboard';

switch($page) {
    // Auth
    case 'login':
        (new AuthController())->showLogin();
        break;
    case 'login_action':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') (new AuthController())->login();
        else redirect(BASE_URL . 'index.php?page=login');
        break;
    case 'logout':
        (new AuthController())->logout();
        break;
    case 'register':
        (new AuthController())->showRegister();
        break;
    case 'register_action':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') (new AuthController())->register();
        else redirect(BASE_URL . 'index.php?page=register');
        break;

    // Dashboard & transactions (require login)
    case 'dashboard':
        requireLogin();
        (new DashboardController())->index();
        break;

    // Transactions
    case 'transactions':
        requireLogin();
        (new TransactionController())->index();
        break;
    case 'transaction_create':
        requireLogin();
        (new TransactionController())->create();
        break;
    case 'transaction_store':
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') (new TransactionController())->store();
        else redirect(BASE_URL . 'index.php?page=transactions');
        break;
    case 'transaction_edit':
        requireLogin();
        (new TransactionController())->edit();
        break;
    case 'transaction_update':
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') (new TransactionController())->update();
        else redirect(BASE_URL . 'index.php?page=transactions');
        break;
    case 'transaction_delete':
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') (new TransactionController())->delete();
        else redirect(BASE_URL . 'index.php?page=transactions');
        break;

    // Profile
    case 'profile':
        requireLogin();
        (new ProfileController())->show();
        break;
    case 'profile_edit':
        requireLogin();
        (new ProfileController())->edit();
        break;
    case 'profile_update':
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') (new ProfileController())->update();
        else redirect(BASE_URL . 'index.php?page=profile');
        break;


    default:
        // default to dashboard
        requireLogin();
        (new DashboardController())->index();
}
