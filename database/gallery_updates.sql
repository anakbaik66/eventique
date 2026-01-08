-- Gallery Updates for Eventique Database
-- Add missing fields and tables for gallery functionality

-- Add kategori field to gallery table
ALTER TABLE `gallery` ADD COLUMN `kategori` VARCHAR(50) DEFAULT NULL AFTER `deskripsi`;

-- Create gallery_favorites table for user favorites
CREATE TABLE IF NOT EXISTS `gallery_favorites` (
  `favorite_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `gallery_id` int(11) NOT NULL,
  `tanggal_simpan` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`favorite_id`),
  UNIQUE KEY `unique_user_gallery` (`user_id`, `gallery_id`),
  KEY `user_id` (`user_id`),
  KEY `gallery_id` (`gallery_id`),
  CONSTRAINT `gallery_favorites_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE,
  CONSTRAINT `gallery_favorites_ibfk_2` FOREIGN KEY (`gallery_id`) REFERENCES `gallery` (`gallery_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Create vendor_requests table for customer service requests
CREATE TABLE IF NOT EXISTS `vendor_requests` (
  `request_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `vendor_id` int(11) NOT NULL,
  `event_id` int(11) DEFAULT NULL,
  `layanan_diminta` varchar(255) DEFAULT NULL,
  `deskripsi_kebutuhan` text DEFAULT NULL,
  `budget_estimasi` decimal(12,2) DEFAULT NULL,
  `tanggal_acara` date DEFAULT NULL,
  `status_request` enum('menunggu','disetujui','ditolak','selesai') DEFAULT 'menunggu',
  `tanggal_request` datetime DEFAULT CURRENT_TIMESTAMP,
  `catatan_vendor` text DEFAULT NULL,
  PRIMARY KEY (`request_id`),
  KEY `user_id` (`user_id`),
  KEY `vendor_id` (`vendor_id`),
  KEY `event_id` (`event_id`),
  CONSTRAINT `vendor_requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE,
  CONSTRAINT `vendor_requests_ibfk_2` FOREIGN KEY (`vendor_id`) REFERENCES `vendor` (`vendor_id`) ON DELETE CASCADE,
  CONSTRAINT `vendor_requests_ibfk_3` FOREIGN KEY (`event_id`) REFERENCES `event` (`event_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Add WhatsApp field to vendor table for communication
ALTER TABLE `vendor` ADD COLUMN `whatsapp` VARCHAR(20) DEFAULT NULL AFTER `kontak`;

-- Insert some sample gallery categories if needed
INSERT IGNORE INTO `gallery` (`gallery_id`, `user_id`, `judul`, `deskripsi`, `kategori`, `gambar_url`, `status_verifikasi`) VALUES
(1, 1, 'Elegant Wedding Setup', 'Dekorasi pernikahan elegan dengan tema putih dan gold', 'Wedding', 'uploads/gallery/sample_wedding.jpg', 'disetujui'),
(2, 1, 'Birthday Party Decoration', 'Dekorasi ulang tahun anak dengan tema superhero', 'Birthday', 'uploads/gallery/sample_birthday.jpg', 'disetujui'),
(3, 1, 'Corporate Event Setup', 'Setup acara corporate dengan tema modern minimalis', 'Corporate', 'uploads/gallery/sample_corporate.jpg', 'disetujui');