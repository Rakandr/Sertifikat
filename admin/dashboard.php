<?php
// =====================================================================
// admin/dashboard.php — Dashboard Admin Kelola Sertifikat
// =====================================================================
session_start();

// Cek apakah sudah login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// =====================================================================
// PATH FILE DATA
// Semua sertifikat tambahan disimpan di folder /data/
// =====================================================================
$data_dir  = __DIR__ . '/../data/';
$json_file = $data_dir . 'sertifikat_tambahan.json';

// Buat folder /data/ kalau belum ada
if (!is_dir($data_dir)) {
    mkdir($data_dir, 0755, true);
}

// Baca data tambahan yang sudah ada
function baca_data($json_file) {
    if (!file_exists($json_file)) return [];
    $data = json_decode(file_get_contents($json_file), true);
    return is_array($data) ? $data : [];
}

// Simpan data ke JSON
function simpan_data($json_file, $data) {
    return file_put_contents($json_file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

// =====================================================================
// PROSES AKSI (TAMBAH / HAPUS / EDIT)
// =====================================================================
$pesan_sukses = "";
$pesan_error  = "";

// ------ TAMBAH SERTIFIKAT ------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi']) && $_POST['aksi'] === 'tambah') {
    $kode   = strtoupper(trim($_POST['kode'] ?? ''));
    $nama   = trim($_POST['nama'] ?? '');
    $pemilik = trim($_POST['pemilik'] ?? '');
    $drive  = trim($_POST['drive'] ?? '');

    if ($kode === '' || $nama === '' || $pemilik === '' || $drive === '') {
        $pesan_error = "Semua field wajib diisi.";
    } else {
        $data = baca_data($json_file);

        if (array_key_exists($kode, $data)) {
            $pesan_error = "Kode <strong>" . htmlspecialchars($kode) . "</strong> sudah ada di data tambahan. Gunakan fitur Edit jika ingin mengubah.";
        } else {
            $data[$kode] = [
                'nama'    => $nama,
                'pemilik' => $pemilik,
                'drive'   => $drive,
            ];
            simpan_data($json_file, $data);
            $pesan_sukses = "✅ Sertifikat untuk <strong>" . htmlspecialchars($pemilik) . "</strong> (kode: " . htmlspecialchars($kode) . ") berhasil ditambahkan.";
        }
    }
}

// ------ HAPUS SERTIFIKAT ------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi']) && $_POST['aksi'] === 'hapus') {
    $kode = strtoupper(trim($_POST['kode_hapus'] ?? ''));
    $data = baca_data($json_file);

    if (array_key_exists($kode, $data)) {
        $nama_hapus = $data[$kode]['pemilik'];
        unset($data[$kode]);
        simpan_data($json_file, $data);
        $pesan_sukses = "🗑️ Sertifikat kode <strong>" . htmlspecialchars($kode) . "</strong> (" . htmlspecialchars($nama_hapus) . ") berhasil dihapus dari data tambahan.";
    } else {
        $pesan_error = "Kode tidak ditemukan di data tambahan. Data dari sertif.php tidak bisa dihapus via dashboard.";
    }
}

// ------ EDIT SERTIFIKAT ------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi']) && $_POST['aksi'] === 'edit') {
    $kode    = strtoupper(trim($_POST['kode_edit'] ?? ''));
    $nama    = trim($_POST['nama_edit'] ?? '');
    $pemilik = trim($_POST['pemilik_edit'] ?? '');
    $drive   = trim($_POST['drive_edit'] ?? '');

    if ($kode === '' || $nama === '' || $pemilik === '' || $drive === '') {
        $pesan_error = "Semua field edit wajib diisi.";
    } else {
        $data = baca_data($json_file);
        $data[$kode] = [
            'nama'    => $nama,
            'pemilik' => $pemilik,
            'drive'   => $drive,
        ];
        simpan_data($json_file, $data);
        $pesan_sukses = "✏️ Sertifikat kode <strong>" . htmlspecialchars($kode) . "</strong> berhasil diperbarui.";
    }
}

// Ambil data untuk ditampilkan
$data_tambahan = baca_data($json_file);
$jumlah_tambahan = count($data_tambahan);

// Menggunakan __DIR__ agar path file lebih aman dan pasti
if (file_exists(__DIR__ . '/../sertif.php')) {
    include __DIR__ . '/../sertif.php';
} else {
    $sertifikat = []; // Antisipasi jika file tidak ada
}

$jumlah_lama = is_array($sertifikat) ? count($sertifikat) : 0;
$jumlah_total = $jumlah_lama + $jumlah_tambahan;

