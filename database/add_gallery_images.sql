-- Add Gallery Images for Eventique
-- Insert gallery items with online placeholder images for different themes

-- Clear existing sample data first (if any)
DELETE FROM `gallery_favorites` WHERE `gallery_id` BETWEEN 1 AND 20;
DELETE FROM `gallery` WHERE `gallery_id` BETWEEN 1 AND 20;

-- Insert Wedding Theme Gallery Items
INSERT INTO `gallery` (`gallery_id`, `user_id`, `judul`, `deskripsi`, `kategori`, `gambar_url`, `status_verifikasi`) VALUES
(1, 1, 'Elegant Rose Gold Wedding', 'Dekorasi pernikahan elegan dengan tema rose gold dan putih. Kombinasi bunga mawar putih dengan aksen emas yang mewah.', 'Wedding', 'https://picsum.photos/800/600?random=1', 'disetujui'),
(2, 1, 'Rustic Garden Wedding', 'Pernikahan outdoor dengan tema rustic dan natural. Dekorasi kayu dengan bunga wildflower yang cantik.', 'Wedding', 'https://picsum.photos/800/600?random=2', 'disetujui'),
(3, 1, 'Modern Minimalist Wedding', 'Konsep pernikahan modern minimalis dengan warna putih bersih dan aksen hijau. Simple tapi elegan.', 'Wedding', 'https://picsum.photos/800/600?random=3', 'disetujui'),

-- Insert Birthday Theme Gallery Items
(4, 1, 'Superhero Birthday Party', 'Pesta ulang tahun anak dengan tema superhero. Dekorasi warna-warni dengan balon dan banner karakter favorit.', 'Birthday', 'https://picsum.photos/800/600?random=4', 'disetujui'),
(5, 1, 'Princess Birthday Theme', 'Ulang tahun bertema princess dengan warna pink dan ungu. Dekorasi castle dan tiara yang memukau.', 'Birthday', 'https://picsum.photos/800/600?random=5', 'disetujui'),
(6, 1, 'Tropical Birthday Party', 'Pesta ulang tahun dengan tema tropical. Dekorasi flamingo, pineapple, dan warna-warna cerah yang fun.', 'Birthday', 'https://picsum.photos/800/600?random=6', 'disetujui'),

-- Insert Corporate Theme Gallery Items
(7, 1, 'Modern Corporate Event', 'Setup acara corporate modern dengan tema hitam putih. Professional dan elegan untuk meeting atau seminar.', 'Corporate', 'https://picsum.photos/800/600?random=7', 'disetujui'),
(8, 1, 'Tech Conference Setup', 'Acara konferensi teknologi dengan LED screen besar dan lighting modern. Setup untuk presentasi dan networking.', 'Corporate', 'https://picsum.photos/800/600?random=8', 'disetujui'),
(9, 1, 'Business Gala Dinner', 'Setup gala dinner untuk acara bisnis. Meja bundar dengan centerpiece elegan dan lighting ambient.', 'Corporate', 'https://picsum.photos/800/600?random=9', 'disetujui'),

-- Insert Outdoor Theme Gallery Items
(10, 1, 'Garden Party Setup', 'Pesta taman dengan dekorasi natural dan bunga-bunga segar. Perfect untuk acara outdoor yang santai.', 'Outdoor', 'https://picsum.photos/800/600?random=10', 'disetujui'),
(11, 1, 'Beach Wedding Ceremony', 'Upacara pernikahan di pantai dengan dekorasi bambu dan kain putih. Romantic dan natural.', 'Outdoor', 'https://picsum.photos/800/600?random=11', 'disetujui'),
(12, 1, 'Backyard BBQ Party', 'Pesta BBQ di halaman belakang dengan dekorasi casual dan fun. String lights dan meja piknik.', 'Outdoor', 'https://picsum.photos/800/600?random=12', 'disetujui'),

-- Insert Festival Theme Gallery Items
(13, 1, 'Music Festival Stage', 'Setup panggung festival musik dengan lighting spektakuler dan sound system professional.', 'Festival', 'https://picsum.photos/800/600?random=13', 'disetujui'),
(14, 1, 'Food Festival Booth', 'Stand makanan untuk festival kuliner dengan dekorasi colorful dan eye-catching signage.', 'Festival', 'https://picsum.photos/800/600?random=14', 'disetujui'),
(15, 1, 'Cultural Festival Decor', 'Dekorasi festival budaya dengan ornamen tradisional dan warna-warna khas Indonesia.', 'Festival', 'https://picsum.photos/800/600?random=15', 'disetujui'),

-- Insert Graduation Theme Gallery Items
(16, 1, 'Graduation Ceremony Hall', 'Setup wisuda di aula dengan panggung formal dan backdrop universitas yang elegan.', 'Graduation', 'https://picsum.photos/800/600?random=16', 'disetujui'),
(17, 1, 'Graduation Party Outdoor', 'Pesta kelulusan outdoor dengan tema congratulations dan balon warna emas.', 'Graduation', 'https://picsum.photos/800/600?random=17', 'disetujui'),
(18, 1, 'PhD Graduation Celebration', 'Perayaan kelulusan PhD dengan setup formal dan elegant di ballroom hotel.', 'Graduation', 'https://picsum.photos/800/600?random=18', 'disetujui'),

-- Insert Additional Inspirations
(19, 1, 'Vintage Tea Party', 'Pesta teh dengan tema vintage dan shabby chic. Dekorasi dengan china antik dan bunga-bunga pastel.', 'Birthday', 'https://picsum.photos/800/600?random=19', 'disetujui'),
(20, 1, 'Bohemian Wedding', 'Pernikahan dengan tema bohemian dan macrame. Dekorasi natural dengan sentuhan artistik.', 'Wedding', 'https://picsum.photos/800/600?random=20', 'disetujui');

-- Update AUTO_INCREMENT
ALTER TABLE `gallery` AUTO_INCREMENT = 21;

-- Show results
SELECT gallery_id, judul, kategori, status_verifikasi FROM `gallery` ORDER BY kategori, gallery_id;