# 🎓 SIAKAD Mini — Sistem Informasi Akademik Teknik Informatika

Aplikasi web manajemen dosen & mata kuliah berbasis PHP dengan prinsip OOP.

---

## 🚀 Fitur Utama

- **Login & Autentikasi** — Role-based (Admin / User)
- **Dashboard** — Profil jurusan, statistik, dan aktivitas terkini
- **Data Dosen** — Tabel lengkap dengan foto, email, prodi, dan status
- **Mata Kuliah** — Tabel daftar mata kuliah beserta kode dan SKS
- **Audit Log** — Rekam jejak aktivitas dosen saat jam mengajar
- **Responsif** — Tampilan optimal di desktop maupun mobile

---

## 🗂️ Struktur Proyek

```
siakad/
├── index.php           ← Halaman Login
├── dashboard.php       ← Dashboard utama
├── dosen.php           ← Halaman Data Dosen
├── matkul.php          ← Halaman Mata Kuliah
├── audit.php           ← Halaman Audit
├── logout.php          ← Handler logout
├── config.php          ← Konfigurasi aplikasi
│
├── classes/
│   ├── Auth.php        ← Kelas autentikasi & session
│   ├── Dosen.php       ← Model data dosen
│   ├── MataKuliah.php  ← Model data mata kuliah
│   └── AuditLog.php    ← Model log aktivitas audit
│
└── includes/
    ├── header.php      ← HTML head + CSS global
    ├── navbar.php      ← Komponen navigasi
    ├── footer.php      ← Footer bersama
    └── guard.php       ← Pengaman halaman (auth guard)
```

---

## ⚙️ Cara Instalasi

### Persyaratan
- PHP 8.0+ (CLI atau server)
- Web server: Apache / Nginx / PHP built-in server

### Langkah

1. **Ekstrak** file ZIP ke direktori web server Anda
   ```bash
   unzip siakad.zip -d /var/www/html/siakad
   ```

2. **Jalankan** menggunakan PHP built-in server (untuk development):
   ```bash
   cd siakad
   php -S localhost:8080
   ```

3. **Buka** browser dan akses:
   ```
   http://localhost:8080
   ```

---

## 🔑 Akun Demo

| Role  | Username | Password  |
|-------|----------|-----------|
| Admin | `admin`  | `admin123` |
| User  | `user`   | `user123`  |

> **Admin** dapat melihat tombol Edit & Hapus.  
> **User** hanya dapat melihat data (read-only).

---

## 🏗️ Arsitektur OOP

### `Auth` — Autentikasi
```php
$auth = new Auth();
$auth->login('admin', 'admin123');  // → true/false
$auth->isLoggedIn();                // → bool
$auth->getCurrentUser();            // → array
$auth->isAdmin();                   // → bool
$auth->logout();                    // hapus session
```

### `Dosen` — Model Dosen
```php
$dosen = new Dosen();
$dosen->getAll();                   // → array semua dosen
$dosen->getById('D001');            // → array | null
$dosen->count();                    // → int
$dosen->countByStatus('Aktif');     // → int
```

### `MataKuliah` — Model MK
```php
$mk = new MataKuliah();
$mk->getAll();                      // → array semua MK
$mk->count();                       // → int
$mk->totalSKS();                    // → int
```

### `AuditLog` — Log Aktivitas
```php
$audit = new AuditLog();
$audit->getAll();                   // → array semua log
$audit->countByStatus('Hadir');     // → int
$audit->attendanceRate();           // → float (persen)
```

---

## 🎨 Tampilan

- **Warna dominan**: Hijau (#14532d → #16a34a)
- **Font**: Plus Jakarta Sans (body) + Fraunces (heading)
- **Responsif**: Mobile-first dengan hamburger menu
- **Animasi**: Fade-in smooth pada setiap halaman

---

## 🔧 Pengembangan Lanjutan

Untuk menghubungkan dengan database MySQL nyata:

1. Tambahkan kredensial DB di `config.php`
2. Buat class `Database.php` dengan PDO connection
3. Ubah method di setiap kelas Model agar menggunakan query SQL
4. Tambahkan fitur CRUD lengkap (form tambah, edit, hapus)

---

## 📝 Lisensi

Dibuat untuk keperluan pembelajaran. Bebas digunakan dan dikembangkan.
