<?php
require_once 'config/db.php';

$username = trim($_GET['u'] ?? '');
if (!$username) { header('Location: index.php'); exit; }

$stmt = $pdo->prepare("SELECT id, nama, username, bio, dibuat_pada FROM users WHERE username = ?");
$stmt->execute([$username]);
$profil = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$profil) { header('Location: index.php'); exit; }

$sajaks = $pdo->prepare("SELECT * FROM sajak WHERE user_id = ? ORDER BY dibuat_pada DESC");
$sajaks->execute([$profil['id']]);
$sajaks = $sajaks->fetchAll(PDO::FETCH_ASSOC);

$milikSendiri = sudahLogin() && userLogin()['id'] == $profil['id'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($profil['nama']) ?> — SajakTepi</title>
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
        <a href="index.php" class="text-2xl font-bold tracking-widest text-amber-500 dark:text-amber-400">SajakTepi</a>
        <div class="flex items-center gap-3">
            <?php require_once 'config/theme.php'; ?>
            <?php if (sudahLogin()): $u = userLogin(); ?>
                <a href="tambah.php" class="bg-amber-400 text-stone-950 px-4 py-2 rounded text-sm font-semibold hover:bg-amber-300 transition">+ Tulis Sajak</a>
                <a href="profil.php?u=<?= urlencode($u['username']) ?>" class="flex items-center gap-2 hover:opacity-80 transition">
                    <div class="w-8 h-8 rounded-full bg-amber-400 text-stone-950 flex items-center justify-center text-sm font-bold">
                        <?= strtoupper(mb_substr($u['nama'], 0, 1)) ?>
                    </div>
                </a>
                <a href="logout.php" class="text-stone-400 text-sm hover:text-stone-600 dark:hover:text-stone-200 transition">Keluar</a>
            <?php else: ?>
                <a href="login.php" class="text-stone-500 dark:text-stone-300 text-sm hover:text-stone-800 dark:hover:text-white transition">Masuk</a>
                <a href="register.php" class="bg-amber-400 text-stone-950 px-4 py-2 rounded text-sm font-semibold hover:bg-amber-300 transition">Daftar</a>
            <?php endif; ?>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-12">

        <div class="flex items-center gap-6 mb-10">
            <div class="w-16 h-16 rounded-full bg-amber-400 text-stone-950 flex items-center justify-center text-2xl font-bold flex-shrink-0">
                <?= strtoupper(mb_substr($profil['nama'], 0, 1)) ?>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-amber-600 dark:text-amber-300"><?= htmlspecialchars($profil['nama']) ?></h1>
                <p class="text-stone-400 text-sm">@<?= htmlspecialchars($profil['username']) ?></p>
                <?php if ($profil['bio']): ?>
                    <p class="text-stone-600 dark:text-stone-300 text-sm mt-2"><?= htmlspecialchars($profil['bio']) ?></p>
                <?php endif; ?>
                <p class="text-stone-400 text-xs mt-1">Bergabung <?= date('M Y', strtotime($profil['dibuat_pada'])) ?></p>
            </div>
            <?php if ($milikSendiri): ?>
            <a href="edit_profil.php" class="ml-auto text-sm text-stone-500 dark:text-stone-400 border border-stone-300 dark:border-stone-700 px-4 py-2 rounded hover:border-stone-400 dark:hover:border-stone-500 hover:text-stone-700 dark:hover:text-stone-200 transition">Edit Profil</a>
            <?php endif; ?>
        </div>

        <h2 class="text-stone-400 text-sm mb-6"><?= count($sajaks) ?> sajak ditulis</h2>

        <?php if (empty($sajaks)): ?>
            <p class="text-stone-400 text-center mt-16">Belum ada sajak.</p>
        <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($sajaks as $s): ?>
            <div class="bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 rounded-xl p-6 hover:border-amber-400 dark:hover:border-amber-400 transition flex flex-col justify-between shadow-sm dark:shadow-none">
                <div>
                    <h3 class="text-lg font-semibold text-amber-600 dark:text-amber-300 mb-3"><?= htmlspecialchars($s['judul']) ?></h3>
                    <p class="text-stone-600 dark:text-stone-300 text-sm leading-relaxed whitespace-pre-line line-clamp-5"><?= htmlspecialchars($s['isi']) ?></p>
                </div>
                <div class="mt-5 flex items-center justify-between">
                    <span class="text-stone-400 dark:text-stone-600 text-xs"><?= date('d M Y', strtotime($s['dibuat_pada'])) ?></span>
                    <div class="flex gap-3 items-center">
                        <a href="sajak.php?id=<?= $s['id'] ?>" class="text-amber-500 dark:text-amber-400 text-xs hover:underline">Baca</a>
                        <?php if ($milikSendiri): ?>
                            <a href="edit.php?id=<?= $s['id'] ?>" class="text-blue-500 dark:text-blue-400 text-xs hover:underline">Edit</a>
                            <form action="proses.php" method="POST" onsubmit="hapusKonfirm(this); return false;">
                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="id" value="<?= $s['id'] ?>">
                                <button type="submit" class="text-red-500 dark:text-red-400 text-xs hover:underline bg-transparent border-none cursor-pointer p-0">Hapus</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </main>

    <?php require_once 'config/modal.php'; ?>
</body>
</html>
