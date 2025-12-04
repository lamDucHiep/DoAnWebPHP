<?php
// app/config.php
session_start();

define('BASE_URL', '/finance-app/public/');

define('DB_HOST', 'localhost');
define('DB_NAME', 'finance_app');
define('DB_USER', 'root');
define('DB_PASS', '');

// PDO connection
try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    die("DB connection failed: " . $e->getMessage());
}

// Simple autoloading
spl_autoload_register(function($class){
    $paths = [
        __DIR__ . "/Controllers/$class.php",
        __DIR__ . "/Models/$class.php",
    ];
    foreach($paths as $p) {
        if (file_exists($p)) require_once $p;
    }
});

// helpers
require_once __DIR__ . '/Helpers/helpers.php';
