<?php
session_start();

$DB_HOST = "localhost";
$DB_NAME = "todo_app";
$DB_USER = "root";
$DB_PASS = "";

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die("Database Connection Failed: " . $e->getMessage());
}

function e($str) {
    return htmlspecialchars($str, ENT_QUOTES, "UTF-8");
}

function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: authlogin.php");
        exit;
    }
}
?>
