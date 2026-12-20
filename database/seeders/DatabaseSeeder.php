<?php
namespace Database\Seeders;

use App\Models\{Customer, CraneUnit, ExcavatorUnit, Operator, User};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'password', 'role' => 'admin']);
        User::create(['name' => 'Staf Lapangan', 'email' => 'user@example.com', 'password' => 'password', 'role' => 'user']);
        Customer::create(['name' => 'Andi Wijaya', 'company' => 'PT Bangun Jaya', 'phone' => '081111111111', 'address' => 'Bandar Lampung']);
        Customer::create(['name' => 'Siti Aminah', 'company' => 'CV Karya Mandiri', 'phone' => '082222222222', 'address' => 'Metro']);
        ExcavatorUnit::create(['code' => 'EXC-001', 'name' => 'Komatsu PC200', 'daily_rate' => 2500000, 'bucket_capacity' => 0.9]);
        ExcavatorUnit::create(['code' => 'EXC-002', 'name' => 'Hitachi ZX130', 'daily_rate' => 1900000, 'bucket_capacity' => 0.5]);
        CraneUnit::create(['code' => 'CRN-001', 'name' => 'Tadano Rough Terrain', 'daily_rate' => 4000000, 'max_load_ton' => 25]);
        CraneUnit::create(['code' => 'CRN-002', 'name' => 'Kobelco Crawler', 'daily_rate' => 6500000, 'max_load_ton' => 50]);
        Operator::create(['name' => 'Budi Santoso', 'phone' => '081234567890', 'license_no' => 'SIO-1001']);
        Operator::create(['name' => 'Agus Prasetyo', 'phone' => '081298765432', 'license_no' => 'SIO-1002']);
        Operator::create(['name' => 'Rudi Hartono', 'phone' => '082111222333', 'license_no' => 'SIO-1003']);
    }
}
