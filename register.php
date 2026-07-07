<?php require_once 'config/db.php';
if (sudahLogin()) { header('Location: index.php'); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — SajakTepi</title>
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
            <h1 class="text-2xl font-bold text-amber-600 dark:text-amber-300 mb-2">Buat Akun</h1>
            <p class="text-stone-400 text-sm mb-8">Sudah punya akun? <a href="login.php" class="text-amber-500 dark:text-amber-400 hover:underline">Masuk di sini</a></p>

            <?php if (isset($_GET['error'])): ?>
                <p class="text-red-500 dark:text-red-400 text-sm mb-4">
                    <?php
                    $err = $_GET['error'];
                    if ($err === 'exists_username') echo 'Username sudah dipakai, coba yang lain.';
                    elseif ($err === 'exists_email') echo 'Email sudah terdaftar.';
                    elseif ($err === 'short') echo 'Password minimal 6 karakter.';
                    else echo 'Semua kolom wajib diisi.';
                    ?>
                </p>
            <?php endif; ?>

            <form action="proses_auth.php" method="POST" class="flex flex-col gap-4">
                <input type="hidden" name="aksi" value="register">
                <div>
                    <label class="block text-sm text-stone-500 dark:text-stone-400 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama" required autofocus
                        class="w-full bg-white dark:bg-stone-900 border border-stone-300 dark:border-stone-700 rounded px-4 py-2 text-stone-800 dark:text-stone-100 focus:outline-none focus:border-amber-400">
                </div>
                <div>
                    <label class="block text-sm text-stone-500 dark:text-stone-400 mb-1">Username</label>
                    <input type="text" name="username" required pattern="[a-zA-Z0-9_]+" title="Hanya huruf, angka, dan underscore"
                        class="w-full bg-white dark:bg-stone-900 border border-stone-300 dark:border-stone-700 rounded px-4 py-2 text-stone-800 dark:text-stone-100 focus:outline-none focus:border-amber-400">
                </div>
                <div>
                    <label class="block text-sm text-stone-500 dark:text-stone-400 mb-1">Email</label>
                    <input type="email" name="email" required
                        class="w-full bg-white dark:bg-stone-900 border border-stone-300 dark:border-stone-700 rounded px-4 py-2 text-stone-800 dark:text-stone-100 focus:outline-none focus:border-amber-400">
                </div>
                <div>
                    <label class="block text-sm text-stone-500 dark:text-stone-400 mb-1">Password</label>
                    <div class="relative">
                        <input type="password" name="password" id="input-password" required minlength="6"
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
                <button type="submit" class="bg-amber-400 text-stone-950 font-semibold py-2 rounded hover:bg-amber-300 transition mt-2">Buat Akun</button>
            </form>
        </div>
    </main>

    <?php require_once 'config/toggle_sandi.php'; ?>
</body>
</html>
