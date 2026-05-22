<?php
include 'sertif.php';

$hasil = null;
$error = "";

if (isset($_GET['kode'])) {
    $kode = strtoupper(trim($_GET['kode']));
    if (array_key_exists($kode, $sertifikat)) {
        $hasil = $sertifikat[$kode];
    } else {
        $error = "Kode sertifikat tidak ditemukan.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT Aneka Sistem Informasi</title>

    <!-- TailwindCSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">

    <link rel="icon" type="image/png" href="assets/img/logo.png">

    <style>
        /* ─────────────────────────────────────────
           BASE
        ───────────────────────────────────────── */
        *, *::before, *::after { box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        /* ─────────────────────────────────────────
           INTRO OVERLAY
           Dua balok (kiri & kanan) menutup dari sisi,
           logo muncul di tengah & berputar 1x,
           lalu keduanya terbuka ke samping.
        ───────────────────────────────────────── */
        #intro {
            position: fixed;
            inset: 0;
            z-index: 9999;
            pointer-events: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* balok kiri & kanan — warna nyatu di tengah
           kiri  : navy gelap → slate tengah
           kanan : slate tengah → merah gelap
           saat bertemu di tengah, slate-nya menyambung mulus */
        .intro-panel-left {
            position: absolute;
            top: 0; left: 0;
            width: 50%; height: 100%;
            background: linear-gradient(to right, #0c1322, #1e293b);
            will-change: transform;
            transform: translateX(-100%);
        }
        .intro-panel-right {
            position: absolute;
            top: 0; right: 0;
            width: 50%; height: 100%;
            background: linear-gradient(to right, #1e293b, #6b0f1a);
            will-change: transform;
            transform: translateX(100%);
        }

        /* logo tengah — hanya ring + gambar, tanpa teks */
        .intro-logo {
            position: relative;
            z-index: 1;
            opacity: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .intro-logo-ring {
            width: 96px;
            height: 96px;
            border-radius: 50%;
            border: 2px solid rgba(255,255,255,.25);
            padding: 6px;
            background: rgba(255,255,255,.06);
            backdrop-filter: blur(8px);
            box-shadow:
                0 0 0 8px rgba(255,255,255,.04),
                0 0 50px rgba(255,255,255,.07);
        }
        .intro-logo-ring img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
            display: block;
        }

        /* ── TIMELINE ──────────────────────────────
           0.00 – 0.55s : panel masuk ke tengah (nyatu)
           0.55 – 1.05s : logo muncul perlahan (fade-in slow)
           1.05 – 1.65s : logo diam sebentar
           1.65 – 1.85s : logo fade-out
           1.85 – 2.45s : panel buka ke samping
           2.45s+        : intro hilang, konten tampil
        ─────────────────────────────────────────── */

        @keyframes panelInLeft   { from { transform: translateX(-100%); } to { transform: translateX(0); } }
        @keyframes panelInRight  { from { transform: translateX(100%);  } to { transform: translateX(0); } }
        @keyframes panelOutLeft  { from { transform: translateX(0); } to { transform: translateX(-100%); } }
        @keyframes panelOutRight { from { transform: translateX(0); } to { transform: translateX(100%);  } }

        @keyframes logoFadeIn  {
            from { opacity: 0; transform: scale(.9); }
            to   { opacity: 1; transform: scale(1);  }
        }
        @keyframes logoFadeOut {
            from { opacity: 1; transform: scale(1);   }
            to   { opacity: 0; transform: scale(1.05); }
        }

        .intro-panel-left {
            animation:
                panelInLeft   .55s cubic-bezier(.77,0,.18,1) 0s    forwards,
                panelOutLeft  .55s cubic-bezier(.77,0,.18,1) 1.90s forwards;
        }
        .intro-panel-right {
            animation:
                panelInRight  .55s cubic-bezier(.77,0,.18,1) 0s    forwards,
                panelOutRight .55s cubic-bezier(.77,0,.18,1) 1.90s forwards;
        }
        .intro-logo {
            animation:
                logoFadeIn  .50s ease        .58s  forwards,
                logoFadeOut .22s ease        1.65s forwards;
        }

        #intro.done { display: none; }

        /* ─────────────────────────────────────────
           PAGE-IN (konten muncul setelah intro)
        ───────────────────────────────────────── */
        .page-reveal {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity .55s ease, transform .55s ease;
        }
        .page-reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* ─────────────────────────────────────────
           BACKGROUND — putih + silver diagonal
        ───────────────────────────────────────── */
        .bg-custom {
            background-color: #f0f2f7;
            background-image:
                repeating-linear-gradient(
                    118deg,
                    rgba(255,255,255,0)    0px,
                    rgba(255,255,255,0)    90px,
                    rgba(255,255,255,.5)   91px,
                    rgba(255,255,255,0)    92px
                ),
                linear-gradient(160deg, #f8fafc 0%, #e2e8f0 45%, #f4f6fa 100%);
        }

        /* ─────────────────────────────────────────
           SEARCH CARD
        ───────────────────────────────────────── */
        .search-card-inner {
            background: rgba(255,255,255,.88);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(203,213,225,.75);
            box-shadow:
                0 1px 0 rgba(255,255,255,.95) inset,
                0 2px 4px rgba(15,23,42,.03),
                0 16px 50px rgba(15,23,42,.09);
        }

        .search-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: .65rem;
            font-weight: 600;
            letter-spacing: .2em;
            text-transform: uppercase;
            color: #94a3b8;
            margin-bottom: 14px;
        }
        .search-eyebrow::before,
        .search-eyebrow::after {
            content: '';
            display: block;
            width: 24px;
            height: 1px;
            background: #cbd5e1;
        }

        .search-title {
            font-family: 'Playfair Display', serif;
            color: #0f172a;
            letter-spacing: -.015em;
            line-height: 1.15;
        }

        .search-subtitle {
            color: #64748b;
            font-size: .85rem;
            font-weight: 300;
            letter-spacing: .01em;
            line-height: 1.65;
        }

        .input-label {
            display: block;
            font-size: .63rem;
            font-weight: 600;
            letter-spacing: .16em;
            text-transform: uppercase;
            color: #94a3b8;
            margin-bottom: 8px;
        }

        .search-input-el {
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            color: #0f172a;
            font-family: 'Poppins', sans-serif;
            font-size: .9rem;
            font-weight: 400;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }
        .search-input-el:focus {
            outline: none;
            border-color: #3b82f6;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(59,130,246,.1);
        }
        .search-input-el::placeholder { color: #bec8d9; }

        /* ─────────────────────────────────────────
           HASIL CARD
        ───────────────────────────────────────── */
        .hasil-card {
            background: rgba(255,255,255,.92);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(203,213,225,.7);
            box-shadow:
                0 1px 0 rgba(255,255,255,.95) inset,
                0 8px 40px rgba(15,23,42,.1);
            animation: slideUp .5s cubic-bezier(.22,1,.36,1) both;
        }

        .hasil-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: .63rem;
            font-weight: 700;
            letter-spacing: .15em;
            text-transform: uppercase;
            color: #166534;
            background: #dcfce7;
            border: 1px solid #bbf7d0;
            border-radius: 999px;
            padding: 5px 14px;
            margin-bottom: 16px;
        }
        .hasil-badge svg { width: 12px; height: 12px; }

        .hasil-nama {
            font-family: 'Playfair Display', serif;
            color: #0f172a;
            letter-spacing: -.015em;
            line-height: 1.2;
        }

        .hasil-pemilik-label {
            font-size: .62rem;
            font-weight: 700;
            letter-spacing: .16em;
            text-transform: uppercase;
            color: #94a3b8;
            margin-bottom: 4px;
        }
        .hasil-pemilik-val {
            font-size: 1.05rem;
            font-weight: 600;
            color: #1e293b;
        }

        .hasil-divider {
            border: none;
            border-top: 1px solid #e8edf4;
            margin: 24px 0;
        }

        .btn-lihat {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: .85rem;
            letter-spacing: .05em;
            color: #fff;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border-radius: 14px;
            padding: 13px 28px;
            text-decoration: none;
            box-shadow: 0 4px 18px rgba(16,185,129,.28);
            transition: transform .2s, box-shadow .2s;
        }
        .btn-lihat:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(16,185,129,.38);
        }
        .btn-lihat svg { width: 17px; height: 17px; flex-shrink: 0; }

        /* ─────────────────────────────────────────
           ERROR CARD
        ───────────────────────────────────────── */
        .error-card {
            background: #fff5f5;
            border: 1px solid #fed7d7;
            box-shadow: 0 4px 20px rgba(239,68,68,.07);
            animation: slideUp .4s cubic-bezier(.22,1,.36,1) both;
        }

        /* ─────────────────────────────────────────
           ALERT INFO
        ───────────────────────────────────────── */
        .alert-info {
            background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
            border: 1px solid #fde68a;
            box-shadow: 0 2px 12px rgba(245,158,11,.09);
        }

        /* ─────────────────────────────────────────
           SHIMMER CARD EFFECT
        ───────────────────────────────────────── */
        .card-shimmer { position: relative; overflow: hidden; }
        .card-shimmer::after {
            content: '';
            position: absolute;
            top: 0; left: -70%;
            width: 45%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,.38), transparent);
            transform: skewX(-18deg);
            animation: shimSlide 5s ease-in-out 3.5s infinite;
            pointer-events: none;
        }
        @keyframes shimSlide {
            0%   { left: -70%; opacity:0; }
            8%   { opacity:1; }
            55%  { left: 130%; opacity:1; }
            56%  { opacity:0; }
            100% { left: 130%; opacity:0; }
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(26px); }
            to   { opacity: 1; transform: translateY(0);    }
        }

        /* ─────────────────────────────────────────
           FOOTER
        ───────────────────────────────────────── */
        .footer-text {
            font-size: .68rem;
            letter-spacing: .1em;
            color: #94a3b8;
        }
    </style>
</head>

<body class="bg-custom min-h-screen">

<!-- ════════════════════════════════════════════════
     INTRO OVERLAY
════════════════════════════════════════════════ -->
<div id="intro" aria-hidden="true">
    <div class="intro-panel-left"></div>
    <div class="intro-panel-right"></div>
    <div class="intro-logo">
        <div class="intro-logo-ring">
            <img src="assets/img/logo.png" alt="Logo PT Aneka Sistem Informasi">
        </div>
    </div>
</div>

<!-- ════════════════════════════════════════════════
     HEADER — struktur & warna asli DIJAGA
════════════════════════════════════════════════ -->
<header class="w-full bg-gradient-to-r from-blue-950 via-slate-900 to-red-950 shadow-2xl page-reveal">

    <div class="max-w-7xl mx-auto px-6 py-5 flex items-center gap-4">

        <!-- LOGO -->
        <div class="w-14 h-14 rounded-full overflow-hidden bg-white flex items-center justify-center shadow-lg ring-2 ring-white/10">
            <img src="assets/img/logo.png" alt="Logo" class="w-full h-full object-cover">
        </div>

        <!-- TITLE -->
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-white tracking-tight">
                PT Aneka Sistem Informasi
            </h1>
            <p class="text-slate-300 text-xs md:text-sm tracking-[.12em] uppercase font-light mt-0.5">
                Sistem Verifikasi Sertifikat Digital
            </p>
        </div>

    </div>

</header>

<!-- ════════════════════════════════════════════════
     ALERT INFO
════════════════════════════════════════════════ -->
<div class="w-full px-5 page-reveal" style="transition-delay:.07s">

    <div class="max-w-4xl mx-auto">

        <div class="alert-info mt-6 px-5 py-3.5 rounded-2xl text-sm">
            <div class="flex items-center justify-center gap-2 flex-wrap text-center text-yellow-800">
                <span>⚠️</span>
                <span class="font-light">Jika mengalami kendala, hubungi admin :</span>
                <a href="https://wa.me/6283806792400" target="_blank"
                   class="font-semibold underline underline-offset-2 hover:text-yellow-900 transition-colors">
                    0838-0679-2400
                </a>
                <span class="text-yellow-500">/</span>
                <a href="https://wa.me/62895333269770" target="_blank"
                   class="font-semibold underline underline-offset-2 hover:text-yellow-900 transition-colors">
                    0895-3332-69770
                </a>
            </div>
        </div>

    </div>

</div>

<!-- ════════════════════════════════════════════════
     CONTENT
════════════════════════════════════════════════ -->
<div class="w-full px-5 pb-16">

    <div class="w-full px-5 pb-10">

        <div class="max-w-4xl mx-auto">

            <!-- ── SEARCH BOX ──────────────────────────────── -->
            <div class="search-card-inner card-shimmer mt-8 rounded-3xl p-7 md:p-10 page-reveal" style="transition-delay:.15s">

                <div class="text-center mb-8">
                    <div class="search-eyebrow">Verifikasi Resmi</div>
                    <h2 class="search-title text-3xl md:text-4xl font-bold mb-3">
                        Cari Sertifikat
                    </h2>
                    <p class="search-subtitle">
                        Masukkan kode atau NISN untuk menampilkan data sertifikat secara resmi.
                    </p>
                </div>

                <!-- FORM -->
                <form method="GET" class="flex flex-col md:flex-row gap-3">

                    <div class="flex-1">
                        <label class="input-label" for="kode-input">Kode / NISN Sertifikat</label>
                        <input
                            id="kode-input"
                            type="text"
                            name="kode"
                            placeholder="Contoh: 11447342"
                            required
                            autocomplete="off"
                            value="<?= isset($_GET['kode']) ? htmlspecialchars($_GET['kode']) : '' ?>"
                            class="search-input-el w-full px-5 py-4 rounded-2xl"
                        >
                    </div>

                    <div class="flex items-end">
                        <button
                            type="submit"
                            class="w-full md:w-auto px-9 py-4 rounded-2xl bg-gradient-to-r from-blue-900 to-red-900 hover:from-blue-800 hover:to-red-800 hover:scale-[1.02] active:scale-100 transition-all duration-300 text-white font-semibold shadow-lg text-sm tracking-wide"
                        >
                            Verifikasi
                        </button>
                    </div>

                </form>

            </div>

            <!-- ── HASIL ───────────────────────────────────── -->
            <?php if ($hasil): ?>

                <div class="hasil-card card-shimmer mt-8 rounded-3xl overflow-hidden">

                    <!-- accent bar atas -->
                    <div class="h-1 w-full bg-gradient-to-r from-blue-900 via-emerald-400 to-red-900"></div>

                    <div class="p-8 md:p-10">

                        <div class="hasil-badge">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd"/>
                            </svg>
                            Sertifikat Terverifikasi
                        </div>

                        <h2 class="hasil-nama text-3xl md:text-4xl font-bold mb-6">
                            <?= htmlspecialchars($hasil['nama']); ?>
                        </h2>

                        <div class="mb-1">
                            <p class="hasil-pemilik-label">Nama Pemilik</p>
                            <p class="hasil-pemilik-val"><?= htmlspecialchars($hasil['pemilik']); ?></p>
                        </div>

                        <hr class="hasil-divider">

                        <div class="flex flex-col sm:flex-row gap-4">
                            <a href="<?= htmlspecialchars($hasil['drive']); ?>" target="_blank" class="btn-lihat">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/>
                                </svg>
                                Lihat Sertifikat
                            </a>
                        </div>

                    </div>

                </div>

            <?php endif; ?>

            <!-- ── ERROR ───────────────────────────────────── -->
            <?php if ($error): ?>

                <div class="error-card mt-8 p-6 rounded-2xl text-center">
                    <p class="text-sm font-semibold text-red-600 tracking-wide uppercase mb-1">Kode Tidak Ditemukan</p>
                    <p class="text-sm text-red-400 font-light"><?= htmlspecialchars($error); ?></p>
                </div>

            <?php endif; ?>

        </div>

    </div>

</div>

<!-- FOOTER -->
<div class="text-center pb-10 page-reveal" style="transition-delay:.22s">
    <p class="footer-text">&copy; <?= date('Y') ?> PT Aneka Sistem Informasi &nbsp;&mdash;&nbsp; Sistem Verifikasi Sertifikat Digital</p>
</div>

<!-- ════════════════════════════════════════════════
     SCRIPT
════════════════════════════════════════════════ -->
<script>
(function () {
    var intro   = document.getElementById('intro');
    var reveals = document.querySelectorAll('.page-reveal');

    /* total durasi animasi intro = 2.45 detik */
    setTimeout(function () {
        intro.classList.add('done');
        reveals.forEach(function (el) {
            el.classList.add('visible');
        });
    }, 2500);
})();
</script>

</body>
</html>