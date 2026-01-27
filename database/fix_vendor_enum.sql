-- 1. Alter table to update ENUM values
ALTER TABLE vendor MODIFY COLUMN status_verifikasi ENUM('menunggu', 'terverifikasi', 'ditolak', 'pending', 'verified', 'rejected') DEFAULT 'menunggu';

-- 2. Migrate existing data to new values
UPDATE vendor SET status_verifikasi = 'menunggu' WHERE status_verifikasi = 'pending' OR status_verifikasi = '';
UPDATE vendor SET status_verifikasi = 'terverifikasi' WHERE status_verifikasi = 'verified';
UPDATE vendor SET status_verifikasi = 'ditolak' WHERE status_verifikasi = 'rejected';

-- 3. (Optional but recommended) Finalize ENUM values to only Indonesian
ALTER TABLE vendor MODIFY COLUMN status_verifikasi ENUM('menunggu', 'terverifikasi', 'ditolak') DEFAULT 'menunggu';

-- 4. Verify the results
SELECT status_verifikasi, COUNT(*) FROM vendor GROUP BY status_verifikasi;
