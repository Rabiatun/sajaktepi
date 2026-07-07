<?php require_once 'config/db.php';
if (sudahLogin()) { header('Location: index.php'); exit; }

$step = (int)($_GET['step'] ?? 1);
if ($step === 2 && empty($_SESSION['reset_verified'])) { $step = 1; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Sandi — SajakTepi</title>
    <script>
        if (localStorage.getItem('tema') === 'dark' || (!localStorage.getItem('tema') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { darkMode: 'class' }</script>
</head>
<body class="bg-stone-50 dark:bg-stone-950 text-stone-800 dark:text-stone-100 min-h-screen flex flex-col transition-colors duration-200">

    <header class="border-b border-stone-200 dark:border-stone-800 py-6 px-8 flex items-center justify-between">
        <a href="index.php" class="text-2xl font-bold tracking-widest text-amber-500 dark:text-amber-400">SajakTepi</a>
        <?php require_once 'config/theme.php'; ?>
    </header>

    <main class="flex-1 flex items-center justify-center px-4">
        <div class="w-full max-w-sm">

            <!-- Indikator step -->
            <div class="flex items-center gap-2 mb-8">
                <?php foreach ([1 => 'Verifikasi', 2 => 'Sandi Baru'] as $i => $label): ?>
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold
                            <?= $step >= $i ? 'bg-amber-400 text-stone-950' : 'bg-stone-200 dark:bg-stone-800 text-stone-400 dark:text-stone-500' ?>">
                            <?= $i ?>
                        </div>
                        <?php if ($i < 2): ?>
                            <div class="h-px w-10 <?= $step > $i ? 'bg-amber-400' : 'bg-stone-200 dark:bg-stone-800' ?>"></div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
                <span class="text-stone-400 text-xs ml-1"><?= $step === 1 ? 'Verifikasi' : 'Sandi Baru' ?></span>
            </div>

            <?php if ($step === 1): ?>
                <h1 class="text-2xl font-bold text-amber-600 dark:text-amber-300 mb-2">Lupa Sandi</h1>
                <p class="text-stone-400 text-sm mb-8">Masukkan username dan email yang kamu daftarkan.</p>

                <?php if (isset($_GET['error'])): ?>
                    <p class="text-red-500 dark:text-red-400 text-sm mb-4">
                        <?= $_GET['error'] === 'notfound' ? 'Username dan email tidak cocok.' : 'Semua kolom wajib diisi.' ?>
                    </p>
                <?php endif; ?>

                <form action="proses_auth.php" method="POST" class="flex flex-col gap-4">
                    <input type="hidden" name="aksi" value="cek_identitas">
                    <div>
                        <label class="block text-sm text-stone-500 dark:text-stone-400 mb-1">Username</label>
                        <input type="text" name="username" required autofocus
                            class="w-full bg-white dark:bg-stone-900 border border-stone-300 dark:border-stone-700 rounded px-4 py-2 text-stone-800 dark:text-stone-100 focus:outline-none focus:border-amber-400">
                    </div>
                    <div>
                        <label class="block text-sm text-stone-500 dark:text-stone-400 mb-1">Email</label>
                        <input type="email" name="email" required
                            class="w-full bg-white dark:bg-stone-900 border border-stone-300 dark:border-stone-700 rounded px-4 py-2 text-stone-800 dark:text-stone-100 focus:outline-none focus:border-amber-400">
                    </div>
                    <button type="submit" class="bg-amber-400 text-stone-950 font-semibold py-2 rounded hover:bg-amber-300 transition mt-2">Lanjutkan</button>
                </form>

            <?php elseif ($step === 2): ?>
                <h1 class="text-2xl font-bold text-amber-600 dark:text-amber-300 mb-2">Sandi Baru</h1>
                <p class="text-stone-400 text-sm mb-8">Buat password baru untuk akunmu.</p>

                <?php if (isset($_GET['error'])): ?>
                    <p class="text-red-500 dark:text-red-400 text-sm mb-4">
                        <?php
                        if ($_GET['error'] === 'short')    echo 'Password minimal 6 karakter.';
                        if ($_GET['error'] === 'mismatch') echo 'Konfirmasi password tidak cocok.';
                        ?>
                    </p>
                <?php endif; ?>

                <form action="proses_auth.php" method="POST" class="flex flex-col gap-4">
                    <input type="hidden" name="aksi" value="reset_password">
                    <div>
                        <label class="block text-sm text-stone-500 dark:text-stone-400 mb-1">Password Baru</label>
                        <div class="relative">
                            <input type="password" name="password" id="input-password" required minlength="6" autofocus
                                class="w-full bg-white dark:bg-stone-900 border border-stone-300 dark:border-stone-700 rounded px-4 py-2 pr-10 text-stone-800 dark:text-stone-100 focus:outline-none focus:border-amber-400">
                            <button type="button" id="btn-password" onclick="toggleSandi('input-password','btn-password')"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-600 dark:hover:text-stone-300 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm text-stone-500 dark:text-stone-400 mb-1">Konfirmasi Password</label>
                        <div class="relative">
                            <input type="password" name="konfirm" id="input-konfirm" required minlength="6"
                                class="w-full bg-white dark:bg-stone-900 border border-stone-300 dark:border-stone-700 rounded px-4 py-2 pr-10 text-stone-800 dark:text-stone-100 focus:outline-none focus:border-amber-400">
                            <button type="button" id="btn-konfirm" onclick="toggleSandi('input-konfirm','btn-konfirm')"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-600 dark:hover:text-stone-300 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="bg-amber-400 text-stone-950 font-semibold py-2 rounded hover:bg-amber-300 transition mt-2">Simpan Password</button>
                </form>
            <?php endif; ?>

            <p class="text-center text-stone-400 text-xs mt-8">
                <a href="login.php" class="hover:text-amber-500 dark:hover:text-amber-400 transition">← Kembali ke halaman masuk</a>
            </p>

        </div>
    </main>

    <?php require_once 'config/toggle_sandi.php'; ?>
</body>
</html>
