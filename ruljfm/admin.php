<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

// Update Status Pesanan
if (isset($_POST['update_status'])) {
    $id_pesanan = (int)$_POST['id_pesanan'];
    $status_baru = mysqli_real_escape_string($conn, $_POST['status_pesanan']);
    mysqli_query($conn, "UPDATE pesanan SET status_pesanan = '$status_baru' WHERE id = $id_pesanan");
    header("Location: admin.php?msg=updated");
    exit;
}

// Hapus Pesanan
if (isset($_GET['hapus'])) {
    $id_hapus = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM pesanan WHERE id = $id_hapus");
    header("Location: admin.php?msg=deleted");
    exit;
}

// Tambah Layanan Baru
if (isset($_POST['tambah_layanan'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_layanan']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $harga = (int)$_POST['harga'];
    $estimasi = mysqli_real_escape_string($conn, $_POST['estimasi_hari']);

    mysqli_query($conn, "INSERT INTO layanan (nama_layanan, kategori, deskripsi, harga, estimasi_hari) VALUES ('$nama', '$kategori', '$deskripsi', $harga, '$estimasi')");
    header("Location: admin.php?msg=service_added");
    exit;
}

// Hitung Statistik Keuangan (Sesuai RAB BAB V Proposal)
$q_total = mysqli_query($conn, "SELECT SUM(total_harga) as omzet, COUNT(*) as jml_order FROM pesanan");
$stat = mysqli_fetch_assoc($q_total);
$omzet = $stat['omzet'] ?? 0;
$biaya_operasional = 375000; // Internet 150rb + Listrik 75rb + Promosi 100rb + Penyimpanan 50rb
$laba_bersih = $omzet - $biaya_operasional;

// Ambil Daftar Pesanan
$pesanan_list = mysqli_query($conn, "SELECT pesanan.*, layanan.nama_layanan FROM pesanan JOIN layanan ON pesanan.layanan_id = layanan.id ORDER BY pesanan.id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Ruljfm Collective Works</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-100 text-slate-800 font-sans">

    <!-- Topbar -->
    <nav class="bg-slate-900 text-white px-6 py-4 flex justify-between items-center shadow">
        <div class="flex items-center space-x-3">
            <span class="bg-indigo-600 px-2.5 py-1 rounded font-bold">R</span>
            <span class="font-bold">Dashboard Pengelola — Ruljfm Collective Works</span>
        </div>
        <div class="flex items-center space-x-4 text-sm">
            <span class="text-slate-300 hidden sm:inline">Halo, <b><?= $_SESSION['nama_lengkap'] ?></b></span>
            <a href="index.php" class="text-indigo-400 hover:underline">Lihat Web</a>
            <a href="logout.php" class="bg-red-600 hover:bg-red-700 px-3 py-1.5 rounded-lg font-semibold transition">Logout</a>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Ringkasan Keuangan RAB Proposal -->
        <div class="grid md:grid-cols-4 gap-4 mb-8">
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                <span class="text-xs text-slate-500 font-semibold uppercase">Total Antrean Pesanan</span>
                <p class="text-2xl font-extrabold text-slate-900 mt-1"><?= $stat['jml_order'] ?> Proyek</p>
            </div>
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                <span class="text-xs text-slate-500 font-semibold uppercase">Total Pendapatan Masuk</span>
                <p class="text-2xl font-extrabold text-indigo-600 mt-1">Rp <?= number_format($omzet, 0, ',', '.') ?></p>
            </div>
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                <span class="text-xs text-slate-500 font-semibold uppercase">Biaya Operasional / Bln</span>
                <p class="text-2xl font-extrabold text-amber-600 mt-1">Rp <?= number_format($biaya_operasional, 0, ',', '.') ?></p>
                <span class="text-[11px] text-slate-400">Sesuai RAB BAB V Proposal</span>
            </div>
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                <span class="text-xs text-slate-500 font-semibold uppercase">Estimasi Sisa Pendapatan</span>
                <p class="text-2xl font-extrabold <?= $laba_bersih >= 0 ? 'text-emerald-600' : 'text-red-600' ?> mt-1">
                    Rp <?= number_format($laba_bersih, 0, ',', '.') ?>
                </p>
            </div>
        </div>

        <!-- Tabel Manajemen Pesanan -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden mb-8">
            <div class="p-5 border-b border-slate-200 flex justify-between items-center">
                <h2 class="font-bold text-lg text-slate-900">Daftar Antrean Pesanan Pelanggan</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-600">
                            <th class="p-4">Kode</th>
                            <th class="p-4">Pelanggan & Kontak</th>
                            <th class="p-4">Layanan & Harga</th>
                            <th class="p-4">Catatan Materi</th>
                            <th class="p-4">Status Pengerjaan</th>
                            <th class="p-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        <?php if (mysqli_num_rows($pesanan_list) == 0): ?>
                            <tr><td colspan="6" class="p-6 text-center text-slate-500">Belum ada pesanan masuk.</td></tr>
                        <?php endif; ?>
                        <?php while ($p = mysqli_fetch_assoc($pesanan_list)): ?>
                        <tr class="hover:bg-slate-50">
                            <td class="p-4 font-bold text-indigo-600"><?= $p['kode_order'] ?></td>
                            <td class="p-4">
                                <div class="font-bold text-slate-900"><?= htmlspecialchars($p['nama_pelanggan']) ?></div>
                                <div class="text-xs text-slate-500"><?= htmlspecialchars($p['instansi']) ?></div>
                                <a href="https://wa.me/<?= preg_replace('/^0/', '62', $p['no_whatsapp']) ?>" target="_blank" class="text-xs text-emerald-600 font-semibold hover:underline">
                                    <i class="fab fa-whatsapp"></i> <?= htmlspecialchars($p['no_whatsapp']) ?>
                                </a>
                            </td>
                            <td class="p-4">
                                <div class="font-semibold"><?= $p['nama_layanan'] ?></div>
                                <div class="text-xs text-slate-500">Rp <?= number_format($p['total_harga'], 0, ',', '.') ?></div>
                            </td>
                            <td class="p-4 max-w-xs text-xs text-slate-600"><?= nl2br(htmlspecialchars($p['catatan_materi'])) ?></td>
                            <td class="p-4">
                                <form method="POST" class="flex items-center space-x-2">
                                    <input type="hidden" name="id_pesanan" value="<?= $p['id'] ?>">
                                    <select name="status_pesanan" class="border border-slate-300 rounded px-2 py-1 text-xs bg-white">
                                        <?php
                                        $statuses = ['Menunggu Penawaran', 'Proses Pengerjaan', 'Revisi', 'Selesai'];
                                        foreach ($statuses as $st):
                                        ?>
                                        <option value="<?= $st ?>" <?= $p['status_pesanan'] == $st ? 'selected' : '' ?>><?= $st ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" name="update_status" class="bg-indigo-600 text-white px-2.5 py-1 rounded text-xs hover:bg-indigo-700">Simpan</button>
                                </form>
                            </td>
                            <td class="p-4">
                                <a href="admin.php?hapus=<?= $p['id'] ?>" onclick="return confirm('Hapus pesanan ini?')" class="text-red-600 hover:underline text-xs font-semibold">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Form Tambah Layanan Baru -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <h2 class="font-bold text-lg text-slate-900 mb-4">Tambah Paket Layanan Baru</h2>
            <form method="POST" class="grid md:grid-cols-5 gap-4 items-end">
                <div>
                    <label class="block text-xs font-semibold mb-1">Nama Layanan</label>
                    <input type="text" name="nama_layanan" required placeholder="Contoh: Undangan Digital" class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Kategori</label>
                    <select name="kategori" class="w-full border rounded-lg px-3 py-2 text-sm bg-white">
                        <option value="Website">Website</option>
                        <option value="Desain Grafis">Desain Grafis</option>
                        <option value="Maintenance">Maintenance</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Harga Awal (Rp)</label>
                    <input type="number" name="harga" required placeholder="100000" class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Estimasi Pengerjaan</label>
                    <input type="text" name="estimasi_hari" required placeholder="2 - 3 Hari" class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <button type="submit" name="tambah_layanan" class="w-full bg-slate-900 hover:bg-indigo-600 text-white font-semibold py-2 rounded-lg text-sm transition">
                        + Tambah Layanan
                    </button>
                </div>
                <div class="md:col-span-5">
                    <label class="block text-xs font-semibold mb-1">Deskripsi Singkat Layanan</label>
                    <input type="text" name="deskripsi" required placeholder="Jelaskan fitur atau cakupan layanan..." class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
            </form>
        </div>
    </div>

</body>
</html>
