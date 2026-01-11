# Sistem Bengkel Motor - Dokumentasi Lengkap

Sistem manajemen bengkel motor berbasis Laravel 12 dengan fitur lengkap untuk mengelola kendaraan, service orders, inventory sparepart, invoice, dan pembayaran.

## Fitur Utama

✅ **Manajemen Kendaraan**
- Daftar kendaraan dengan data customer, plat nomor, brand, model, tahun
- Edit dan hapus data kendaraan
- Riwayat service untuk setiap kendaraan

✅ **Service Orders**
- Buat service order baru dengan detail pekerjaan
- Status order: Pending, In Progress, Completed, Cancelled
- Tracking estimated cost vs actual cost
- Tandai order selesai dengan biaya aktual

✅ **Inventory Management**
- Daftar sparepart dengan SKU, harga, stok
- Reorder level untuk alert stok minimum
- Edit dan hapus part
- Status stok (Cukup / Perlu Reorder)

✅ **Invoice & Pembayaran**
- Buat invoice otomatis dari service order
- Subtotal, pajak (10%), diskon, total
- Tracking status invoice (Draft, Issued, Paid, Overdue, Cancelled)
- Catat pembayaran dengan metode (Tunai, Transfer, Kartu, Cek, Lainnya)

✅ **Dashboard**
- Statistik: Total Kendaraan, Service Pending, Service Selesai, Total Revenue
- Ringkasan keuangan: Revenue vs Invoice Belum Dibayar
- Service orders terbaru
- Quick actions untuk operasional cepat

✅ **UI/UX Professional**
- Design responsif dengan Bootstrap 5
- Sidebar navigasi yang user-friendly
- Alert & error handling lengkap
- Pagination untuk listing data

## Tech Stack

- **Backend**: Laravel 12.46 (PHP 8.3+)
- **Database**: SQLite (development)
- **Frontend**: Blade Templates, Bootstrap 5, Bootstrap Icons
- **ORM**: Eloquent
- **Tools**: Composer, Artisan CLI

## Project Structure

```
bengkel-2/laravel/
├── app/
│   ├── Models/
│   │   ├── Vehicle.php              # Model kendaraan
│   │   ├── ServiceOrder.php         # Model service order
│   │   ├── Part.php                 # Model sparepart
│   │   ├── ServiceItem.php          # Detail item dalam service
│   │   ├── Invoice.php              # Model invoice
│   │   └── Payment.php              # Model pembayaran
│   └── Http/Controllers/
│       ├── DashboardController.php  # Dashboard
│       ├── VehicleController.php    # CRUD Kendaraan
│       ├── ServiceOrderController.php # CRUD Service Order
│       ├── InventoryController.php  # CRUD Inventory
│       └── InvoiceController.php    # CRUD Invoice
├── database/
│   ├── migrations/
│   │   ├── 2026_01_11_100000_create_vehicles_table.php
│   │   ├── 2026_01_11_100001_create_service_orders_table.php
│   │   ├── 2026_01_11_100002_create_parts_table.php
│   │   ├── 2026_01_11_100003_create_service_items_table.php
│   │   ├── 2026_01_11_100004_create_invoices_table.php
│   │   └── 2026_01_11_100005_create_payments_table.php
│   └── seeders/
│       └── DatabaseSeeder.php       # Sample data
├── resources/views/
│   ├── layouts/app.blade.php        # Master layout
│   ├── dashboard.blade.php          # Dashboard page
│   ├── vehicles/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   ├── edit.blade.php
│   │   └── show.blade.php
│   ├── service_orders/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   ├── show.blade.php
│   │   └── edit.blade.php
│   ├── inventory/
│   │   └── index.blade.php
│   └── invoices/
│       ├── index.blade.php
│       └── show.blade.php
└── routes/web.php                   # Routes

```

## Instalasi & Setup

### Prerequisites
- PHP 8.3+
- Composer
- Node.js (optional)
- Laragon (atau XAMPP)

### Langkah Instalasi

1. **Clone/Copy Project**
```bash
# Project sudah dibuat di: C:\laragon\www\bengkel-2\laravel
cd C:\laragon\www\bengkel-2\laravel
```

2. **Install Dependencies**
```bash
composer install
```

3. **Setup Environment**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Konfigurasi Database** (`.env`)
```env
DB_CONNECTION=sqlite
# DB_DATABASE=/full/path/to/database.sqlite (default sudah benar)
```

5. **Run Migrations**
```bash
php artisan migrate
```

6. **Seed Database** (opsional - untuk sample data)
```bash
php artisan db:seed
```

7. **Start Server**
```bash
php artisan serve --port=8000
# Atau gunakan Laragon built-in server
```

8. **Akses Aplikasi**
```
http://localhost:8000/
```

## Database Schema

### vehicles
- id, customer_name, customer_phone, customer_email, license_plate, brand, model, year, engine_number, chassis_number, notes, timestamps

### service_orders
- id, vehicle_id (FK), status (enum), work_description, estimated_cost, actual_cost, started_at, completed_at, timestamps

### parts
- id, sku, name, description, price, quantity, supplier, reorder_level, timestamps

### service_items
- id, service_order_id (FK), part_id (FK), description, quantity, unit_price, subtotal, timestamps

