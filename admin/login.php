<?php
// =====================================================================
// admin/login.php — Halaman Login Admin
// =====================================================================
session_start();

// Kalau sudah login, langsung ke dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php');
    exit;
}

// =====================================================================
// KONFIGURASI AKUN ADMIN
// Ganti username dan password di bawah sesuai keinginan kamu
// Password disimpan sebagai hash SHA-256 untuk keamanan
// Cara buat hash: jalankan php -r "echo hash('sha256', 'passwordmu');"
// Atau pakai: https://emn178.github.io/online-tools/sha256.html
// =====================================================================
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD_HASH', hash('sha256', 'admin123')); // Default password: admin123
// =====================================================================

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === ADMIN_USERNAME && hash('sha256', $password) === ADMIN_PASSWORD_HASH) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user']      = $username;
        $_SESSION['login_time']      = time();

        header('Location: dashboard.php');
        exit;
    } else {
        $error = "Username atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — PT Aneka Sistem Informasi</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="../assets/img/logo.png">

    <style>
        body { font-family: 'Poppins', sans-serif; }
        .login-bg {
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #7f1d1d 100%);
            min-height: 100vh;
        }
        .card {
            background: rgba(255,255,255,0.97);
        }
        .btn-login {
            background: linear-gradient(135deg, #1e3a8a, #7f1d1d);
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #1e40af, #991b1b);
            transform: translateY(-1px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        }
        @keyframes fadeIn {
            from { opacity:0; transform:translateY(30px); }
            to   { opacity:1; transform:translateY(0); }
        }
        .animate-in { animation: fadeIn 0.5s ease forwards; }
    </style>
</head>

<body class="login-bg flex items-center justify-center px-4 py-10">

    <div class="w-full max-w-md animate-in">

        <!-- Back to home -->
        <div class="text-center mb-6">
            <a href="../index.php" class="text-slate-300 text-sm hover:text-white transition">
                ← Kembali ke Halaman Utama
            </a>
        </div>

        <!-- Card Login -->
        <div class="card rounded-3xl shadow-2xl overflow-hidden">

            <!-- Header card -->
            <div class="bg-gradient-to-r from-blue-950 to-red-950 px-8 py-7 text-center">
                <div class="w-16 h-16 bg-white rounded-full mx-auto mb-3 flex items-center justify-center shadow-lg overflow-hidden">
                    <img src="../assets/img/logo.png" alt="Logo" class="w-full h-full object-cover">
                </div>
                <h1 class="text-white font-bold text-xl">Panel Admin</h1>
                <p class="text-slate-300 text-xs mt-1">PT Aneka Sistem Informasi</p>
            </div>

            <!-- Form -->
            <div class="px-8 py-8">

                <h2 class="text-slate-800 font-bold text-lg mb-1">Masuk sebagai Admin</h2>
                <p class="text-slate-500 text-sm mb-6">Hanya untuk pengelola sertifikat yang berwenang.</p>

                <?php if ($error): ?>
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm mb-5">
                    ❌ <?= htmlspecialchars($error) ?>
                </div>
                <?php endif; ?>

                <form method="POST" class="space-y-4">

                    <div>
                        <label class="block text-slate-700 text-sm font-medium mb-1">Username</label>
                        <input
                            type="text"
                            name="username"
                            required
                            autocomplete="username"
                            placeholder="Masukkan username"
                            class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-700 text-sm"
                        >
                    </div>

                    <div>
                        <label class="block text-slate-700 text-sm font-medium mb-1">Password</label>
                        <input
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan password"
                            class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-700 text-sm"
                        >
                    </div>

                    <button
                        type="submit"
                        class="btn-login w-full py-3 rounded-xl text-white font-semibold text-sm mt-2"
                    >
                        🔐 Masuk ke Dashboard
                    </button>

                </form>

            </div>

        </div>

        <p class="text-center text-slate-500 text-xs mt-6">
            Sistem Verifikasi Sertifikat Digital © <?= date('Y') ?>
        </p>

    </div>

</body>
</html>