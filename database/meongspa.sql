-- =========================================================
-- MeongSpa — Skema Database
-- Import file ini lewat phpMyAdmin (tab "Import")
-- atau jalankan lewat tab "SQL" di database yang sudah dibuat.
-- =========================================================

CREATE DATABASE IF NOT EXISTS meongspa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE meongspa;

-- ---------------------------------------------------------
-- Tabel users: menyimpan akun Pelanggan, Admin, dan Groomer
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  role ENUM('pelanggan','admin','groomer') NOT NULL,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_username (username)
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Tabel layanan: daftar layanan grooming (data referensi)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS layanan (
  id VARCHAR(20) PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  harga INT NOT NULL,
  durasi VARCHAR(30) NOT NULL,
  deskripsi VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

INSERT INTO layanan (id, nama, harga, durasi, deskripsi) VALUES
('mandi',        'Mandi Reguler',          60000,  '45 menit',  'Mandi shampo + keringkan sempurna.'),
('mandi_potong', 'Mandi + Potong Bulu',    110000, '90 menit',  'Mandi lengkap dan rapikan bulu.'),
('full',         'Full Grooming Spa',      165000, '120 menit', 'Mandi, potong, sisir, parfum, kuku.'),
('kutu',         'Perawatan Anti Kutu',    95000,  '60 menit',  'Mandi obat kutu + sisir telur kutu.')
ON DUPLICATE KEY UPDATE nama = VALUES(nama);

-- ---------------------------------------------------------
-- Tabel bookings: alur booking dari Pelanggan sampai Selesai
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NOT NULL,
  layanan_id VARCHAR(20) NOT NULL,
  layanan_nama VARCHAR(100) NOT NULL,
  harga INT NOT NULL,
  tanggal DATE NOT NULL,
  jam TIME NOT NULL,
  nama_kucing VARCHAR(100) NOT NULL,
  jenis_kucing VARCHAR(100) NOT NULL,
  catatan_kucing TEXT NULL,
  metode_bayar VARCHAR(30) NULL,
  bukti_bayar VARCHAR(255) NULL,
  status ENUM('menunggu_bayar','menunggu_verifikasi','ditolak','dikonfirmasi','proses','selesai') NOT NULL DEFAULT 'menunggu_bayar',
  catatan_groomer TEXT NULL,
  rating TINYINT NULL,
  ulasan TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_booking_customer FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_booking_layanan FOREIGN KEY (layanan_id) REFERENCES layanan(id)
) ENGINE=InnoDB;

-- Catatan: akun demo (pelanggan "dina", admin "admin", groomer "rafi")
-- otomatis dibuat oleh aplikasi (includes/init.php) saat pertama kali
-- index.php diakses, dengan password di-hash pakai password_hash() PHP —
-- supaya tidak perlu menempelkan hash mentah di file SQL ini.