// Mode edit (untuk pre-fill form)
$edit_mode = false;
$edit_data = null;
$edit_kode = "";
if (isset($_GET['edit'])) {
    $edit_kode = strtoupper(trim($_GET['edit']));
    if (array_key_exists($edit_kode, $data_tambahan)) {
        $edit_mode = true;
        $edit_data = $data_tambahan[$edit_kode];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin — PT Aneka Sistem Informasi</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="../assets/img/logo.png">

    <style>
        body { font-family: 'Poppins', sans-serif; }
        .sidebar { background: linear-gradient(180deg, #0f172a 0%, #1e1b4b 100%); }
        .btn-primary { background: linear-gradient(135deg, #1e3a8a, #1d4ed8); }
        .btn-primary:hover { background: linear-gradient(135deg, #1e40af, #2563eb); transform: translateY(-1px); }
        .btn-danger { background: #dc2626; transition: all 0.2s; }
        .btn-danger:hover { background: #b91c1c; transform: translateY(-1px); }
        .btn-warning { background: #d97706; transition: all 0.2s; }
        .btn-warning:hover { background: #b45309; }

        @keyframes fadeIn {
            from { opacity:0; transform:translateY(10px); }
            to   { opacity:1; transform:translateY(0); }
        }
        .animate-in { animation: fadeIn 0.4s ease; }

        .stat-card {
            background: linear-gradient(135deg, #1e3a8a 0%, #1e1b4b 100%);
        }
        .stat-card-2 {
            background: linear-gradient(135deg, #065f46 0%, #064e3b 100%);
        }
        .stat-card-3 {
            background: linear-gradient(135deg, #7f1d1d 0%, #450a0a 100%);
        }

        .table-row:hover { background: #f8fafc; }

        .modal-bg {
            background: rgba(0,0,0,0.5);
            backdrop-filter: blur(4px);
        }
    </style>
</head>

<body class="bg-slate-100 min-h-screen">

<!-- ===== TOP NAVBAR ===== -->
<nav class="bg-gradient-to-r from-blue-950 via-slate-900 to-red-950 shadow-xl sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-full overflow-hidden bg-white flex-shrink-0">
                <img src="../assets/img/logo.png" alt="Logo" class="w-full h-full object-cover">
            </div>
            <div>
                <span class="text-white font-bold text-sm">Panel Admin</span>
                <span class="text-slate-400 text-xs block leading-none">PT Aneka Sistem Informasi</span>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <span class="text-slate-300 text-xs hidden md:block">
                👤 <?= htmlspecialchars($_SESSION['admin_user']) ?>
            </span>
            <a href="../index.php" class="text-slate-300 text-xs hover:text-white transition">
                🌐 Lihat Web
            </a>
            <a href="logout.php" class="bg-red-800 hover:bg-red-700 text-white text-xs px-4 py-2 rounded-lg transition">
                Logout
            </a>
        </div>

    </div>
</nav>

<!-- ===== MAIN ===== -->
<div class="max-w-7xl mx-auto px-5 py-8">

    <!-- STAT CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8 animate-in">

        <div class="stat-card rounded-2xl p-6 text-white shadow-xl">
            <p class="text-blue-300 text-xs font-medium uppercase tracking-widest mb-1">Total Sertifikat</p>
            <p class="text-4xl font-bold"><?= $jumlah_total ?></p>
            <p class="text-blue-200 text-xs mt-1">Semua data tergabung</p>
        </div>

        <div class="stat-card-2 rounded-2xl p-6 text-white shadow-xl">
            <p class="text-emerald-300 text-xs font-medium uppercase tracking-widest mb-1">Data Awal (sertif.php)</p>
            <p class="text-4xl font-bold"><?= $jumlah_lama ?></p>
            <p class="text-emerald-200 text-xs mt-1">Hanya bisa diedit via file</p>
        </div>

        <div class="stat-card-3 rounded-2xl p-6 text-white shadow-xl">
            <p class="text-red-300 text-xs font-medium uppercase tracking-widest mb-1">Data Tambahan</p>
            <p class="text-4xl font-bold"><?= $jumlah_tambahan ?></p>
            <p class="text-red-200 text-xs mt-1">Dikelola via dashboard ini</p>
        </div>

    </div>

    <!-- NOTIFIKASI -->
    <?php if ($pesan_sukses): ?>
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-xl mb-6 shadow-sm animate-in">
        <?= $pesan_sukses ?>
    </div>
    <?php endif; ?>

    <?php if ($pesan_error): ?>
    <div class="bg-red-50 border border-red-200 text-red-800 px-5 py-4 rounded-xl mb-6 shadow-sm animate-in">
        ❌ <?= $pesan_error ?>
    </div>
    <?php endif; ?>

    <!-- LAYOUT: FORM | TABEL -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- ===== FORM TAMBAH / EDIT ===== -->
        <div class="lg:col-span-1">

            <div class="bg-white rounded-2xl shadow-lg p-6 border border-slate-200">

                <h2 class="text-slate-800 font-bold text-lg mb-1">
                    <?= $edit_mode ? '✏️ Edit Sertifikat' : '➕ Tambah Sertifikat' ?>
                </h2>
                <p class="text-slate-500 text-xs mb-5">
                    <?= $edit_mode ? 'Ubah data sertifikat yang sudah ada.' : 'Tambahkan data sertifikat baru ke sistem.' ?>
                </p>

                <?php if ($edit_mode): ?>
                <!-- FORM EDIT -->
                <form method="POST">
                    <input type="hidden" name="aksi" value="edit">
                    <input type="hidden" name="kode_edit" value="<?= htmlspecialchars($edit_kode) ?>">

                    <div class="mb-3">
                        <label class="text-xs font-semibold text-slate-600 block mb-1">Kode / NISN</label>
                        <input
                            type="text"
                            value="<?= htmlspecialchars($edit_kode) ?>"
                            disabled
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 text-slate-400 text-sm bg-slate-50"
                        >
                        <p class="text-xs text-slate-400 mt-1">Kode tidak bisa diubah.</p>
                    </div>

                    <div class="mb-3">
                        <label class="text-xs font-semibold text-slate-600 block mb-1">Judul/Nama Sertifikat <span class="text-red-500">*</span></label>
                        <input
                            type="text"
                            name="nama_edit"
                            required
                            value="<?= htmlspecialchars($edit_data['nama']) ?>"
                            placeholder="Contoh: Tour Guide"
                            class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-400 text-slate-700 text-sm"
                        >
                    </div>

                    <div class="mb-3">
                        <label class="text-xs font-semibold text-slate-600 block mb-1">Nama Pemilik <span class="text-red-500">*</span></label>
                        <input
                            type="text"
                            name="pemilik_edit"
                            required
                            value="<?= htmlspecialchars($edit_data['pemilik']) ?>"
                            placeholder="Nama lengkap pemilik"
                            class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-400 text-slate-700 text-sm"
                        >
                    </div>

                    <div class="mb-5">
                        <label class="text-xs font-semibold text-slate-600 block mb-1">Link Drive PDF <span class="text-red-500">*</span></label>
                        <input
                            type="url"
                            name="drive_edit"
                            required
                            value="<?= htmlspecialchars($edit_data['drive']) ?>"
                            placeholder="https://drive.google.com/..."
                            class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-400 text-slate-700 text-sm"
                        >
                    </div>

                    <div class="flex gap-2">
                        <button type="submit" class="btn-primary flex-1 py-3 rounded-xl text-white font-semibold text-sm transition">
                            Simpan Perubahan
                        </button>
                        <a href="dashboard.php" class="flex-1 py-3 rounded-xl border border-slate-300 text-slate-600 font-semibold text-sm text-center transition hover:bg-slate-50">
                            Batal
                        </a>
                    </div>
                </form>

                <?php else: ?>
                <!-- FORM TAMBAH -->
                <form method="POST">
                    <input type="hidden" name="aksi" value="tambah">

                    <div class="mb-3">
                        <label class="text-xs font-semibold text-slate-600 block mb-1">Kode / NISN <span class="text-red-500">*</span></label>
                        <input
                            type="text"
                            name="kode"
                            required
                            placeholder="Contoh: 11447999"
                            class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-400 text-slate-700 text-sm uppercase"
                        >
                        <p class="text-xs text-slate-400 mt-1">Otomatis jadi UPPERCASE. Harus unik.</p>
                    </div>

                    <div class="mb-3">
                        <label class="text-xs font-semibold text-slate-600 block mb-1">Judul/Nama Sertifikat <span class="text-red-500">*</span></label>
                        <input
                            type="text"
                            name="nama"
                            required
                            placeholder="Contoh: Tour Guide, Reservasi & Tiket"
                            class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-400 text-slate-700 text-sm"
                        >
                    </div>

                    <div class="mb-3">
                        <label class="text-xs font-semibold text-slate-600 block mb-1">Nama Pemilik <span class="text-red-500">*</span></label>
                        <input
                            type="text"
                            name="pemilik"
                            required
                            placeholder="Nama lengkap pemilik sertifikat"
                            class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-400 text-slate-700 text-sm"
                        >
                    </div>

                    <div class="mb-5">
                        <label class="text-xs font-semibold text-slate-600 block mb-1">Link Drive PDF <span class="text-red-500">*</span></label>
                        <input
                            type="url"
                            name="drive"
                            required
                            placeholder="https://drive.google.com/file/d/.../view"
                            class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-400 text-slate-700 text-sm"
                        >
                        <p class="text-xs text-slate-400 mt-1">Copy link "Anyone with the link" dari Google Drive.</p>
                    </div>

                    <button type="submit" class="btn-primary w-full py-3 rounded-xl text-white font-semibold text-sm transition">
                        ➕ Tambah Sertifikat
                    </button>
                </form>

                <?php endif; ?>

                <!-- Panduan singkat -->
                <div class="mt-5 bg-blue-50 rounded-xl p-4 border border-blue-100">
                    <p class="text-blue-800 text-xs font-semibold mb-2">📋 Cara ambil link Drive:</p>
                    <ol class="text-blue-700 text-xs space-y-1 list-decimal list-inside">
                        <li>Upload PDF ke Google Drive</li>
                        <li>Klik kanan file → <em>Share</em></li>
                        <li>Set ke <em>"Anyone with the link"</em></li>
                        <li>Klik <em>Copy link</em>, paste di sini</li>
                    </ol>
                </div>

            </div>

        </div>

        <!-- ===== TABEL DATA TAMBAHAN ===== -->
        <div class="lg:col-span-2">

            <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">

                <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-slate-800 font-bold text-lg">Data Sertifikat Tambahan</h2>
                        <p class="text-slate-500 text-xs"><?= $jumlah_tambahan ?> data dikelola via dashboard</p>
                    </div>

                    <?php if ($jumlah_tambahan > 0): ?>
                    <span class="bg-emerald-100 text-emerald-700 text-xs font-semibold px-3 py-1 rounded-full">
                        <?= $jumlah_tambahan ?> entri
                    </span>
                    <?php endif; ?>
                </div>

                <?php if ($jumlah_tambahan === 0): ?>
                <div class="px-6 py-16 text-center">
                    <div class="text-5xl mb-3">📂</div>
                    <p class="text-slate-500 font-medium">Belum ada data tambahan.</p>
                    <p class="text-slate-400 text-sm mt-1">Tambahkan sertifikat menggunakan form di samping.</p>
                </div>

                <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wide">
                                <th class="px-5 py-3 text-left font-semibold">Kode</th>
                                <th class="px-5 py-3 text-left font-semibold">Judul Sertifikat</th>
                                <th class="px-5 py-3 text-left font-semibold">Pemilik</th>
                                <th class="px-5 py-3 text-left font-semibold">Drive</th>
                                <th class="px-5 py-3 text-center font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php foreach ($data_tambahan as $kode => $item): ?>
                            <tr class="table-row transition">
                                <td class="px-5 py-4">
                                    <code class="bg-slate-100 text-slate-700 px-2 py-1 rounded text-xs font-mono">
                                        <?= htmlspecialchars($kode) ?>
                                    </code>
                                </td>
                                <td class="px-5 py-4 text-slate-700 font-medium">
                                    <?= htmlspecialchars($item['nama']) ?>
                                </td>
                                <td class="px-5 py-4 text-slate-600">
                                    <?= htmlspecialchars($item['pemilik']) ?>
                                </td>
                                <td class="px-5 py-4">
                                    <a
                                        href="<?= htmlspecialchars($item['drive']) ?>"
                                        target="_blank"
                                        class="text-blue-600 hover:text-blue-800 text-xs underline"
                                    >
                                        Lihat PDF ↗
                                    </a>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <!-- Edit -->
                                        <a
                                            href="dashboard.php?edit=<?= urlencode($kode) ?>"
                                            class="btn-warning text-white text-xs px-3 py-1.5 rounded-lg font-medium"
                                        >
                                            Edit
                                        </a>
                                        <!-- Hapus -->
                                        <form method="POST" onsubmit="return confirm('Hapus sertifikat kode <?= htmlspecialchars($kode) ?> (<?= htmlspecialchars($item['pemilik']) ?>)?')">
                                            <input type="hidden" name="aksi" value="hapus">
                                            <input type="hidden" name="kode_hapus" value="<?= htmlspecialchars($kode) ?>">
                                            <button type="submit" class="btn-danger text-white text-xs px-3 py-1.5 rounded-lg font-medium">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>

            </div>

            <!-- INFO: data lama tidak bisa diedit di sini -->
            <div class="mt-4 bg-amber-50 border border-amber-200 rounded-xl px-5 py-4 text-amber-800 text-xs">
                <strong>ℹ️ Info:</strong> Data dari <code>sertif.php</code> (<?= $jumlah_lama ?> entri) tetap aktif tapi tidak tampil di tabel ini.
                Untuk edit data lama, ubah langsung file <code>sertif.php</code> via FTP/cPanel.
                Data di tabel ini (tambahan) bisa diedit & dihapus kapan saja.
            </div>

        </div>

    </div>

</div>

<!-- FOOTER -->
<footer class="text-center py-5 text-slate-400 text-xs border-t border-slate-200 bg-white mt-8">
    Panel Admin © <?= date('Y') ?> PT Aneka Sistem Informasi — Logged in as <strong><?= htmlspecialchars($_SESSION['admin_user']) ?></strong>
</footer>

</body>
</html>