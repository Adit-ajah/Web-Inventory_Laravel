# 📦 InventoryPro - Laravel 12

Sistem Manajemen Inventaris berbasis web menggunakan **Laravel 12** + **MySQL (XAMPP)**.

## 🚀 Instalasi di XAMPP

### Prasyarat
- XAMPP (Apache + MySQL)
- PHP >= 8.2
- Composer
- Node.js & NPM

### Langkah Instalasi

```bash
# 1. Copy project ke folder htdocs
# Windows: C:\xampp\htdocs\inventory-pro
# Mac/Linux: /Applications/XAMPP/htdocs/inventory-pro

# 2. Buka terminal di folder project
cd C:\xampp\htdocs\inventory-pro

# 3. Install PHP dependencies (External Libraries - poin j)
composer install
# Akan menginstall:
# - barryvdh/laravel-dompdf (export PDF)
# - maatwebsite/excel (export Excel)
# - laravel/sanctum (API auth)

# 4. Install Node dependencies
npm install

# 5. Salin file environment
cp .env.example .env

# 6. Generate application key
php artisan key:generate

# 7. Edit .env - konfigurasi database
```

### Konfigurasi `.env`
```env
APP_NAME=InventoryPro
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventory_db
DB_USERNAME=root
DB_PASSWORD=
```

### Setup Database

```bash
# 8. Buat database 'inventory_db' di phpMyAdmin
# Buka: http://localhost/phpmyadmin
# Klik "New" → Nama: inventory_db → Create

# 9. Jalankan migration (membuat tabel)
php artisan migrate

# 10. Isi data awal
php artisan db:seed

# 11. Buat storage link
php artisan storage:link

# 12. Compile assets
npm run build

# 13. Jalankan server
php artisan serve
```

### Akses Aplikasi
- URL: http://localhost:8000
- **Admin:** admin@inventory.com / password123
- **Staff:** staff@inventory.com / password123

---

## 📁 Struktur Project

```
app/
├── Http/
│   ├── Controllers/          # Namespace 1 (poin i)
│   │   ├── BaseController.php      # Parent class (inheritance)
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── ProductController.php
│   │   ├── CategoryController.php
│   │   ├── TransactionController.php
│   │   └── ReportController.php
│   ├── Middleware/           # Namespace 2 (poin i)
│   │   └── RoleMiddleware.php
│   └── Requests/             # Namespace 3 (poin i)
│       └── ProductRequest.php
├── Models/                   # Namespace 4 (poin i)
│   ├── User.php
│   ├── Category.php
│   ├── Product.php
│   └── Transaction.php
├── Services/                 # Namespace 5 (poin i)
│   └── InventoryService.php
├── Interfaces/               # Namespace 6 (poin i)
│   └── InventoryRepositoryInterface.php
└── Traits/                   # Namespace 7 (poin i)
    └── HasAuditLog.php
```

---

## ✅ Pemenuhan Ketentuan

| No | Ketentuan | Implementasi |
|----|-----------|--------------|
| a | DFD/Use Case | Terdokumentasi di `docs/DOCUMENTATION.md` |
| b | Coding Guidelines | PSR-12, PHPDoc, type hints |
| c | Interface I/O | Form input + tabel output + laporan |
| d | Tipe data & Control Flow | `if-else`, `for`, `foreach`, `while` |
| e | Prosedur/Fungsi/Method | Service layer, helper methods |
| f | Array | `$fillable`, `$casts`, config arrays |
| g | Simpan & Baca Data | MySQL via Eloquent ORM |
| h | OOP: Inheritance, Polymorphism | BaseController, Interface, Traits |
| i | Namespace (2+) | 7 namespace berbeda |
| j | External Library | DomPDF, Maatwebsite/Excel, Bootstrap 5, Chart.js |
| k | Basis Data | MySQL 5 tabel relasional |
| l | Dokumentasi | PHPDoc + README + DOCUMENTATION.md |

---

## 🔑 Fitur Utama

- **Dashboard** — Statistik real-time, grafik pergerakan stok, alert stok rendah
- **Manajemen Produk** — CRUD lengkap dengan upload gambar dan auto-generate SKU
- **Manajemen Kategori** — Organisasi produk per kategori
- **Transaksi Stok** — Catat stok masuk & keluar dengan validasi
- **Laporan** — Export PDF & Excel (admin only)
- **Manajemen User** — Role admin & staff dengan middleware
- **Pencarian & Filter** — Filter produk, kategori, dan transaksi
