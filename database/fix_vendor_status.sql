-- Fix vendor status values to use Indonesian terms consistently
-- Run this script to update any vendors with English status values

-- Update 'pending' to 'menunggu'
UPDATE vendor SET status_verifikasi = 'menunggu' WHERE status_verifikasi = 'pending';

-- Update 'verified' to 'terverifikasi'
UPDATE vendor SET status_verifikasi = 'terverifikasi' WHERE status_verifikasi = 'verified';

-- Update 'rejected' to 'ditolak'
UPDATE vendor SET status_verifikasi = 'ditolak' WHERE status_verifikasi = 'rejected';

-- Verify the update
SELECT status_verifikasi, COUNT(*) as jumlah 
FROM vendor 
GROUP BY status_verifikasi;
