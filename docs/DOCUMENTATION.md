# 📦 InventoryPro - Sistem Manajemen Inventaris
## Dokumentasi Lengkap Proyek Laravel 12

---

## 1. DESKRIPSI PROYEK

**Nama Aplikasi:** InventoryPro  
**Framework:** Laravel 12  
**Database:** MySQL (via XAMPP)  
**PHP Version:** 8.2+  

Sistem manajemen inventaris berbasis web yang memungkinkan pengelolaan produk, kategori, transaksi masuk/keluar, dan laporan stok secara real-time.

---

## 2. USE CASE DIAGRAM

```
┌─────────────────────────────────────────────────────────┐
│                    INVENTORY SYSTEM                      │
│                                                          │
│  ┌──────────┐    ┌─────────────────────────────────┐   │
│  │  ADMIN   │───▶│ Kelola User                     │   │
│  └──────────┘    │ Kelola Produk                   │   │
│       │          │ Kelola Kategori                 │   │
│       │          │ Kelola Transaksi                │   │
│       │          │ Lihat Laporan                   │   │
│       │          │ Export Data                     │   │
│       │          └─────────────────────────────────┘   │
│                                                          │
│  ┌──────────┐    ┌─────────────────────────────────┐   │
│  │  STAFF   │───▶│ Catat Stok Masuk                │   │
│  └──────────┘    │ Catat Stok Keluar               │   │
│                  │ Lihat Produk                    │   │
│                  │ Lihat Laporan (read-only)       │   │
│                  └─────────────────────────────────┘   │
└─────────────────────────────────────────────────────────┘
```

---

## 3. DATA FLOW DIAGRAM (DFD)

### Level 0 - Context Diagram
```
[USER] ──(request)──▶ [INVENTORY SYSTEM] ──(response)──▶ [USER]
                              │
                              ▼
                        [DATABASE]
```

### Level 1 - DFD
```
User Input
    │
    ▼
[1.0 Auth Process] ──▶ users table
    │
    ▼
[2.0 Product Management] ──▶ products table ◀──▶ categories table
    │
    ▼
[3.0 Transaction Process] ──▶ transactions table ──▶ stock_movements table
    │
    ▼
[4.0 Report Generation] ──▶ [PDF/Excel Output]
```

---

## 4. STRUKTUR DATABASE

### Tabel: users
| Field       | Type         | Keterangan     |
|-------------|--------------|----------------|
| id          | BIGINT (PK)  | Primary Key    |
| name        | VARCHAR(100) | Nama User      |
| email       | VARCHAR(150) | Email (unique) |
| password    | VARCHAR(255) | Hashed Password|
| role        | ENUM         | admin/staff    |
| is_active   | BOOLEAN      | Status aktif   |
| created_at  | TIMESTAMP    |                |

### Tabel: categories
| Field       | Type         | Keterangan     |
|-------------|--------------|----------------|
| id          | BIGINT (PK)  | Primary Key    |
| name        | VARCHAR(100) | Nama Kategori  |
| code        | VARCHAR(20)  | Kode Unik      |
| description | TEXT         | Deskripsi      |
| is_active   | BOOLEAN      | Status         |

### Tabel: products
| Field        | Type          | Keterangan     |
|--------------|---------------|----------------|
| id           | BIGINT (PK)   | Primary Key    |
| category_id  | BIGINT (FK)   | Foreign Key    |
| name         | VARCHAR(150)  | Nama Produk    |
| sku          | VARCHAR(50)   | Kode SKU unik  |
| description  | TEXT          | Deskripsi      |
| price        | DECIMAL(12,2) | Harga          |
| stock        | INTEGER       | Jumlah stok    |
| min_stock    | INTEGER       | Stok minimum   |
| unit         | VARCHAR(20)   | Satuan         |
| image        | VARCHAR(255)  | Gambar         |

