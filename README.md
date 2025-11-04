# Sistem Antrian Pelayanan Masyarakat

Aplikasi ini dibuat menggunakan **Laravel 12**, **Bootstrap 5**, dan **jQuery AJAX**.  
Fungsinya untuk mengatur **antrian layanan publik secara otomatis** dengan metode **FIFO (First In First Out)**.  

Aplikasi ini memiliki dua role utama:
- **Admin:** Mengelola pengguna, layanan, antrian, dan laporan.
- **Masyarakat:** Mengambil nomor antrian dan melihat status antrian secara real-time.

---

## Instalasi Project

### 1. Clone Repository

```bash
git clone https://github.com/ekanurseva/nanda_layanan_antrian.git
cd nanda_layanan_antrian
```

### 2. Install Composer Dependencies
```bash
composer install
```

### 3. (Opsional) Update Package Composer
```bash
composer update
```

### 4. Duplikat File .env.example
```bash
cp .env.example .env
```

### 5. Atur Koneksi Database di .env
```bash
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nanda_antrian
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Generate Application Key
```bash
php artisan key:generate
```

### 7. Buat Link antara storage dan public
```bash
php artisan storage:link
```

### 8. Pastikan Setting File Storage di .env
```bash
FILESYSTEM_DISK=public
```

### 9. Jalankan Migrasi Database
```bash
php artisan migrate
```

### 10. (Opsional) Jalankan Seeder untuk Data Awal
```bash
php artisan db:seed

# Seeder tersedia:
UserSeeder
LayananSeeder
AntrianSeeder
```

### 11. Jalankan Server Laravel
```bash
php artisan serve

# Akses di browser:
http://localhost:8000
```

## Akun Default (Jika Menggunakan Seeder)
Role Admin, username = admin, password = admin123
Role Masyarakat, username = user, password = user123


Thank You!
Happy Coding & Keep It Simple