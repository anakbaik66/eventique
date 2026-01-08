-- Sample Data for Testing Vendor Request and Review System

-- Insert sample vendor requests
INSERT INTO `vendor_requests` (`user_id`, `vendor_id`, `event_id`, `layanan_diminta`, `deskripsi_kebutuhan`, `budget_estimasi`, `tanggal_acara`, `status_request`, `catatan_vendor`) VALUES
(15, 8, 7, 'Dekorasi Balon', 'Membutuhkan dekorasi balon untuk acara ulang tahun dengan tema warna pink', 1500000, '2025-12-30', 'disetujui', 'Request disetujui. Silakan hubungi via WhatsApp untuk detail lebih lanjut.'),
(15, 9, 7, 'Catering Makanan', 'Catering untuk 50 orang dengan menu nasi kotak dan snack', 2500000, '2025-12-30', 'menunggu', NULL),
(16, 8, NULL, 'Dekorasi Ulang Tahun', 'Dekorasi balon untuk acara ulang tahun anak dengan tema superhero', 1200000, '2025-12-28', 'selesai', 'Layanan telah selesai dilaksanakan dengan baik.');

-- Insert sample reviews
INSERT INTO `review_vendor` (`user_id`, `vendor_id`, `rating`, `komentar`) VALUES
(16, 8, 5, 'Pelayanan sangat memuaskan! Dekorasi balon sangat bagus dan sesuai tema. Sangat direkomendasikan untuk acara ulang tahun.'),
(15, 8, 4, 'Hasil dekorasi bagus, namun ada sedikit keterlambatan dalam setup. Overall masih sangat puas dengan hasilnya.');

-- Update vendor WhatsApp numbers for testing
UPDATE `vendor` SET `whatsapp` = '6281234567890' WHERE `vendor_id` = 8;
UPDATE `vendor` SET `whatsapp` = '6289876543210' WHERE `vendor_id` = 9;