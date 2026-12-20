# pbo-laravel-18-alatberat
Sistem Manajemen Sewa Alat Berat & Peralatan Proyek (Laravel, PBO + Service Layer).

## Fitur
Login/Logout, role Admin & User, dashboard, CRUD (Unit, Operator, Pelanggan, Penyewaan), pencarian & filter,
laporan rekap + cetak, inspeksi keluar/kembali, denda otomatis (terlambat + kerusakan).
**Fitur unik:** Health Score unit (dari 5 inspeksi pengembalian terakhir) + peringatan di dashboard.

## Akun demo (password: `password`)
admin@example.com (Admin) | user@example.com (User)

## Struktur PBO
- app/Interfaces/RentalTariffInterface (interface)
- app/Models/HeavyEquipment (abstract) -> ExcavatorUnit, CraneUnit (inheritance, polymorphism, override)
- app/Traits/HasStatus (trait) | app/Domain/RentalInvoice (final, private+getter/setter, __construct/__destruct, static)
- app/Domain/RentalPeriod, FineCalculator | app/Exceptions/* (custom exception)
- app/Services/{Rental,Report,Dashboard}Service (service layer) | Http/Controllers/CrudController (abstract)

## Jalankan
composer install; cp .env.example .env; php artisan key:generate; php artisan migrate --seed; php artisan serve
## Test
php artisan test
