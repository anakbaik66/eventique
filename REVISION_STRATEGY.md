# Strategi Revisi Eventique - Non-Payment Platform

**Tanggal**: 27 Januari 2026  
**Status**: Audit Lengkap Selesai  

---

## 📋 RINGKASAN AUDIT

### ✅ Fitur yang SESUAI dengan Konsep Non-Payment:
1. **Login & Manajemen Profil** - Sesuai
2. **Manajemen Event** - Sesuai (event sebagai pusat data)
3. **Pencarian & Pemilihan Tema** - Sesuai
4. **Event Checklist** - Sesuai (to-do list)
5. **Budget Planner (Estimasi & Realisasi)** - Sebagian sesuai
6. **Galeri & Inspirasi** - Sesuai
7. **Manajemen Vendor (Profil & Info)** - Sesuai

### ⚠️ Fitur yang TIDAK SESUAI (Harus Direvisi):
1. **Vendor Request System** - ❌ Mengandung logika pemesanan/booking
   - Status: `menunggu` → `disetujui` → `selesai`
   - Fungsi: Permintaan layanan dengan status tracking
   - Masalah: Mirip dengan sistem pemesanan
   
2. **WhatsApp Integration** - ❌ Mengotomatisasi pemberian order
   - Fungsi: `Hubungi via WhatsApp` setelah request disetujui
   - Masalah: Menciptakan alur quasi-booking
   
3. **Vendor Deliverable Upload** - ❌ Mengelola hasil pekerjaan vendor
   - Model: `Vendor_deliverable_model`
   - Masalah: Menunjukkan sistem pengelolaan jasa (diluar scope)
   
4. **Budget Planner** - Perlu klarifikasi
   - Field `approved_requests` di Budget menghubungkan ke Vendor_request
   - Perlu dipisahkan: Estimasi biaya vs Request pemesanan

5. **Review Vendor** - ❌ Mengasumsikan vendor sudah melakukan jasa
   - Table `review_vendor` dengan rating
   - Masalah: Hanya ada jika vendor benar-benar dikerjakan

---

## 🔄 STRATEGI REVISI

### Fase 1: Vendor Request System
**Status Saat Ini**: Sistem pemesanan dengan status tracking  
**Target Akhir**: Hanya pencatatan vendor yang direncanakan untuk event

#### Yang Dihapus:
- ❌ Controller: `Vendor_request.php` (entire file)
- ❌ Model: `Vendor_request_model.php`
- ❌ Views: `vendor_request/*`
- ❌ Database Table: `vendor_request` (migration)

#### Yang Ditambahkan:
- ✅ Table: `event_planned_vendor` (menggantikan vendor_request)
  - `event_planned_vendor_id`
  - `event_id`
  - `vendor_id`
  - `peran_vendor` (dekorasi, fotografi, catering, MC)
  - `catatan` (optional)
  - `tanggal_ditambahkan`

#### Controller Baru:
- **Event.php**: Tambahkan method untuk menambah/hapus planned vendor
- **Vendor_dashboard.php**: Ubah untuk menampilkan events yang telah di-plan (bukan requests)

---

### Fase 2: Budget Planner
**Status Saat Ini**: Menggunakan `approved_requests` dari Vendor_request  
**Target Akhir**: Hanya mencatat estimasi dan realisasi biaya

#### Yang Diubah:
- ❌ Hapus reference ke `Vendor_request_model`
- ✅ Gunakan hanya `Budget_model`
- ✅ Field budget tetap: kategori, detail, estimasi_biaya, realisasi_biaya

#### Logika Budget:
- User mencatat estimasi biaya (bebas dari perencanaan vendor)
- User mencatat realisasi biaya (manual input)
- Tidak ada otomatis calculation dari vendor requests
- Budget untuk: dekorasi, fotografi, catering, MC, transport, venue, dll

---

### Fase 3: Manajemen Vendor
**Status Saat Ini**: Vendor bisa receive requests  
**Target Akhir**: Vendor hanya kelola profil & portofolio

#### What Stays:
- ✅ Vendor profile (nama, kategori, deskripsi, harga minimal)
- ✅ Vendor portfolio/gallery
- ✅ Vendor verification (Admin verify vendors)

#### What's Removed:
- ❌ Vendor request inbox
- ❌ Vendor can approve/reject requests
- ❌ Vendor upload deliverables
- ❌ Vendor acceptance flow

#### Vendor Dashboard:
- Hanya tampil: Profil, Portofolio, Rating
- Tidak ada: Orders, Deliverables, Request Management

---

### Fase 4: Review Vendor
**Status Saat Ini**: Rating/review setelah vendor selesai jasa  
**Target Akhir**: Hanya informasi, tidak requirement

#### Opsi A (Recommended): Hapus
- ❌ Hapus `Review_model.php`
- ❌ Hapus `Review.php` controller
- ❌ Hapus table `review_vendor`
- Alasan: Tidak ada jasa yang dikelola sistem

#### Opsi B: Ubah ke Rating Vendor (Optional):
- Biarkan user rate vendor hanya berdasarkan profil/portfolio
- Bukan dari pengalaman jasa (karena jasa diluar scope)
- Sifat: Informatif saja

**Rekomendasi: Pilih Opsi A** (lebih clean)

---

### Fase 5: Gallery
**Status Saat Ini**: Sudah sesuai  
**Target Akhir**: Tetap, hanya inspirasi visual

