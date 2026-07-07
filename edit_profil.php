<?php
require_once 'config/db.php';
if (!sudahLogin()) { header('Location: login.php'); exit; }

$uid = (int) userLogin()['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bio = trim($_POST['bio'] ?? '');
    $pdo->prepare("UPDATE users SET bio = ? WHERE id = ?")->execute([$bio, $uid]);
    $u = userLogin();
    header("Location: profil.php?u=" . urlencode($u['username']));
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$uid]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil — SajakTepi</title>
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
        <a href="profil.php?u=<?= urlencode($user['username']) ?>" class="text-amber-500 dark:text-amber-400 text-sm hover:underline">← Kembali ke Profil</a>
        <?php require_once 'config/theme.php'; ?>
    </header>

    <main class="max-w-md mx-auto px-6 py-14">
        <h1 class="text-2xl font-bold text-amber-600 dark:text-amber-300 mb-8">Edit Profil</h1>

        <form method="POST" class="flex flex-col gap-5">
            <div>
                <label class="block text-sm text-stone-500 dark:text-stone-400 mb-1">Nama</label>
                <p class="text-stone-700 dark:text-stone-300"><?= htmlspecialchars($user['nama']) ?></p>
            </div>
            <div>
                <label class="block text-sm text-stone-500 dark:text-stone-400 mb-1">Username</label>
                <p class="text-stone-700 dark:text-stone-300">@<?= htmlspecialchars($user['username']) ?></p>
            </div>
            <div>
                <label class="block text-sm text-stone-500 dark:text-stone-400 mb-1">Bio</label>
                <textarea name="bio" rows="4" placeholder="Ceritakan sedikit tentang dirimu..."
                    class="w-full bg-white dark:bg-stone-900 border border-stone-300 dark:border-stone-700 rounded px-4 py-2 text-stone-800 dark:text-stone-100 focus:outline-none focus:border-amber-400 resize-none"><?= htmlspecialchars($user['bio'] ?? '') ?></textarea>
            </div>
            <button type="submit" class="bg-amber-400 text-stone-950 font-semibold py-2 rounded hover:bg-amber-300 transition">Simpan</button>
        </form>
    </main>

</body>
</html>
