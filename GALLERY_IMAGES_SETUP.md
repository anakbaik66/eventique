# Gallery Images Setup - Eventique

## 🖼️ Menambahkan Gambar untuk Gallery Inspirasi

### **Step 1: Jalankan SQL Script**

1. **Buka phpMyAdmin** → `http://localhost/phpmyadmin`
2. **Pilih database `eventique`**
3. **Klik tab "SQL"**
4. **Copy-paste dan jalankan** script dari file `database/add_gallery_images.sql`

### **Step 2: Verifikasi Data**

Setelah menjalankan SQL, check apakah data berhasil ditambahkan:

```sql
SELECT gallery_id, judul, kategori, gambar_url, status_verifikasi 
FROM gallery 
ORDER BY kategori, gallery_id;
```

### **Expected Results:**

Anda akan melihat 20 item gallery dengan kategori:

#### **🎊 Wedding (4 items)**
- Elegant Rose Gold Wedding
- Rustic Garden Wedding  
- Modern Minimalist Wedding
- Bohemian Wedding

#### **🎂 Birthday (4 items)**
- Superhero Birthday Party
- Princess Birthday Theme
- Tropical Birthday Party
- Vintage Tea Party

#### **💼 Corporate (3 items)**
- Modern Corporate Event
- Tech Conference Setup
- Business Gala Dinner

#### **🌿 Outdoor (3 items)**
- Garden Party Setup
- Beach Wedding Ceremony
- Backyard BBQ Party

#### **🎪 Festival (3 items)**
- Music Festival Stage
- Food Festival Booth
- Cultural Festival Decor

#### **🎓 Graduation (3 items)**
- Graduation Ceremony Hall
- Graduation Party Outdoor
- PhD Graduation Celebration

## 🎯 Fitur Gallery yang Tersedia

### **Customer Features:**
- ✅ **Browse Gallery** - Lihat semua inspirasi dengan gambar
- ✅ **Search & Filter** - Cari berdasarkan judul atau filter kategori
- ✅ **Add to Favorites** - Simpan inspirasi favorit
- ✅ **View Details** - Lihat detail gambar dan deskripsi

### **Vendor Features:**
- ✅ **Upload Gallery** - Upload inspirasi karya sendiri
- ✅ **Manage Uploads** - Kelola gallery yang diupload

### **Admin Features:**
- ✅ **Moderate Gallery** - Approve/reject gallery uploads
- ✅ **Manage All Gallery** - Kelola semua gallery items

## 🔍 Testing Checklist

### **Test Gallery Display:**
- [ ] Buka halaman Gallery (`/gallery`)
- [ ] Lihat apakah 20 gambar muncul dengan benar
- [ ] Test filter berdasarkan kategori
- [ ] Test search functionality

### **Test Favorites:**
- [ ] Login sebagai customer
- [ ] Klik tombol heart pada gallery item
- [ ] Buka halaman "Favorit Saya"
- [ ] Verify item tersimpan di favorites

### **Test Upload (Vendor/Admin):**
- [ ] Login sebagai vendor atau admin
- [ ] Klik tombol "Upload" di gallery
- [ ] Upload gambar baru dengan kategori
- [ ] Check apakah muncul di gallery

## 🖼️ Tentang Gambar

**Gambar yang digunakan:**
- **Source**: Picsum Photos (https://picsum.photos)
- **Format**: JPEG, 800x600 pixels
- **Loading**: Lazy loading untuk performance
- **Fallback**: Jika gambar tidak load, akan ada placeholder

**Keuntungan Picsum Photos:**
- ✅ Gratis dan tidak perlu API key
- ✅ Gambar berkualitas tinggi
- ✅ Random images yang bervariasi
- ✅ Responsive dan fast loading

## 🔄 Customization

### **Mengganti dengan Gambar Lokal:**

Jika ingin menggunakan gambar lokal:

1. **Buat folder** `uploads/gallery/`
2. **Upload gambar** ke folder tersebut
3. **Update database** dengan path lokal:

```sql
UPDATE gallery SET gambar_url = 'uploads/gallery/your-image.jpg' WHERE gallery_id = 1;
```

### **Menambah Kategori Baru:**

```sql
INSERT INTO gallery (user_id, judul, deskripsi, kategori, gambar_url, status_verifikasi) 
VALUES (1, 'New Theme', 'Description', 'NewCategory', 'https://picsum.photos/800/600?random=21', 'disetujui');
```

## 🚀 Next Steps

1. **Jalankan SQL script** untuk menambah data gallery
2. **Test semua functionality** sesuai checklist
3. **Upload gambar custom** jika diperlukan
4. **Train users** cara menggunakan gallery dan favorites

Gallery inspirasi sekarang sudah lengkap dengan 20 gambar untuk berbagai tema event! 🎉