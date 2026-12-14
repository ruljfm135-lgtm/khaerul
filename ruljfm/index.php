<?php
session_start();
include 'koneksi.php';

$pesan_sukses = "";
$kode_baru = "";

// Proses Simpan Pesanan Baru
if (isset($_POST['submit_order'])) {
    $kode_order     = "RUL-" . rand(1000, 9999);
    $nama_pelanggan = mysqli_real_escape_string($conn, $_POST['nama_pelanggan']);
    $no_whatsapp    = mysqli_real_escape_string($conn, $_POST['no_whatsapp']);
    $instansi       = mysqli_real_escape_string($conn, $_POST['instansi']);
    $layanan_id     = (int)$_POST['layanan_id'];
    $catatan_materi = mysqli_real_escape_string($conn, $_POST['catatan_materi']);

    // Ambil harga layanan
    $q_harga = mysqli_query($conn, "SELECT harga, nama_layanan FROM layanan WHERE id = $layanan_id");
    $d_harga = mysqli_fetch_assoc($q_harga);
    $total_harga = $d_harga['harga'];
    $nama_layanan_dipilih = $d_harga['nama_layanan'];

    $query = "INSERT INTO pesanan (kode_order, nama_pelanggan, no_whatsapp, instansi, layanan_id, catatan_materi, total_harga) 
              VALUES ('$kode_order', '$nama_pelanggan', '$no_whatsapp', '$instansi', $layanan_id, '$catatan_materi', $total_harga)";

    if (mysqli_query($conn, $query)) {
        $pesan_sukses = "Pesanan berhasil dibuat! Kode Booking Anda: <b>$kode_order</b>";
        $kode_baru = $kode_order;
    }
}

