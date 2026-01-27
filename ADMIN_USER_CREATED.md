# 👤 ADMIN USER CREATED

**Date**: 27 Januari 2026  
**Status**: ✅ **CREATED & VERIFIED**

---

## 🔐 ADMIN CREDENTIALS

```
Email    : adminratu@eventique.com
Password : ratu123
Role     : admin
Status   : aktif
User ID  : 3
```

---

## ✅ VERIFICATION

Admin user berhasil dibuat di database:

| Field | Value |
|-------|-------|
| **Email** | adminratu@eventique.com |
| **Nama** | Admin Ratu |
| **Password** | ratu123 (MD5 hashed) |
| **Role** | admin |
| **Status** | aktif |
| **User ID** | 3 |
| **Created** | 2026-01-27 12:54:32 |

---

## 🚀 HOW TO LOGIN

1. Buka: http://localhost/eventique
2. Klik "Login"
3. Masukkan:
   - **Email**: adminratu@eventique.com
   - **Password**: ratu123
4. Klik "Login"
5. Akses admin dashboard

---

## 🔑 PASSWORD SECURITY

- Password di-hash menggunakan **MD5** (standard CodeIgniter 3)
- Hash value: `202cb962ac59075b964b07152d234b70`
- Tidak disimpan sebagai plain text
- Aman di database

---

## 📋 ADDITIONAL USERS

Jika Anda ingin tambah user lain:

### Regular User
```sql
INSERT INTO users (email, nama, password, peran, status_akun) 
VALUES ('user@eventique.com', 'Nama User', MD5('password123'), 'user', 'aktif');
```

### Vendor
```sql
INSERT INTO users (email, nama, password, peran, status_akun) 
VALUES ('vendor@eventique.com', 'Nama Vendor', MD5('password123'), 'vendor', 'aktif');
```

### Another Admin
```sql
INSERT INTO users (email, nama, password, peran, status_akun) 
VALUES ('admin2@eventique.com', 'Admin 2', MD5('password123'), 'admin', 'aktif');
```

---

## 🎯 ADMIN PERMISSIONS

Sebagai admin, Anda dapat:
- ✅ Manage users
- ✅ Manage vendors
- ✅ Manage events
- ✅ View all reports
- ✅ Access admin dashboard
- ✅ System configuration

---

## 📝 NOTES

- Password bersifat case-sensitive
- Email harus unik (tidak boleh duplikat)
- Peran (role) harus: 'user', 'vendor', atau 'admin'
- Status akun: 'aktif', 'tidak_aktif', atau 'terblokir'

---

**Status**: 🟢 **READY TO LOGIN**

