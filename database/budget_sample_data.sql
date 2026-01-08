-- Sample Budget Data for Testing Budget System

-- Budget items for event 5 (Ulang Tahun - user 13)
INSERT INTO `budget` (`event_id`, `kategori_pengeluaran`, `detail_pengeluaran`, `estimasi_biaya`, `realisasi_biaya`) VALUES
(5, 'Venue', 'Sewa tempat pesta ulang tahun', 3000000, 2800000),
(5, 'Catering', 'Catering untuk 30 tamu', 2500000, 2600000),
(5, 'Dekorasi', 'Dekorasi balon dan backdrop', 1500000, 1400000),
(5, 'Entertainment', 'Badut dan permainan anak', 1000000, 1000000),
(5, 'Dokumentasi', 'Foto dokumentasi acara', 800000, 0),
(5, 'Lainnya', 'Kue ulang tahun dan goodie bag', 1200000, 1100000);

-- Budget items for event 7 (Ulang Tahun - user 15)
INSERT INTO `budget` (`event_id`, `kategori_pengeluaran`, `detail_pengeluaran`, `estimasi_biaya`, `realisasi_biaya`) VALUES
(7, 'Venue', 'Sewa gedung untuk pesta', 2000000, 1900000),
(7, 'Catering', 'Catering untuk 25 tamu', 1500000, 1600000),
(7, 'Dekorasi', 'Dekorasi tema pink', 800000, 750000),
(7, 'Entertainment', 'Musik dan games', 500000, 500000),
(7, 'Lainnya', 'Kue dan souvenir', 700000, 650000);