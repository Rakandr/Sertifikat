<?php
// =====================================================================
// LOAD DATA SERTIFIKAT
// Membaca dari sertif.php (data lama) + data_tambahan.json (data baru)
// =====================================================================
include 'sertif.php'; // $sertifikat array dari file lama

// Baca data tambahan dari JSON (yang diinput lewat dashboard admin)
$json_file = __DIR__ . '/data/sertifikat_tambahan.json';
if (file_exists($json_file)) {
    $data_tambahan = json_decode(file_get_contents($json_file), true);
    if (is_array($data_tambahan)) {
        //  BENAR (Mempertahankan nomor NISN/Kode sertifikat)
        $sertifikat = $sertifikat + $data_tambahan;
    }
}

$hasil = null;
$error = "";
$kode_input = "";

if (isset($_GET['kode'])) {
    $kode_input = strtoupper(trim($_GET['kode']));

    if ($kode_input === "") {
        $error = "Kode sertifikat tidak boleh kosong.";
    } elseif (array_key_exists($kode_input, $sertifikat)) {
        $hasil = $sertifikat[$kode_input];
    } else {
        $error = "Kode sertifikat tidak ditemukan. Pastikan kode yang dimasukkan benar.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT Aneka Sistem Informasi — Cek Sertifikat</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="assets/img/logo.png">

    <style>
        body { font-family: 'Poppins', sans-serif; }

        .hero-bg {
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 40%, #7f1d1d 100%);
        }

        .card-glass {
            background: rgba(255,255,255,0.97);
            backdrop-filter: blur(10px);
        }

        .input-focus:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }

        .btn-search {
            background: linear-gradient(135deg, #1e3a8a, #7f1d1d);
            transition: all 0.3s ease;
        }
        .btn-search:hover {
            background: linear-gradient(135deg, #1e40af, #991b1b);
            transform: translateY(-1px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.25);
        }

        .result-card {
            border-left: 5px solid #10b981;
            animation: slideUp 0.4s ease;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .badge {
            display: inline-block;
            padding: 3px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            background: #dbeafe;
            color: #1e40af;
            letter-spacing: 0.5px;
        }

        /* Tombol Admin — kecil, subtle, pojok kanan bawah */
        .admin-btn {
            position: fixed;
            bottom: 28px;
            right: 28px;
            background: rgba(15,23,42,0.75);
            color: #94a3b8;
            font-size: 11px;
            padding: 7px 14px;
            border-radius: 999px;
            text-decoration: none;
            backdrop-filter: blur(6px);
            border: 1px solid rgba(148,163,184,0.2);
            transition: all 0.2s;
            z-index: 50;
        }
        .admin-btn:hover {
            background: rgba(30,41,59,0.9);
            color: #cbd5e1;
            border-color: rgba(148,163,184,0.4);
        }
    </style>
</head>

<body class="bg-slate-100 min-h-screen">

<!-- ===== HEADER ===== -->
<header class="hero-bg shadow-2xl">
    <div class="max-w-5xl mx-auto px-6 py-5 flex items-center gap-4">

        <div class="w-14 h-14 rounded-full overflow-hidden bg-white flex items-center justify-center shadow-lg flex-shrink-0">
            <img src="assets/img/logo.png" alt="Logo" class="w-full h-full object-cover">
        </div>

        <div>
            <h1 class="text-xl md:text-2xl font-bold text-white leading-tight">
                PT Aneka Sistem Informasi
            </h1>
            <p class="text-slate-300 text-xs md:text-sm">
                Sistem Verifikasi Sertifikat Digital
            </p>
        </div>

    </div>
</header>

<!-- ===== ALERT INFO ===== -->
<div class="max-w-5xl mx-auto px-5 mt-5">
    <div class="bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3 rounded-xl text-sm shadow-sm flex items-center justify-center gap-2 flex-wrap text-center">
        <span>⚠️</span>
        <span>Jika mengalami kendala, hubungi admin:</span>
        <a href="https://wa.me/6283806792400" target="_blank" class="font-semibold underline hover:text-amber-900">0838-0679-2400</a>
        <span>/</span>
        <a href="https://wa.me/62895333269770" target="_blank" class="font-semibold underline hover:text-amber-900">0895-3332-69770</a>
    </div>
</div>

<!-- ===== MAIN CONTENT ===== -->
<main class="max-w-5xl mx-auto px-5 py-8 pb-20">

    <!-- SEARCH BOX -->
    <div class="card-glass rounded-3xl shadow-xl p-7 md:p-10 border border-slate-200">

        <div class="text-center mb-8">
            <div class="inline-flex items-center gap-2 mb-3">
                <span class="text-3xl">🎓</span>
            </div>
            <h2 class="text-2xl md:text-3xl font-bold text-slate-800 mb-2">
                Cek Sertifikat Anda
            </h2>
            <p class="text-slate-500 text-sm md:text-base">
                Masukkan kode atau NISN untuk melihat data sertifikat Anda.
            </p>
        </div>

        <!-- FORM SEARCH -->
        <form method="GET" class="flex flex-col md:flex-row gap-3">
            <input
                type="text"
                name="kode"
                value="<?= htmlspecialchars($kode_input) ?>"
                placeholder="Contoh: 11447342 atau 0082819135"
                required
                autocomplete="off"
                class="flex-1 px-5 py-4 rounded-2xl border border-slate-300 input-focus focus:outline-none focus:border-blue-500 text-slate-700 text-sm md:text-base"
            >
            <button
                type="submit"
                class="btn-search px-8 py-4 rounded-2xl text-white font-semibold shadow-lg text-sm md:text-base"
            >
                🔍 Cari Sertifikat
            </button>
        </form>

        <!-- Petunjuk kecil -->
        <p class="text-xs text-slate-400 mt-3 text-center">
            Kode bersifat case-insensitive. Contoh: NISN, nomor kode unik peserta.
        </p>

    </div>

    <!-- ===== HASIL PENCARIAN ===== -->
    <?php if ($hasil): ?>
    <div class="mt-8 card-glass rounded-3xl shadow-xl overflow-hidden border border-slate-200 result-card">

        <!-- Header hasil -->
        <div class="bg-emerald-50 border-b border-emerald-100 px-8 py-5 flex items-center gap-3">
            <div class="w-10 h-10 bg-emerald-500 rounded-full flex items-center justify-center text-white text-xl">
                ✓
            </div>
            <div>
                <p class="text-emerald-700 font-semibold text-sm">Sertifikat Ditemukan</p>
                <p class="text-emerald-600 text-xs">Kode: <strong><?= htmlspecialchars($kode_input) ?></strong></p>
            </div>
        </div>

        <!-- Body hasil -->
        <div class="px-8 py-7">

            <span class="badge mb-3"><?= htmlspecialchars($hasil['nama']) ?></span>

            <h3 class="text-2xl font-bold text-slate-800 mt-2 mb-1">
                <?= htmlspecialchars($hasil['pemilik']) ?>
            </h3>

            <p class="text-slate-500 text-sm mb-6">
                Pemegang sertifikat atas nama di atas telah terdaftar dalam sistem kami.
            </p>

            <div class="flex flex-col sm:flex-row gap-3">
                <a
                    href="<?= htmlspecialchars($hasil['drive']) ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-2xl bg-emerald-500 hover:bg-emerald-600 transition duration-200 text-white font-semibold shadow-md text-sm"
                >
                    📄 Lihat Sertifikat (PDF)
                </a>
            </div>

        </div>

    </div>
    <?php endif; ?>

    <!-- ===== ERROR ===== -->
    <?php if ($error): ?>
    <div class="mt-8 bg-red-50 border border-red-200 text-red-700 p-6 rounded-2xl text-center shadow-sm" style="animation: slideUp 0.3s ease;">
        <div class="text-3xl mb-2">❌</div>
        <p class="font-semibold"><?= htmlspecialchars($error) ?></p>
        <p class="text-sm text-red-500 mt-1">Periksa kembali kode yang Anda masukkan.</p>
    </div>
    <?php endif; ?>

</main>

<!-- ===== TOMBOL ADMIN (fixed, subtle) ===== -->
<a href="admin/login.php" class="admin-btn">
    🔐 Admin
</a>

<!-- ===== FOOTER ===== -->
<footer class="text-center py-6 text-slate-400 text-xs border-t border-slate-200 bg-white">
    © <?= date('Y') ?> PT Aneka Sistem Informasi. All rights reserved.
</footer>

</body>
</html>