<?php
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

if (!sudahLogin()) {
    header('Location: login.php');
    exit;
}

$aksi = $_POST['aksi'] ?? 'tambah';
$uid  = (int) userLogin()['id'];

if ($aksi === 'hapus') {
    $id = (int)($_POST['id'] ?? 0);
    $cek = $pdo->prepare("SELECT id FROM sajak WHERE id = ? AND user_id = ?");
    $cek->execute([$id, $uid]);
    if ($cek->fetch()) {
        $pdo->prepare("DELETE FROM sajak WHERE id = ?")->execute([$id]);
    }
    header('Location: index.php');
    exit;
}

if ($aksi === 'edit') {
    $id    = (int)($_POST['id'] ?? 0);
    $judul = trim($_POST['judul'] ?? '');
    $isi   = trim($_POST['isi'] ?? '');

    if (!$id || !$judul || !$isi) {
        header("Location: edit.php?id=$id&error=1");
        exit;
    }

    $cek = $pdo->prepare("SELECT id FROM sajak WHERE id = ? AND user_id = ?");
    $cek->execute([$id, $uid]);
    if ($cek->fetch()) {
        $pdo->prepare("UPDATE sajak SET judul = ?, isi = ? WHERE id = ?")->execute([$judul, $isi, $id]);
    }
    header("Location: sajak.php?id=$id");
    exit;
}

// tambah
$judul = trim($_POST['judul'] ?? '');
$isi   = trim($_POST['isi'] ?? '');

if (!$judul || !$isi) {
    header('Location: tambah.php?error=1');
    exit;
}

$stmt = $pdo->prepare("INSERT INTO sajak (user_id, judul, isi) VALUES (?, ?, ?)");
$stmt->execute([$uid, $judul, $isi]);

header('Location: index.php');
exit;
