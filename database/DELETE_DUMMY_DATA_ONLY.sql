-- ============================================
-- EVENTIQUE - Delete Dummy Data Only
-- Tanggal: 27 Januari 2026
-- Menghapus semua dummy data tapi struktur tabel tetap
-- ============================================

-- Disable foreign key checks untuk menghindari error
SET FOREIGN_KEY_CHECKS = 0;

-- Step 1: Hapus semua data dari tabel (urutan penting karena foreign keys)
DELETE FROM gallery_favorites;
DELETE FROM favorite_tema;
DELETE FROM gallery;
DELETE FROM checklist;
DELETE FROM budget;
DELETE FROM event_vendor;
DELETE FROM tickets;
DELETE FROM events;
DELETE FROM event;
DELETE FROM vendor;
DELETE FROM tema;
DELETE FROM users;
DELETE FROM user;

-- Step 2: Reset auto increment ke 1
ALTER TABLE user AUTO_INCREMENT = 1;
ALTER TABLE users AUTO_INCREMENT = 1;
ALTER TABLE vendor AUTO_INCREMENT = 1;
ALTER TABLE event AUTO_INCREMENT = 1;
ALTER TABLE events AUTO_INCREMENT = 1;
ALTER TABLE event_vendor AUTO_INCREMENT = 1;
ALTER TABLE budget AUTO_INCREMENT = 1;
ALTER TABLE checklist AUTO_INCREMENT = 1;
ALTER TABLE gallery AUTO_INCREMENT = 1;
ALTER TABLE gallery_favorites AUTO_INCREMENT = 1;
ALTER TABLE tema AUTO_INCREMENT = 1;
ALTER TABLE favorite_tema AUTO_INCREMENT = 1;
ALTER TABLE tickets AUTO_INCREMENT = 1;

-- Step 3: Re-enable foreign key checks
SET FOREIGN_KEY_CHECKS = 1;

-- ============================================
-- Semua dummy data sudah dihapus
-- Struktur tabel tetap
-- Auto increment di-reset ke 1
-- Database siap untuk data baru
-- ============================================
