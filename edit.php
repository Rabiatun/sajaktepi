<?php
require_once 'config/db.php';
if (!sudahLogin()) { header('Location: login.php'); exit; }

$id  = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$uid = (int) userLogin()['id'];

$stmt = $pdo->prepare("SELECT * FROM sajak WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $uid]);
$s = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$s) { header('Location: index.php'); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Sajak — SajakTepi</title>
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
        <a href="sajak.php?id=<?= $s['id'] ?>" class="text-amber-500 dark:text-amber-400 text-sm hover:underline">← Kembali</a>
        <?php require_once 'config/theme.php'; ?>
    </header>

    <main class="max-w-xl mx-auto px-6 py-14">
        <h1 class="text-2xl font-bold text-amber-600 dark:text-amber-300 mb-8">Edit Sajak</h1>

        <?php if (isset($_GET['error'])): ?>
            <p class="text-red-500 dark:text-red-400 text-sm mb-4">Semua kolom wajib diisi.</p>
        <?php endif; ?>

        <form action="proses.php" method="POST" class="flex flex-col gap-5">
            <input type="hidden" name="aksi" value="edit">
            <input type="hidden" name="id" value="<?= $s['id'] ?>">
            <div>
                <label class="block text-sm text-stone-500 dark:text-stone-400 mb-1">Judul</label>
                <input type="text" name="judul" value="<?= htmlspecialchars($s['judul']) ?>" required
                    class="w-full bg-white dark:bg-stone-900 border border-stone-300 dark:border-stone-700 rounded px-4 py-2 text-stone-800 dark:text-stone-100 focus:outline-none focus:border-amber-400">
            </div>
            <div>
                <label class="block text-sm text-stone-500 dark:text-stone-400 mb-1">Isi Sajak</label>
                <textarea name="isi" rows="12" required
                    class="w-full bg-white dark:bg-stone-900 border border-stone-300 dark:border-stone-700 rounded px-4 py-2 text-stone-800 dark:text-stone-100 focus:outline-none focus:border-amber-400 resize-none"><?= htmlspecialchars($s['isi']) ?></textarea>
            </div>
            <button type="submit" class="bg-amber-400 text-stone-950 font-semibold py-2 rounded hover:bg-amber-300 transition">Simpan Perubahan</button>
        </form>
    </main>

</body>
</html>