#### Tetap:
- ✅ User upload gallery images
- ✅ Admin verify gallery
- ✅ User save favorite themes
- ✅ Gallery sebagai inspirasi dekorasi

---

### Fase 6: Event Checklist
**Status Saat Ini**: Sudah sesuai  
**Target Akhir**: Tetap, to-do list preparation

#### Tetap:
- ✅ User buat checklist tasks
- ✅ Mark tasks: belum → selesai
- ✅ Checklist per event

---

### Fase 7: Theme Management
**Status Saat Ini**: Sudah sesuai  
**Target Akhir**: Tetap, referensi dekorasi

#### Tetap:
- ✅ Admin manage themes
- ✅ User browse themes
- ✅ User save favorite themes

---

### Fase 8: Role & Hak Akses
**Status Saat Ini**: Perlu klarifikasi  
**Target Akhir**: Sesuai konsep non-payment

#### Admin:
- ✅ Kelola users
- ✅ Kelola vendors (verify/reject profile)
- ✅ Kelola themes
- ✅ Kelola gallery (approve/reject)
- ❌ Tidak bisa membuat order ke vendor

#### User/Organizer:
- ✅ Manage events
- ✅ Manage event checklists
- ✅ Manage budget
- ✅ View & plan vendor untuk event
- ✅ View themes & gallery
- ✅ View vendor profiles & portfolios
- ❌ Tidak bisa booking/order vendor
- ❌ Tidak bisa melakukan pembayaran

#### Vendor:
- ✅ Edit profil & portfolio
- ✅ View profil sendiri
- ❌ Tidak bisa manage requests (tidak ada)
- ❌ Tidak bisa upload deliverables
- ❌ Tidak bisa melihat events yang plan-in mereka

---

## 📊 DATABASE CHANGES

### Tables Dihapus:
1. `vendor_request` - Sistem pemesanan
2. `vendor_deliverable` - Hasil jasa
3. `review_vendor` - Rating (jika opsi A)

### Tables Dimodifikasi:
1. `event_vendor` → `event_planned_vendor` (rename & simplify)
   - Remove: `peran_vendor` description complexity
   - Add: `catatan` field

### Tables Ditambah:
Tidak ada (struktur sudah cukup)

### Kolom dihapus dari tables existing:
- `user`: Tidak ada perubahan
- `vendor`: Tidak ada perubahan (masih tetap)
- `budget`: Tidak ada perubahan (tetap informatif)
- `event`: Tidak ada perubahan

---

## 🔧 IMPLEMENTATION CHECKLIST

### Fase 1: Backend
- [ ] Hapus `Vendor_request.php` controller
- [ ] Hapus `Vendor_request_model.php`
- [ ] Hapus `Vendor_deliverable_model.php`
- [ ] Hapus `Review_model.php`
- [ ] Modify `Budget_model.php` - remove vendor_request references
- [ ] Modify `Vendor_model.php` - remove request-related methods
- [ ] Modify `Event_model.php` - update vendor associations
- [ ] Ubah `Budget.php` controller - remove approved_requests logic
- [ ] Ubah `Vendor.php` controller - remove request features
- [ ] Update `Event.php` - add methods untuk add/remove planned vendor

### Fase 2: Database
- [ ] Create migration script untuk rename `event_vendor` → `event_planned_vendor`
- [ ] Create migration untuk drop tables: `vendor_request`, `vendor_deliverable`, `review_vendor`
- [ ] Validate schema sesuai requirement

### Fase 3: Views
- [ ] Hapus folder: `views/vendor_request/`
- [ ] Hapus folder: `views/review/`
- [ ] Update `views/vendor/` - remove request-related templates
- [ ] Update `views/budget/` - remove approved_requests display
- [ ] Update `views/event/` - add UI untuk add planned vendor
- [ ] Update `views/dashboard/` - update stats (remove request counts)

### Fase 4: Frontend Features
- [ ] Remove WhatsApp integration links
- [ ] Remove vendor request status displays
- [ ] Remove review forms
- [ ] Simplify vendor profile view (informatif saja)

### Fase 5: Testing & Validation
- [ ] Test user dapat add vendor to event (planning)
- [ ] Test vendor profile tetap bisa dilihat
- [ ] Test budget planning tetap berfungsi
- [ ] Test checklist tetap berfungsi
- [ ] Test galeri tetap berfungsi
- [ ] Verify NO payment/booking flows remain

---

## 📝 NOTES

1. **Vendor Visibility**: Vendor masih bisa dilihat user, tapi hanya untuk referensi (planning)
2. **Communication**: User & vendor komunikasi diluar sistem (tidak ada built-in messaging)
3. **Portfolio**: Vendor bisa update portfolio melalui profil (informatif)
4. **Non-Payment Philosophy**: Sistem HANYA untuk perencanaan, bukan eksekusi jasa
5. **Academic Scope**: Sistem ini untuk project akademik, bukan production system

---

## 🎯 EXPECTED OUTCOME

✅ Sistem menjadi platform perencanaan event yang clean  
✅ Tidak ada alur booking/pemesanan  
✅ Tidak ada alur pembayaran  
✅ Fokus pada: Planning, Budget Tracking, Checklist, Inspiration  
✅ Vendor hanya sebagai referensi informasi  
✅ Sesuai dengan SRS & requirement akademik  