### Tabel: transactions
| Field        | Type          | Keterangan         |
|--------------|---------------|--------------------|
| id           | BIGINT (PK)   | Primary Key        |
| user_id      | BIGINT (FK)   | Foreign Key        |
| product_id   | BIGINT (FK)   | Foreign Key        |
| type         | ENUM          | in/out             |
| quantity     | INTEGER       | Jumlah             |
| price        | DECIMAL(12,2) | Harga per unit     |
| total_price  | DECIMAL(12,2) | Total harga        |
| reference_no | VARCHAR(50)   | Nomor referensi    |
| notes        | TEXT          | Catatan            |

---

## 5. PEMENUHAN KETENTUAN

### a. Sesuai Rancangan DFD/Use Case
- ✅ Use Case: Admin & Staff role dengan hak akses berbeda
- ✅ DFD: Alur data Auth → Product → Transaction → Report
- ✅ Semua entitas dalam DFD terpetakan ke Controller & Model

### b. Coding Guidelines (PSR-12)
- ✅ Namespace per folder sesuai PSR-4
- ✅ CamelCase untuk method, PascalCase untuk class
- ✅ Type hints pada parameter dan return type
- ✅ DocBlocks pada setiap method

### c. Interface Input & Output
- ✅ Form input: produk, kategori, transaksi, user
- ✅ Output: tabel data, laporan PDF, grafik stok
- ✅ Validasi form dengan error messages

### d. Tipe Data, Syntax, Control Flow
- ✅ Tipe data: string, int, float, bool, array, Carbon date
- ✅ If-else: cek stok minimum, validasi role, status aktif
- ✅ For loop: iterasi laporan, kalkulasi total
- ✅ Foreach: render collection data

### e. Prosedur, Fungsi, Method
- ✅ Service class: InventoryService, ReportService
- ✅ Helper methods: calculateTotal(), generateSKU()
- ✅ Accessor/Mutator di Model

### f. Array
- ✅ Array konfigurasi, validasi rules, report data
- ✅ Collection (array wrapper Laravel)
- ✅ Array untuk chart data

### g. Penyimpanan & Pembacaan Data
- ✅ MySQL via Eloquent ORM
- ✅ File upload gambar produk
- ✅ Export PDF/Excel laporan

### h. OOP: Inheritance, Polymorphism, Interface
- ✅ Interface: InventoryRepositoryInterface
- ✅ Inheritance: BaseController → semua Controller
- ✅ Polymorphism: method report() berbeda di tiap service
- ✅ Traits: HasTimestamps, SoftDeletes

### i. Namespace/Package (2+)
- ✅ App\Http\Controllers
- ✅ App\Models
- ✅ App\Services
- ✅ App\Interfaces
- ✅ App\Traits

### j. External Library
- ✅ Maatwebsite/Excel - export Excel
- ✅ Barryvdh/DomPDF - export PDF
- ✅ Laravel Sanctum - API auth
- ✅ Chart.js (via CDN)

### k. Basis Data
- ✅ MySQL dengan 5 tabel relasional
- ✅ Migration, Seeder, Factory
- ✅ Eloquent relationships (hasMany, belongsTo)

### l. Dokumentasi
- ✅ PHPDoc pada setiap class dan method
- ✅ README.md dengan panduan instalasi
- ✅ Inline comments pada logika kompleks
- ✅ Dokumentasi API endpoint

---

## 6. INSTALASI

```bash
# 1. Clone/copy project ke htdocs XAMPP
cp -r inventory-pro/ C:/xampp/htdocs/

# 2. Install dependencies
cd inventory-pro
composer install
npm install

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Konfigurasi .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventory_db
DB_USERNAME=root
DB_PASSWORD=

# 5. Buat database di phpMyAdmin
# Nama: inventory_db

# 6. Jalankan migration & seeder
php artisan migrate --seed

# 7. Compile assets
npm run build

# 8. Jalankan server
php artisan serve
```

### Default Login:
- **Admin:** admin@inventory.com / password123
- **Staff:** staff@inventory.com / password123
