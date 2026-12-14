CREATE DATABASE IF NOT EXISTS db_ruljfm;
USE db_ruljfm;

-- Tabel Admin
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL
);

-- Insert Akun Admin (Username: khaerul, Password: khaeruljfm)
INSERT INTO users (username, password, nama_lengkap) VALUES 
('khaerul', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Khaerul Jamil');

-- Tabel Layanan (Sesuai Proposal BAB III & BAB V)
CREATE TABLE layanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_layanan VARCHAR(100) NOT NULL,
    kategori ENUM('Website', 'Desain Grafis', 'Maintenance') NOT NULL,
    deskripsi TEXT NOT NULL,
    harga INT NOT NULL,
    estimasi_hari VARCHAR(50) NOT NULL
);

INSERT INTO layanan (nama_layanan, kategori, deskripsi, harga, estimasi_hari) VALUES
('Landing Page Sederhana', 'Website', 'Website satu halaman untuk promosi produk, jasa, acara, atau kampanye digital.', 500000, '3 - 5 Hari'),
('Website Company Profile', 'Website', 'Website lengkap berisi profil usaha, layanan, portofolio, alamat, dan kontak.', 1000000, '7 - 14 Hari'),
('Katalog Produk / Toko Online Sederhana', 'Website', 'Website untuk menampilkan daftar produk, deskripsi lengkap, dan informasi pemesanan.', 750000, '5 - 10 Hari'),
('Desain Logo & Identitas Visual', 'Desain Grafis', 'Pembuatan logo profesional beserta panduan dasar penggunaan warna dan elemen visual.', 150000, '2 - 3 Hari'),
('Poster / Konten Media Sosial', 'Desain Grafis', 'Desain poster promosi, pamflet, brosur, atau feed Instagram yang menarik.', 50000, '1 - 2 Hari'),
('Banner Digital', 'Desain Grafis', 'Desain banner promosi untuk kebutuhan website, marketplace, maupun media sosial.', 75000, '1 - 2 Hari'),
('Perawatan Website Ringan', 'Maintenance', 'Pembaruan konten berkala, pemeriksaan tampilan, dan perbaikan ringan sesuai kesepakatan.', 100000, 'Bulanan / Sesuai Kesepakatan');

-- Tabel Pesanan (Sesuai Rencana Operasional BAB II)
CREATE TABLE pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_order VARCHAR(20) NOT NULL UNIQUE,
    nama_pelanggan VARCHAR(100) NOT NULL,
    no_whatsapp VARCHAR(20) NOT NULL,
    instansi VARCHAR(100),
    layanan_id INT NOT NULL,
    catatan_materi TEXT NOT NULL,
    total_harga INT NOT NULL,
    status_pesanan ENUM('Menunggu Penawaran', 'Proses Pengerjaan', 'Revisi', 'Selesai') DEFAULT 'Menunggu Penawaran',
    tanggal_pesan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (layanan_id) REFERENCES layanan(id)
);
