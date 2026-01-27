-- ============================================
-- Eventique Database Cleanup - Phase 3
-- Menghapus fitur vendor_request, deliverable, dan review
-- Tanggal: 27 Januari 2026
-- ============================================

-- Step 0: Disable foreign key checks temporarily
SET FOREIGN_KEY_CHECKS = 0;

-- Step 1: Drop dependent tables first (which have foreign keys pointing to others)
DROP TABLE IF EXISTS `order_items`;      -- references orders
DROP TABLE IF EXISTS `review_vendor`;    -- references vendor_requests and others
DROP TABLE IF EXISTS `orders`;           -- references users
DROP TABLE IF EXISTS `vendor_requests`;  -- references user, vendor, event

-- Step 2: Re-enable foreign key checks
SET FOREIGN_KEY_CHECKS = 1;

-- Step 3: Simplify event_vendor relationship (tetap, untuk planning purposes)
-- Jika table event_vendor masih ada, pastikan struktur minimal:
-- event_vendor hanya berisi: event_vendor_id, event_id, vendor_id, peran_vendor

-- Step 4: Verify remaining structure
-- SELECT * FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = 'eventique';

-- Step 5: Catatan untuk developer
-- Setelah migration ini, sistem Eventique berubah menjadi:
-- - Platform perencanaan event (bukan platform pemesanan)
-- - Vendor hanya sebagai referensi/katalog
-- - Tidak ada alur request/approval/pembayaran
-- - User dapat menambahkan vendor terencana ke event mereka

