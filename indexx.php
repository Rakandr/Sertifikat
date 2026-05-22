<?php
include 'sertif.php';

$hasil = null;
$error  = "";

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
    <title>Verifikasi Sertifikat — PT Aneka Sistem Informasi</title>
    <link rel="icon" type="image/png" href="assets/img/logo.png">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        /* ── RESET & BASE ─────────────────────────────────────── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:         #f4f6fb;
            --bg-card:    #ffffff;
            --bg-input:   #f8f9fc;
            --border:     #e2e7f0;
            --gold:       #b8892e;
            --gold-light: #c9a84c;
            --gold-pale:  #7a5c1e;
            --crimson:    #8b1a2a;
            --crimson-mid:#a02030;
            --ink:        #1a2035;
            --ink-mid:    #3a4560;
            --muted:      #8a95b0;
            --line:       rgba(26,32,53,.08);
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--ink);
            min-height: 100vh;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* ── DECORATIVE BACKGROUND ────────────────────────────── */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse 60% 45% at 5% 0%, rgba(139,26,42,.06) 0%, transparent 55%),
                radial-gradient(ellipse 50% 40% at 95% 100%, rgba(184,137,46,.07) 0%, transparent 55%);
            pointer-events: none;
            z-index: 0;
        }

        /* subtle dot grid overlay */
        body::after {
            content: '';
            position: fixed;
            inset: 0;
            background-image: radial-gradient(circle, rgba(26,32,53,.1) 1px, transparent 1px);
            background-size: 28px 28px;
            pointer-events: none;
            z-index: 0;
            opacity: .4;
        }

        /* ── LAYOUT WRAPPER ───────────────────────────────────── */
        .wrap {
            position: relative;
            z-index: 1;
            max-width: 780px;
            margin: 0 auto;
            padding: 0 20px 60px;
        }

        /* ── HEADER ───────────────────────────────────────────── */
        .site-header {
            position: relative;
            padding: 32px 0 28px;
            display: flex;
            align-items: center;
            gap: 18px;
            border-bottom: 1px solid var(--line);
            animation: fadeDown .7s ease both;
        }

        .logo-ring {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            border: 1.5px solid var(--gold);
            padding: 3px;
            flex-shrink: 0;
            box-shadow: 0 0 18px rgba(201,168,76,.2);
        }
        .logo-ring img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
            display: block;
        }

        .header-text h1 {
            font-family: 'DM Serif Display', serif;
            font-size: clamp(1.1rem, 3vw, 1.45rem);
            color: var(--ink);
            letter-spacing: .02em;
            line-height: 1.2;
        }
        .header-text p {
            font-size: .78rem;
            color: var(--gold);
            letter-spacing: .12em;
            text-transform: uppercase;
            margin-top: 3px;
            font-weight: 500;
        }

        /* gold rule top */
        .gold-rule {
            height: 3px;
            background: linear-gradient(90deg, var(--crimson), var(--gold), var(--crimson));
            margin-bottom: 0;
        }

        /* ── HERO SECTION ─────────────────────────────────────── */
        .hero {
            padding: 52px 0 40px;
            text-align: center;
            animation: fadeUp .8s ease .1s both;
        }

        .hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: .72rem;
            letter-spacing: .18em;
            text-transform: uppercase;
            color: var(--gold);
            font-weight: 600;
            margin-bottom: 18px;
        }
        .hero-eyebrow::before,
        .hero-eyebrow::after {
            content: '';
            display: block;
            width: 28px;
            height: 1px;
            background: var(--gold);
            opacity: .6;
        }

        .hero h2 {
            font-family: 'DM Serif Display', serif;
            font-size: clamp(2rem, 6vw, 3.2rem);
            line-height: 1.15;
            color: var(--ink);
            letter-spacing: .01em;
            margin-bottom: 14px;
        }
        .hero h2 em {
            font-style: italic;
            color: var(--crimson);
        }

        .hero p {
            color: var(--muted);
            font-size: .93rem;
            max-width: 440px;
            margin: 0 auto;
            line-height: 1.7;
        }

        /* ── SEARCH CARD ──────────────────────────────────────── */
        .search-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 36px 36px 32px;
            box-shadow:
                0 2px 20px rgba(26,32,53,.07),
                0 8px 40px rgba(26,32,53,.05);
            animation: fadeUp .8s ease .2s both;
            position: relative;
            overflow: hidden;
        }

        /* corner accent */
        .search-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 120px; height: 120px;
            background: radial-gradient(circle at 0 0, rgba(184,137,46,.06), transparent 70%);
            pointer-events: none;
        }

        .search-label {
            display: block;
            font-size: .72rem;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: var(--gold);
            font-weight: 600;
            margin-bottom: 12px;
        }

        .input-row {
            display: flex;
            gap: 12px;
        }

        .search-input {
            flex: 1;
            background: var(--bg-input);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 15px 20px;
            font-family: 'DM Sans', sans-serif;
            font-size: .95rem;
            color: var(--ink);
            outline: none;
            transition: border-color .25s, box-shadow .25s;
            letter-spacing: .02em;
        }
        .search-input::placeholder { color: #b0bcd4; }
        .search-input:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(184,137,46,.12);
        }

        .search-btn {
            background: linear-gradient(135deg, var(--crimson), #6b0d1c);
            border: none;
            border-radius: 12px;
            padding: 15px 28px;
            color: #fff;
            font-family: 'DM Sans', sans-serif;
            font-size: .9rem;
            font-weight: 600;
            letter-spacing: .05em;
            cursor: pointer;
            transition: transform .2s, box-shadow .2s, background .2s;
            white-space: nowrap;
        }
        .search-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(139,26,42,.35);
            background: linear-gradient(135deg, var(--crimson-mid), var(--crimson));
        }
        .search-btn:active { transform: translateY(0); }

        /* ── ALERT BANNER ─────────────────────────────────────── */
        .alert-banner {
            margin-top: 20px;
            background: #fffbf0;
            border: 1px solid #f0dfa0;
            border-radius: 12px;
            padding: 13px 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            flex-wrap: wrap;
            font-size: .8rem;
            color: #7a6520;
            text-align: center;
            animation: fadeUp .8s ease .3s both;
        }
        .alert-banner a {
            color: var(--crimson);
            text-decoration: none;
            font-weight: 600;
            transition: color .2s;
        }
        .alert-banner a:hover { color: var(--crimson-mid); }

        /* ── RESULT CARD ──────────────────────────────────────── */
        .result-card {
            margin-top: 28px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
            box-shadow:
                0 2px 20px rgba(26,32,53,.07),
                0 8px 40px rgba(26,32,53,.05);
            animation: fadeUp .5s ease both;
        }

        .result-band {
            height: 4px;
            background: linear-gradient(90deg, var(--crimson), var(--gold), var(--crimson-mid));
        }

        .result-body {
            padding: 32px 36px 36px;
        }

        .result-tag {
            display: inline-block;
            font-size: .68rem;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: #5a6e2a;
            font-weight: 600;
            background: #f0f7e6;
            border: 1px solid #c8e6a0;
            border-radius: 6px;
            padding: 4px 10px;
            margin-bottom: 16px;
        }

        .result-name {
            font-family: 'DM Serif Display', serif;
            font-size: clamp(1.5rem, 4vw, 2.2rem);
            color: var(--ink);
            margin-bottom: 6px;
            line-height: 1.2;
        }

        .result-owner {
            font-size: .9rem;
            color: var(--muted);
            margin-bottom: 28px;
        }
        .result-owner strong {
            color: var(--ink-mid);
            font-weight: 600;
        }

        .divider {
            height: 1px;
            background: var(--border);
            margin-bottom: 28px;
        }

        .view-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 28px;
            background: linear-gradient(135deg, var(--crimson), #6b0d1c);
            border-radius: 12px;
            color: #fff;
            font-family: 'DM Sans', sans-serif;
            font-size: .9rem;
            font-weight: 600;
            letter-spacing: .04em;
            text-decoration: none;
            transition: transform .2s, box-shadow .25s;
        }
        .view-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(139,26,42,.3);
        }
        .view-btn svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        /* ── ERROR CARD ───────────────────────────────────────── */
        .error-card {
            margin-top: 28px;
            background: #fff5f5;
            border: 1px solid #f5c0c0;
            border-radius: 16px;
            padding: 22px 28px;
            display: flex;
            align-items: center;
            gap: 14px;
            animation: fadeUp .5s ease both;
        }
        .error-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #fde8e8;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .error-icon svg { width: 16px; height: 16px; color: var(--crimson); }
        .error-text p:first-child {
            font-weight: 600;
            color: var(--crimson);
            font-size: .9rem;
            margin-bottom: 2px;
        }
        .error-text p:last-child {
            font-size: .8rem;
            color: var(--muted);
        }

        /* ── FOOTER ───────────────────────────────────────────── */
        .site-footer {
            margin-top: 60px;
            padding-top: 24px;
            border-top: 1px solid var(--border);
            text-align: center;
            font-size: .75rem;
            color: var(--muted);
            letter-spacing: .05em;
        }
        .site-footer span { color: var(--gold); }

        /* ── ANIMATIONS ───────────────────────────────────────── */
        @keyframes fadeDown {
            from { opacity: 0; transform: translateY(-16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── MOBILE ───────────────────────────────────────────── */
        @media (max-width: 520px) {
            .search-card { padding: 24px 20px 22px; }
            .input-row { flex-direction: column; }
            .result-body { padding: 24px 22px 28px; }
        }
    </style>
</head>
<body>

<div class="gold-rule"></div>

<div class="wrap">

    <!-- HEADER -->
    <header class="site-header">
        <div class="logo-ring">
            <img src="assets/img/logo.png" alt="PT Aneka Sistem Informasi">
        </div>
        <div class="header-text">
            <h1>PT Aneka Sistem Informasi</h1>
            <p>Sistem Verifikasi Sertifikat Digital</p>
        </div>
    </header>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-eyebrow">Verifikasi Resmi</div>
        <h2>Cari <em>Sertifikat</em><br>Anda</h2>
        <p>Masukkan kode atau NISN sertifikat untuk menampilkan data kepemilikan sertifikat secara resmi.</p>
    </section>

    <!-- SEARCH -->
    <div class="search-card">
        <label class="search-label" for="kode-input">Kode / NISN Sertifikat</label>
        <form method="GET">
            <div class="input-row">
                <input
                    id="kode-input"
                    class="search-input"
                    type="text"
                    name="kode"
                    placeholder="Contoh: 11447342"
                    value="<?= isset($_GET['kode']) ? htmlspecialchars($_GET['kode']) : '' ?>"
                    autocomplete="off"
                    required
                >
                <button class="search-btn" type="submit">
                    Verifikasi
                </button>
            </div>
        </form>
    </div>

    <!-- ALERT -->
    <div class="alert-banner">
        <span>⚠</span>
        <span>Butuh bantuan? Hubungi admin kami di</span>
        <a href="https://wa.me/6283806792400" target="_blank">0838-0679-2400</a>
        <span>&nbsp;/&nbsp;</span>
        <a href="https://wa.me/62895333269770" target="_blank">0895-3332-69770</a>
    </div>

    <!-- RESULT -->
    <?php if ($hasil): ?>
    <div class="result-card">
        <div class="result-band"></div>
        <div class="result-body">
            <span class="result-tag">✓ Sertifikat Terverifikasi</span>
            <h3 class="result-name"><?= htmlspecialchars($hasil['nama']); ?></h3>
            <p class="result-owner">
                Pemilik &nbsp;—&nbsp;
                <strong><?= htmlspecialchars($hasil['pemilik']); ?></strong>
            </p>
            <div class="divider"></div>
            <a class="view-btn" href="<?= htmlspecialchars($hasil['drive']); ?>" target="_blank">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                </svg>
                Buka Sertifikat
            </a>
        </div>
    </div>
    <?php endif; ?>

    <!-- ERROR -->
    <?php if ($error): ?>
    <div class="error-card">
        <div class="error-icon">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
            </svg>
        </div>
        <div class="error-text">
            <p>Kode Tidak Ditemukan</p>
            <p>Pastikan kode atau NISN yang dimasukkan sudah benar.</p>
        </div>
    </div>
    <?php endif; ?>

    <!-- FOOTER -->
    <footer class="site-footer">
        &copy; <?= date('Y') ?> &nbsp;<span>PT Aneka Sistem Informasi</span>&nbsp; — Sistem Verifikasi Sertifikat Digital
    </footer>

</div><!-- /wrap -->

</body>
</html>