// Ambil semua layanan
$layanan_result = mysqli_query($conn, "SELECT * FROM layanan");
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruljfm Collective Works | Jasa Website & Desain Grafis</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 text-slate-800 font-sans">

    <!-- Navbar -->
    <nav class="bg-slate-900 text-white sticky top-0 z-50 shadow-lg">
        <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="#" class="flex items-center space-x-2">
                <div class="w-9 h-9 bg-indigo-600 rounded-lg flex items-center justify-center font-bold text-xl">R</div>
                <div>
                    <span class="font-bold text-lg tracking-wide block leading-none">RULJFM</span>
                    <span class="text-[11px] text-indigo-400 tracking-widest uppercase">Collective Works</span>
                </div>
            </a>
            <div class="hidden md:flex space-x-8 text-sm font-medium">
                <a href="#layanan" class="hover:text-indigo-400 transition">Katalog Layanan</a>
                <a href="#alur" class="hover:text-indigo-400 transition">Alur Pemesanan</a>
                <a href="#tentang" class="hover:text-indigo-400 transition">Profil Usaha</a>
                <a href="#order" class="hover:text-indigo-400 transition">Pesan Jasa</a>
            </div>
            <div>
                <?php if(isset($_SESSION['admin_logged_in'])): ?>
                    <a href="admin.php" class="bg-emerald-600 hover:bg-emerald-700 px-4 py-2 rounded-lg text-sm font-semibold transition">Dashboard Admin</a>
                <?php else: ?>
                    <a href="login.php" class="bg-indigo-600 hover:bg-indigo-700 px-4 py-2 rounded-lg text-sm font-semibold transition">Login Admin</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Notifikasi Sukses Order -->
    <?php if ($pesan_sukses != ""): ?>
    <div class="bg-emerald-600 text-white px-4 py-4 text-center shadow-md">
        <div class="max-w-4xl mx-auto flex flex-col md:flex-row items-center justify-between gap-4">
            <p class="text-sm md:text-base"><i class="fas fa-check-circle mr-2"></i><?= $pesan_sukses ?>. Tim kami akan segera menghubungi Anda.</p>
            <a href="https://wa.me/6283177521993?text=Halo%20Ruljfm%20Collective%20Works,%20saya%20baru%20saja%20melakukan%20pemesanan%20dengan%20kode%20*<?= $kode_baru ?>*.%20Mohon%20konfirmasinya." 
               target="_blank" 
               class="bg-white text-emerald-700 px-4 py-1.5 rounded-full text-sm font-bold hover:bg-slate-100 transition whitespace-nowrap">
               <i class="fab fa-whatsapp mr-1"></i> Konfirmasi ke WhatsApp
            </a>
        </div>
    </div>
    <?php endif; ?>

    <!-- Hero Section -->
    <header class="bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900 text-white py-20 px-4">
        <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-10 items-center">
            <div>
                <span class="inline-block bg-indigo-500/20 border border-indigo-400/30 text-indigo-300 text-xs font-semibold px-3 py-1 rounded-full mb-4">
                    Solusi Digital UMKM, Organisasi & Personal
                </span>
                <h1 class="text-3xl md:text-5xl font-extrabold leading-tight mb-5">
                    Wujudkan Identitas Digital & Website Profesional Anda
                </h1>
                <p class="text-slate-300 text-base md:text-lg mb-8 leading-relaxed">
                    Ruljfm Collective Works menyediakan jasa pembuatan website, toko online sederhana, logo, hingga materi promosi visual yang informatif, menarik, dan sesuai anggaran Anda.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="#layanan" class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-6 py-3 rounded-xl shadow-lg transition">
                        Lihat Daftar Harga
                    </a>
                    <a href="#order" class="bg-white/10 hover:bg-white/20 border border-white/20 text-white font-semibold px-6 py-3 rounded-xl transition">
                        Konsultasi & Pesan
                    </a>
                </div>
            </div>
            <div class="bg-white/5 border border-white/10 p-6 rounded-2xl backdrop-blur-sm">
                <h3 class="font-bold text-lg text-indigo-300 mb-4"><i class="fas fa-star mr-2"></i>Keunggulan Layanan Kami</h3>
                <ul class="space-y-3 text-sm text-slate-200">
                    <li class="flex items-start gap-3">
                        <i class="fas fa-check-circle text-emerald-400 mt-1"></i>
                        <span>Biaya awal fleksibel dan dapat disesuaikan dengan kebutuhan & anggaran pelanggan.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i class="fas fa-check-circle text-emerald-400 mt-1"></i>
                        <span>Pemesanan, konsultasi, dan pengiriman materi dilakukan 100% secara online.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i class="fas fa-check-circle text-emerald-400 mt-1"></i>
                        <span>Pelanggan berkesempatan memberikan masukan dan revisi selama proses pengerjaan.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i class="fas fa-check-circle text-emerald-400 mt-1"></i>
                        <span>Layanan terpadu: Pembuatan Website + Desain Grafis dalam satu tempat.</span>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <!-- Katalog Layanan & Daftar Harga -->
    <section id="layanan" class="py-16 px-4 max-w-6xl mx-auto">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-slate-900">Katalog Layanan & Harga Awal</h2>
            <p class="text-slate-600 mt-2 max-w-2xl mx-auto">Pilih layanan digital yang Anda butuhkan. Harga akhir dapat menyesuaikan tingkat kesulitan, jumlah halaman/fitur, dan kebutuhan domain/hosting.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php while ($row = mysqli_fetch_assoc($layanan_result)): ?>
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-center mb-3">
                        <span class="text-xs font-bold uppercase tracking-wider px-2.5 py-1 rounded-md 
                            <?= $row['kategori'] == 'Website' ? 'bg-indigo-100 text-indigo-700' : ($row['kategori'] == 'Desain Grafis' ? 'bg-pink-100 text-pink-700' : 'bg-amber-100 text-amber-700') ?>">
                            <?= $row['kategori'] ?>
                        </span>
                        <span class="text-xs text-slate-500"><i class="far fa-clock mr-1"></i><?= $row['estimasi_hari'] ?></span>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2"><?= $row['nama_layanan'] ?></h3>
                    <p class="text-slate-600 text-sm mb-6 leading-relaxed"><?= $row['deskripsi'] ?></p>
                </div>
                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                    <div>
                        <span class="text-xs text-slate-400 block">Mulai dari</span>
                        <span class="text-lg font-extrabold text-indigo-600">Rp <?= number_format($row['harga'], 0, ',', '.') ?></span>
                    </div>
                    <a href="#order" onclick="pilihLayanan(<?= $row['id'] ?>)" class="bg-slate-900 hover:bg-indigo-600 text-white text-sm font-semibold px-4 py-2 rounded-lg transition">
                        Pesan Sekarang
                    </a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </section>

    <!-- Alur Pemesanan (Rencana Operasional BAB II) -->
    <section id="alur" class="bg-white py-16 px-4 border-y border-slate-200">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-slate-900">Alur Pemesanan & Pengerjaan</h2>
                <p class="text-slate-600 mt-2">Proses kerja transparan dan terstruktur dari konsultasi hingga serah terima hasil.</p>
            </div>
            <div class="grid md:grid-cols-3 lg:grid-cols-6 gap-4">
                <?php
                $steps = [
                    ["1. Konsultasi", "Pelanggan menghubungi & menjelaskan kebutuhan proyek."],
                    ["2. Penawaran", "Kami memberikan rincian harga, ruang lingkup & estimasi waktu."],
                    ["3. Kirim Materi", "Pelanggan mengirim teks, foto, logo, warna & referensi."],
                    ["4. Pengerjaan", "Proses produksi & pengajuan revisi sesuai kesepakatan."],
                    ["5. Serah Terima", "Penyerahan file desain atau publikasi website aktif."],
                    ["6. Pembayaran", "Pelunasan sesuai termin atau setelah pekerjaan selesai."]
                ];
                foreach ($steps as $s):
                ?>
                <div class="bg-slate-50 p-4 rounded-xl border border-slate-200">
                    <h4 class="font-bold text-indigo-600 text-sm mb-1"><?= $s[0] ?></h4>
                    <p class="text-xs text-slate-600 leading-relaxed"><?= $s[1] ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Form Pemesanan Online -->
    <section id="order" class="py-16 px-4 max-w-4xl mx-auto">
        <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">
            <div class="bg-indigo-600 text-white p-6 md:p-8">
                <h2 class="text-2xl font-bold">Formulir Pemesanan Jasa Digital</h2>
                <p class="text-indigo-100 text-sm mt-1">Isi detail kebutuhan proyek Anda di bawah ini untuk masuk ke antrean pesanan kami.</p>
            </div>
            <form method="POST" action="" class="p-6 md:p-8 space-y-5">
                <div class="grid md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap *</label>
                        <input type="text" name="nama_pelanggan" required placeholder="Contoh: Budi Santoso" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Nomor WhatsApp Aktif *</label>
                        <input type="text" name="no_whatsapp" required placeholder="Contoh: 083177521993" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>
                </div>
                <div class="grid md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Usaha / Organisasi / Sekolah</label>
                        <input type="text" name="instansi" placeholder="Opsional (Contoh: Toko Berkah / OSIS)" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Pilih Layanan *</label>
                        <select name="layanan_id" id="select_layanan" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none bg-white">
                            <?php
                            mysqli_data_seek($layanan_result, 0);
                            while ($l = mysqli_fetch_assoc($layanan_result)):
                            ?>
                            <option value="<?= $l['id'] ?>"><?= $l['nama_layanan'] ?> (Rp <?= number_format($l['harga'], 0, ',', '.') ?>)</option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Deskripsi Kebutuhan & Referensi Materi *</label>
                    <textarea name="catatan_materi" rows="4" required placeholder="Jelaskan konsep website/desain yang diinginkan, pilihan warna, teks utama, atau tenggat waktu..." class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none"></textarea>
                </div>
                <button type="submit" name="submit_order" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl shadow transition">
                    <i class="fas fa-paper-plane mr-2"></i> Kirim Permintaan Pesanan
                </button>
            </form>
        </div>
    </section>

    <!-- Profil Usaha & Footer (BAB IV) -->
    <footer id="tentang" class="bg-slate-900 text-slate-300 py-12 px-4">
        <div class="max-w-6xl mx-auto grid md:grid-cols-3 gap-8 text-sm">
            <div>
                <h3 class="text-white font-bold text-lg mb-3">Ruljfm Collective Works</h3>
                <p class="leading-relaxed text-slate-400">
                    Menjadi penyedia jasa digital yang kreatif, terpercaya, dan mampu membantu pelanggan mengembangkan identitas serta kehadiran online.
                </p>
            </div>
            <div>
                <h3 class="text-white font-bold text-lg mb-3">Target Pasar Kami</h3>
                <ul class="space-y-1.5 text-slate-400">
                    <li>• UMKM & Toko Lokal</li>
                    <li>• Organisasi Sekolah, Komunitas & Kepanitiaan</li>
                    <li>• Perusahaan & Lembaga</li>
                    <li>• Portofolio Individu & Online Shop</li>
                </ul>
            </div>
            <div>
                <h3 class="text-white font-bold text-lg mb-3">Kontak & Lokasi Usaha</h3>
                <ul class="space-y-2 text-slate-400">
                    <li><i class="fas fa-user mr-2 text-indigo-400"></i> Pemilik: Khaerul Jamil (XII RPL 4)</li>
                    <li><i class="fas fa-map-marker-alt mr-2 text-indigo-400"></i> Jln. Banteng Loreng, Padangjaya / Majenang, Cilacap</li>
                    <li><i class="fab fa-whatsapp mr-2 text-indigo-400"></i> 0831-7752-1993</li>
                    <li><i class="fas fa-globe mr-2 text-indigo-400"></i> @RuljfmCollectiveWorks.com</li>
                </ul>
            </div>
        </div>
        <div class="max-w-6xl mx-auto border-t border-slate-800 mt-8 pt-6 text-center text-xs text-slate-500">
            &copy; 2026 Ruljfm Collective Works — SMK Muhammadiyah Majenang. All Rights Reserved.
        </div>
    </footer>

    <script>
        function pilihLayanan(id) {
            document.getElementById('select_layanan').value = id;
        }
    </script>
</body>
</html>
