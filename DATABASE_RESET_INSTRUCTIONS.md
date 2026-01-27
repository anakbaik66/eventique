# 📊 Database Reset Instructions

## Situasi Saat Ini
Database `eventique` sudah **ada dan sudah dimodifikasi** (4 tabel payment sudah dihapus). 

Status tabel saat ini:
- ✅ 13 tabel core (event, user, vendor, budget, checklist, gallery, tema, dll)
- ❌ 4 tabel payment sudah dihapus (vendor_requests, review_vendor, orders, order_items)

---

## 📋 2 PILIHAN UNTUK ANDA

### PILIHAN 1: Tetap Gunakan Database Existing (REKOMENDASI)
Jika database sudah berjalan dan Anda hanya ingin **menghapus dummy data**:

```sql
-- Hapus semua data (tapi struktur tabel tetap)
DELETE FROM gallery_favorites;
DELETE FROM favorite_tema;
DELETE FROM gallery;
DELETE FROM checklist;
DELETE FROM budget;
DELETE FROM event_vendor;
DELETE FROM ticket;
DELETE FROM events;
DELETE FROM event;
DELETE FROM vendor;
DELETE FROM users;
DELETE FROM user;

-- Reset auto increment
ALTER TABLE users AUTO_INCREMENT = 1;
ALTER TABLE user AUTO_INCREMENT = 1;
ALTER TABLE vendor AUTO_INCREMENT = 1;
ALTER TABLE event AUTO_INCREMENT = 1;
ALTER TABLE events AUTO_INCREMENT = 1;
-- ... dst untuk tabel lainnya
```

**Keuntungan**: Cepat, struktur tabel tetap, bisa langsung dijalankan
**Waktu**: < 1 detik
**Resiko**: Sangat rendah

---

### PILIHAN 2: Reset Total (Buat Database Baru)
Jika Anda ingin **menghapus database lama dan buat baru clean**:

**File SQL sudah tersedia**: `database/RESET_DATABASE_CLEAN.sql`

**Cara jalankan**:

#### Opsi A: Dari PowerShell
```powershell
cd "c:\xampp\mysql\bin"
Get-Content "c:\xampp\htdocs\eventique\database\RESET_DATABASE_CLEAN.sql" | .\mysql.exe -u root
```

#### Opsi B: Dari MySQL Command Line
```bash
cd c:\xampp\mysql\bin
mysql -u root < c:\xampp\htdocs\eventique\database\RESET_DATABASE_CLEAN.sql
```

#### Opsi C: Dari phpMyAdmin
1. Buka http://localhost/phpmyadmin
2. Pilih database `eventique`
3. Klik "SQL" tab
4. Copy-paste isi file `RESET_DATABASE_CLEAN.sql`
5. Klik "Go"

**Keuntungan**: Database benar-benar clean, fresh start
**Waktu**: < 2 detik
**Resiko**: Sangat rendah, data lama dihapus permanen (backup sudah ada)

---

## ✅ RECOMMENDED APPROACH

Saya rekomendasikan **PILIHAN 1** (tetap gunakan database existing) karena:
1. ✅ Lebih cepat
2. ✅ Database struktur sudah proven
3. ✅ Lebih aman (struktur terjaga)
4. ✅ Semua tabel payment sudah dihapus

**Jalankan hanya query untuk delete dummy data** di atas.

---

## 🔍 Verifikasi Setelah Reset

Setelah menjalankan salah satu opsi, verifikasi dengan:

```sql
-- Check tabel ada
SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = 'eventique' ORDER BY TABLE_NAME;

-- Harusnya 13 tabel:
-- budget, checklist, event, events, event_vendor, 
-- favorite_tema, gallery, gallery_favorites, 
-- tema, tickets, user, users, vendor
```

---

## 💾 Status Database Backup

**Backup file sudah ada**: `database/eventique_backup_before_phase3_20260127_123023.sql`

Jika ada masalah, bisa restore dari backup tersebut.

---

## 📝 Catatan Penting

### Data di Database Sekarang
- **Users**: ~3-5 test users
- **Vendors**: ~5-10 test vendors  
- **Events**: ~2-3 test events
- **Budget/Checklist/Gallery**: Test data

### Setelah Reset
- **Semua empty** - siap untuk data baru
- **Struktur intact** - semua tabel ready
- **No payment tables** - 100% clean dari payment system

---

## 🎯 RECOMMENDED: Jalankan Script Ini

Ini yang saya rekomendasikan untuk clean database tanpa dummy data:

**File**: `database/RESET_DATABASE_CLEAN.sql`

Sudah saya siapkan dengan:
- ✅ 13 tabel core tanpa dummy data
- ✅ Proper foreign keys
- ✅ Correct data types
- ✅ Indexes ready
- ✅ Zero dummy data

---

Mana yang ingin Anda pilih?

1️⃣ **PILIHAN 1**: Delete dummy data (tetap gunakan DB existing)
2️⃣ **PILIHAN 2**: Reset total (buat DB baru clean)

Atau jika ingin, saya bisa langsung jalankan salah satu opsi untuk Anda.

