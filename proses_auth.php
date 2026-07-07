<?php
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$aksi = $_POST['aksi'] ?? '';

if ($aksi === 'register') {
    $nama     = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$nama || !$username || !$email || !$password) {
        header('Location: register.php?error=empty');
        exit;
    }

    if (strlen($password) < 6) {
        header('Location: register.php?error=short');
        exit;
    }

    $cek = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $cek->execute([$username]);
    if ($cek->fetch()) {
        header('Location: register.php?error=exists_username');
        exit;
    }

    $cek2 = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $cek2->execute([$email]);
    if ($cek2->fetch()) {
        header('Location: register.php?error=exists_email');
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (nama, username, email, password) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nama, $username, $email, $hash]);

    header('Location: login.php?registered=1');
    exit;
}

if ($aksi === 'login') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$username || !$password) {
        header('Location: login.php?error=empty');
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify($password, $user['password'])) {
        header('Location: login.php?error=invalid');
        exit;
    }

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user']    = [
        'id'       => $user['id'],
        'nama'     => $user['nama'],
        'username' => $user['username'],
    ];

    header('Location: index.php');
    exit;
}

if ($aksi === 'cek_identitas') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');

    if (!$username || !$email) {
        header('Location: lupa_sandi.php?error=empty');
        exit;
    }

    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? AND email = ?");
    $stmt->execute([$username, $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        header('Location: lupa_sandi.php?error=notfound');
        exit;
    }

    $_SESSION['reset_username'] = $username;
    $_SESSION['reset_verified'] = true;
    header('Location: lupa_sandi.php?step=2');
    exit;
}

if ($aksi === 'reset_password') {
    $username = $_SESSION['reset_username'] ?? '';
    $verified = $_SESSION['reset_verified'] ?? false;
    $password = $_POST['password'] ?? '';
    $konfirm  = $_POST['konfirm'] ?? '';

    if (!$username || !$verified) {
        header('Location: lupa_sandi.php');
        exit;
    }

    if (strlen($password) < 6) {
        header('Location: lupa_sandi.php?step=2&error=short');
        exit;
    }

    if ($password !== $konfirm) {
        header('Location: lupa_sandi.php?step=2&error=mismatch');
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $pdo->prepare("UPDATE users SET password = ? WHERE username = ?")->execute([$hash, $username]);

    unset($_SESSION['reset_username'], $_SESSION['reset_verified']);
    header('Location: login.php?reset=1');
    exit;
}

header('Location: index.php');
exit;
