# Sistem Antrian Pelayanan Masyarakat

Aplikasi ini dibuat menggunakan **Laravel 12**, **Bootstrap 5**, dan **jQuery AJAX**.  
Fungsinya untuk mengatur **antrian layanan publik secara otomatis** dengan metode **FIFO (First In First Out)**.  

Aplikasi ini memiliki dua role utama:
- **Admin:** Mengelola pengguna, layanan, antrian, dan laporan.
- **Masyarakat:** Mengambil nomor antrian dan melihat status antrian secara real-time.

---

## Kebutuhan Sistem

### 1. Perangkat Keras
- Laptop / PC Windows 10 atau 11
- Minimal RAM 4 GB (disarankan 8 GB)

### 2. Software yang harus diinstall (jika belum ada)
- XAMPP	versi 8.2.x	https://www.apachefriends.org
- Composer versi Terbaru https://getcomposer.org
- Git versi Terbaru	https://git-scm.com (Opsional)
- Visual Studio Code versi Terbaru https://code.visualstudio.com
- Browser : Chrome / Edge terbaru


## Instalasi Project

### 1. Persiapan Awal
1. Install semua software di atas (klik Next → Next → Finish saja).
2. Jalankan XAMPP Control Panel → klik Start pada:
    - Apache
    - MySQL

### 2. Clone Repository (GANTI DENGAN EXTRACT FILE ZIP)
```bash
git clone https://github.com/ekanurseva/nanda_layanan_antrian.git
cd nanda_layanan_antrian
```

### 3. Install Composer Dependencies
```bash
composer install
```

### 4. (Opsional) Update Package Composer
```bash
composer update
```

### 5. Setting Database
1. Buka http://localhost/phpmyadmin
2. Klik New → buat database bernama: nanda_antrian

### 6. Duplikat File .env.example
```bash
copy .env.example .env
```

### 7. Atur Koneksi Database di .env
```bash
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nanda_antrian
DB_USERNAME=root
DB_PASSWORD=
```

### 8. Generate Application Key
```bash
php artisan key:generate
```

### 9. Buat Link antara storage dan public
```bash
php artisan storage:link
```

### 10. Pastikan Setting File Storage di .env
```bash
FILESYSTEM_DISK=public
```

### 11. Jalankan Migrasi Database
```bash
php artisan migrate
```

### 12. (Opsional) Jalankan Seeder untuk Data Awal
```bash
php artisan db:seed

# Seeder tersedia:
UserSeeder
LayananSeeder
AntrianSeeder
```

### 13. Jalankan Server Laravel
```bash
php artisan serve

# Akses di browser:
http://localhost:8000
```

## Akun Default (Jika Menggunakan Seeder)
Role Admin, username = admin, password = admin123
Role Masyarakat, username = user, password = user123

## Troubleshooting
Port 8000 tidak bisa -> Ganti dengan php artisan serve --port=8080
Composer error -> Pastikan internet aktif
Database error _> Pastikan MySQL XAMPP menyala
500 error _> Jalankan php artisan key:generate ulang


Thank You!
Happy Coding & Keep It Simple