### invoices
- id, vehicle_id (FK), service_order_id (FK), invoice_number, issue_date, due_date, subtotal, tax, discount, total, status (enum), paid_at, timestamps

### payments
- id, invoice_id (FK), amount, payment_method (enum), payment_date, notes, timestamps

## Routes

| Method | Route | Controller | Action |
|--------|-------|-----------|--------|
| GET | / | - | Redirect ke dashboard |
| GET | /dashboard | DashboardController | index |
| GET | /vehicles | VehicleController | index |
| GET | /vehicles/create | VehicleController | create |
| POST | /vehicles | VehicleController | store |
| GET | /vehicles/{id} | VehicleController | show |
| GET | /vehicles/{id}/edit | VehicleController | edit |
| PUT | /vehicles/{id} | VehicleController | update |
| DELETE | /vehicles/{id} | VehicleController | destroy |
| GET | /service-orders | ServiceOrderController | index |
| GET | /service-orders/create | ServiceOrderController | create |
| POST | /service-orders | ServiceOrderController | store |
| GET | /service-orders/{id} | ServiceOrderController | show |
| GET | /service-orders/{id}/edit | ServiceOrderController | edit |
| PUT | /service-orders/{id} | ServiceOrderController | update |
| DELETE | /service-orders/{id} | ServiceOrderController | destroy |
| POST | /service-orders/{id}/complete | ServiceOrderController | complete |
| POST | /service-orders/{id}/invoice | ServiceOrderController | createInvoice |
| GET | /inventory | InventoryController | index |
| POST | /inventory | InventoryController | store |
| PUT | /inventory/{id} | InventoryController | update |
| DELETE | /inventory/{id} | InventoryController | destroy |
| GET | /invoices | InvoiceController | index |
| GET | /invoices/{id} | InvoiceController | show |

## Usage / Workflow Typical

### 1. Register Kendaraan Baru
- Navigasi ke **Kendaraan** → **Tambah Kendaraan**
- Isi data customer dan spesifikasi kendaraan
- Simpan

### 2. Buat Service Order
- Navigasi ke **Service Orders** → **Buat Service Order**
- Pilih kendaraan dari dropdown
- Deskripsi pekerjaan dan estimasi biaya
- Simpan

### 3. Kelola Inventory
- Navigasi ke **Inventory**
- Tambah part baru dengan harga dan stok
- Monitor reorder level untuk part yang stok rendah
- Edit quantity saat ada pembelian atau pemakaian

### 4. Tandai Service Selesai & Buat Invoice
- Buka service order
- Klik "Tandai Selesai" → masukkan biaya aktual
- Klik "Buat Invoice" untuk generate invoice otomatis
- Invoice akan menghitung subtotal, pajak, diskon, total

### 5. Catat Pembayaran
- Lihat invoice di **Invoice**
- Klik invoice
- Klik "Catat Pembayaran"
- Masukkan jumlah dan metode pembayaran
- Sistem otomatis update status invoice

## Sample Data

Seeder sudah menyiapkan data sample:
- 3 kendaraan (Honda CB150R, Yamaha YZF-R15, Suzuki GSX-R150)
- 5 sparepart (Oli, Filter Udara, Filter Oli, Bearing, Kampas Rem)
- 3 service orders dengan berbagai status

## Tips & Best Practices

1. **Validasi Input**: Semua form sudah punya validasi server-side
2. **Error Handling**: Error dan success message ditampilkan di atas halaman
3. **Relasi Data**: Gunakan eager loading (`.with()`) untuk performa query
4. **Status Codes**: HTTP status codes sudah konsisten
5. **Pagination**: Listing menggunakan pagination (20 items per halaman)

## Development Commands

```bash
# Migrasi
php artisan migrate                 # Jalankan migrations
php artisan migrate:rollback        # Rollback migrations
php artisan migrate:reset           # Reset semua migrations
php artisan migrate:refresh         # Reset & jalankan lagi

# Database
php artisan db:seed                 # Run seeder
php artisan tinker                  # Interactive shell

# Artisan
php artisan make:model Model        # Create model
php artisan make:controller Controller # Create controller
php artisan make:migration create_table # Create migration
php artisan list                    # List semua commands
```

## Fitur Tambahan (Future Enhancements)

- [ ] Authentication & Authorization (Admin, Technician, Receptionist, Manager roles)
- [ ] PDF Invoice generation
- [ ] Export laporan ke CSV/Excel
- [ ] Email notification untuk invoice
- [ ] SMS reminder untuk service due dates
- [ ] Multi-user support dengan activity logging
- [ ] Dashboard charts & statistics
- [ ] Warranty management
- [ ] Customer feedback/rating
- [ ] POS integration

## Troubleshooting

### Port 8000 sudah digunakan
```bash
php artisan serve --port=8001
```

### Database tidak terbuat
```bash
touch database/database.sqlite
php artisan migrate
```

### Clear cache
```bash
php artisan config:clear
php artisan cache:clear
```

## Support & Maintenance

Untuk issues atau questions:
1. Check error logs di `storage/logs/laravel.log`
2. Jalankan `php artisan tinker` untuk debugging
3. Review migration files jika ada database issues

---

**Version**: 1.0.0  
**Created**: January 11, 2026  
**Laravel Version**: 12.46  
**Developed for**: Professional Motor Workshop Management
