-- ============================================
-- EVENTIQUE - Clean Database Reset
-- Tanggal: 27 Januari 2026
-- Menghapus database lama dan membuat database baru tanpa dummy data
-- ============================================

-- Step 1: Hapus database yang existing (jika ada)
DROP DATABASE IF EXISTS eventique;

-- Step 2: Buat database baru
CREATE DATABASE eventique;
USE eventique;

-- Step 3: Buat tabel untuk user management
CREATE TABLE `users` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `peran` enum('user','vendor','admin') DEFAULT 'user',
  `no_hp` varchar(20),
  `alamat` text,
  `foto_profil` varchar(255),
  `status_akun` enum('aktif','tidak_aktif','terblokir') DEFAULT 'aktif',
  `tanggal_terdaftar` timestamp DEFAULT CURRENT_TIMESTAMP,
  `tanggal_update` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `unique_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Legacy users table (untuk backward compatibility)
CREATE TABLE `user` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `peran` enum('user','vendor','admin') DEFAULT 'user',
  `no_hp` varchar(20),
  `alamat` text,
  `foto_profil` varchar(255),
  `status_akun` enum('aktif','tidak_aktif','terblokir') DEFAULT 'aktif',
  `tanggal_terdaftar` timestamp DEFAULT CURRENT_TIMESTAMP,
  `tanggal_update` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `unique_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Step 4: Buat tabel vendor (catalog only - non-payment)
