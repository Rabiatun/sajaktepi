<?php
session_start();

$host = 'localhost';
$db   = 'sajaktepi';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}

function sudahLogin(): bool {
    return isset($_SESSION['user_id']);
}

function userLogin(): array {
    return $_SESSION['user'] ?? [];
}
