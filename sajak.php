<?php
require_once 'config/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT sajak.*, users.nama, users.username FROM sajak JOIN users ON sajak.user_id = users.id WHERE sajak.id = ?");
$stmt->execute([$id]);
$s = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$s) { header('Location: index.php'); exit; }

$milik = sudahLogin() && userLogin()['id'] == $s['user_id'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($s['judul']) ?> — SajakTepi</title>
    <script>
        if (localStorage.getItem('tema') === 'dark' || (!localStorage.getItem('tema') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { darkMode: 'class' }</script>
</head>
<body class="bg-stone-50 dark:bg-stone-950 text-stone-800 dark:text-stone-100 min-h-screen transition-colors duration-200">

    <header class="border-b border-stone-200 dark:border-stone-800 py-5 px-8 flex items-center justify-between">
        <a href="index.php" class="text-amber-500 dark:text-amber-400 text-sm hover:underline">← Kembali</a>
        <div class="flex items-center gap-4">
            <?php require_once 'config/theme.php'; ?>
            <?php if ($milik): ?>
                <a href="edit.php?id=<?= $s['id'] ?>" class="text-blue-500 dark:text-blue-400 text-sm hover:underline">Edit</a>
                <form action="proses.php" method="POST" onsubmit="hapusKonfirm(this); return false;">
                    <input type="hidden" name="aksi" value="hapus">
                    <input type="hidden" name="id" value="<?= $s['id'] ?>">
                    <button type="submit" class="text-red-500 dark:text-red-400 text-sm hover:underline bg-transparent border-none cursor-pointer p-0">Hapus</button>
                </form>
            <?php endif; ?>
        </div>
    </header>

    <main class="max-w-2xl mx-auto px-6 py-14">
        <h1 class="text-3xl font-bold text-amber-600 dark:text-amber-300 mb-2"><?= htmlspecialchars($s['judul']) ?></h1>
        <p class="text-stone-400 text-sm mb-10">
            oleh <a href="profil.php?u=<?= urlencode($s['username']) ?>" class="hover:text-amber-500 dark:hover:text-amber-400 transition"><?= htmlspecialchars($s['nama']) ?></a>
            &bull; <?= date('d M Y', strtotime($s['dibuat_pada'])) ?>
        </p>
        <p class="text-stone-700 dark:text-stone-200 text-base leading-9 whitespace-pre-line"><?= htmlspecialchars($s['isi']) ?></p>
    </main>

    <?php require_once 'config/modal.php'; ?>
</body>
</html>