CREATE TABLE `vendor` (
  `vendor_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `nama_usaha` varchar(255) NOT NULL,
  `kategori` varchar(100),
  `deskripsi` text,
  `no_hp` varchar(20),
  `no_whatsapp` varchar(20),
  `email` varchar(255),
  `alamat` text,
  `foto_profil` varchar(255),
  `banner_foto` varchar(255),
  `status_verifikasi` enum('pending','verified','rejected') DEFAULT 'pending',
  `tahun_berdiri` int(4),
  `jumlah_karyawan` varchar(50),
  `portofolio_link` varchar(255),
  `rating_rata_rata` decimal(3,2) DEFAULT 0.00,
  `jumlah_rating` int(11) DEFAULT 0,
  `status` enum('aktif','tidak_aktif') DEFAULT 'aktif',
  `tanggal_daftar` timestamp DEFAULT CURRENT_TIMESTAMP,
  `tanggal_update` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`vendor_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Step 5: Buat tabel event management
CREATE TABLE `event` (
  `event_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `nama_event` varchar(255) NOT NULL,
  `tanggal_event` date,
  `jam_event` time,
  `lokasi_event` text,
  `jenis_event` varchar(100),
  `deskripsi` text,
  `jumlah_tamu` int(11),
  `budget_total` decimal(15,2),
  `status` enum('planning','in_progress','completed','cancelled') DEFAULT 'planning',
  `catatan` text,
  `tanggal_dibuat` timestamp DEFAULT CURRENT_TIMESTAMP,
  `tanggal_update` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`event_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Legacy events table
CREATE TABLE `events` (
  `events_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `nama_event` varchar(255) NOT NULL,
  `tanggal_event` date,
  `jam_event` time,
  `lokasi_event` text,
  `jenis_event` varchar(100),
  `deskripsi` text,
  `jumlah_tamu` int(11),
  `budget_total` decimal(15,2),
  `status` enum('planning','in_progress','completed','cancelled') DEFAULT 'planning',
  `catatan` text,
  `tanggal_dibuat` timestamp DEFAULT CURRENT_TIMESTAMP,
  `tanggal_update` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`events_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Step 6: Buat tabel event_vendor (untuk event planning)
CREATE TABLE `event_vendor` (
  `event_vendor_id` int(11) NOT NULL AUTO_INCREMENT,
  `event_id` int(11) NOT NULL,
  `vendor_id` int(11) NOT NULL,
  `peran_vendor` varchar(100),
  `status` enum('planned','confirmed','completed','cancelled') DEFAULT 'planned',
  `catatan` text,
  `tanggal_ditambahkan` timestamp DEFAULT CURRENT_TIMESTAMP,
  `tanggal_update` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`event_vendor_id`),
  FOREIGN KEY (`event_id`) REFERENCES `event`(`event_id`) ON DELETE CASCADE,
  FOREIGN KEY (`vendor_id`) REFERENCES `vendor`(`vendor_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Step 7: Buat tabel budget (cost tracking)
CREATE TABLE `budget` (
  `budget_id` int(11) NOT NULL AUTO_INCREMENT,
  `event_id` int(11) NOT NULL,
  `kategori` varchar(100),
  `nama_item` varchar(255),
  `estimasi_biaya` decimal(15,2),
  `biaya_aktual` decimal(15,2),
  `keterangan` text,
  `status` enum('planned','paid','pending') DEFAULT 'planned',
  `tanggal_dibuat` timestamp DEFAULT CURRENT_TIMESTAMP,
  `tanggal_update` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`budget_id`),
  FOREIGN KEY (`event_id`) REFERENCES `event`(`event_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Step 8: Buat tabel checklist (preparation tasks)
CREATE TABLE `checklist` (
  `checklist_id` int(11) NOT NULL AUTO_INCREMENT,
  `event_id` int(11) NOT NULL,
  `tugas` varchar(255),
  `deskripsi` text,
  `deadline` date,
  `status` enum('pending','in_progress','completed','cancelled') DEFAULT 'pending',
  `prioritas` enum('low','medium','high') DEFAULT 'medium',
  `assigned_to` varchar(255),
  `tanggal_dibuat` timestamp DEFAULT CURRENT_TIMESTAMP,
  `tanggal_update` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`checklist_id`),
  FOREIGN KEY (`event_id`) REFERENCES `event`(`event_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Step 9: Buat tabel gallery (photo management)
CREATE TABLE `gallery` (
  `gallery_id` int(11) NOT NULL AUTO_INCREMENT,
  `event_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `judul` varchar(255),
  `deskripsi` text,
  `file_path` varchar(255),
  `file_nama` varchar(255),
  `tanggal_upload` timestamp DEFAULT CURRENT_TIMESTAMP,
  `tanggal_update` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`gallery_id`),
  FOREIGN KEY (`event_id`) REFERENCES `event`(`event_id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Step 10: Buat tabel gallery_favorites
CREATE TABLE `gallery_favorites` (
  `favorite_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `gallery_id` int(11) NOT NULL,
  `tanggal_ditambahkan` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`favorite_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE,
  FOREIGN KEY (`gallery_id`) REFERENCES `gallery`(`gallery_id`) ON DELETE CASCADE,
  UNIQUE KEY `user_gallery` (`user_id`, `gallery_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Step 11: Buat tabel tema (theme templates)
CREATE TABLE `tema` (
  `tema_id` int(11) NOT NULL AUTO_INCREMENT,
  `judul` varchar(255),
  `deskripsi` text,
  `foto_preview` varchar(255),
  `kategori` varchar(100),
  `harga_referensi` decimal(15,2),
  `detail_tema` longtext,
  `tanggal_dibuat` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`tema_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Step 12: Buat tabel favorite_tema
CREATE TABLE `favorite_tema` (
  `favorite_tema_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `tema_id` int(11) NOT NULL,
  `tanggal_ditambahkan` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`favorite_tema_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE,
  FOREIGN KEY (`tema_id`) REFERENCES `tema`(`tema_id`) ON DELETE CASCADE,
  UNIQUE KEY `user_tema` (`user_id`, `tema_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Step 13: Buat tabel tickets (optional untuk event management)
CREATE TABLE `tickets` (
  `ticket_id` int(11) NOT NULL AUTO_INCREMENT,
  `event_id` int(11) NOT NULL,
  `judul` varchar(255),
  `deskripsi` text,
  `jumlah_kapasitas` int(11),
  `harga` decimal(15,2),
  `tanggal_mulai` date,
  `tanggal_berakhir` date,
  `status` enum('active','inactive','sold_out') DEFAULT 'active',
  `tanggal_dibuat` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`ticket_id`),
  FOREIGN KEY (`event_id`) REFERENCES `event`(`event_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Database Structure Complete
-- ============================================
-- Notes:
-- - Semua tabel payment sudah dihapus (vendor_requests, review_vendor, orders, order_items)
-- - Database siap untuk production tanpa data dummy
-- - Semua foreign keys sudah dikonfigurasi
-- - Siap untuk digunakan langsung
-- ============================================
