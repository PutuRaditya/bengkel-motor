<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vehicle;
use App\Models\Part;
use App\Models\ServiceOrder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create sample vehicles
        Vehicle::create([
            'customer_name' => 'Budi Santoso',
            'customer_phone' => '081234567890',
            'customer_email' => 'budi@example.com',
            'license_plate' => 'B 1234 XYZ',
            'brand' => 'Honda',
            'model' => 'CB150R',
            'year' => 2022,
            'engine_number' => 'JF12E1234567',
            'chassis_number' => 'JF12E1234567',
            'notes' => 'Motor sering dipakai harian'
        ]);

        Vehicle::create([
            'customer_name' => 'Siti Nurhaliza',
            'customer_phone' => '082345678901',
            'customer_email' => 'siti@example.com',
            'license_plate' => 'B 2345 ABC',
            'brand' => 'Yamaha',
            'model' => 'YZF-R15',
            'year' => 2023,
            'engine_number' => 'JYARN1234567',
            'chassis_number' => 'JYARN1234567',
            'notes' => 'Motor baru'
        ]);

        Vehicle::create([
            'customer_name' => 'Ahmad Wijaya',
            'customer_phone' => '083456789012',
            'customer_email' => 'ahmad@example.com',
            'license_plate' => 'B 3456 DEF',
            'brand' => 'Suzuki',
            'model' => 'GSX-R150',
            'year' => 2021,
            'engine_number' => 'JS1GR1234567',
            'chassis_number' => 'JS1GR1234567',
        ]);

        // Create sample parts
        Part::create([
            'sku' => 'OIL-001',
            'name' => 'Oli Motor 4T SAE 10W-30',
            'description' => 'Oli mesin berkualitas untuk motor 4 tak',
            'price' => 45000,
            'quantity' => 15,
            'supplier' => 'PT Lubricant Jaya',
            'reorder_level' => 5
        ]);

        Part::create([
            'sku' => 'FLT-001',
            'name' => 'Filter Udara',
            'description' => 'Filter udara standar motor',
            'price' => 35000,
            'quantity' => 8,
            'supplier' => 'PT Motor Parts',
            'reorder_level' => 3
        ]);

        Part::create([
            'sku' => 'FLT-002',
            'name' => 'Filter Oli',
            'description' => 'Filter oli mesin',
            'price' => 25000,
            'quantity' => 12,
            'supplier' => 'PT Motor Parts',
            'reorder_level' => 5
        ]);

        Part::create([
            'sku' => 'BSP-001',
            'name' => 'Bearing Roda Depan',
            'description' => 'Bearing roda depan standar',
            'price' => 120000,
            'quantity' => 4,
            'supplier' => 'PT Bearing Indonesia',
            'reorder_level' => 2
        ]);

        Part::create([
            'sku' => 'PAD-001',
            'name' => 'Kampas Rem Depan',
            'description' => 'Kampas rem depan kualitas tinggi',
            'price' => 85000,
            'quantity' => 6,
            'supplier' => 'PT Brake Parts',
            'reorder_level' => 3
        ]);

        // Create sample service orders
        ServiceOrder::create([
            'vehicle_id' => 1,
            'status' => 'completed',
            'work_description' => 'Servis rutin: ganti oli, filter udara, filter oli',
            'estimated_cost' => 150000,
            'actual_cost' => 145000,
            'started_at' => now()->subDays(10),
            'completed_at' => now()->subDays(9),
        ]);

        ServiceOrder::create([
            'vehicle_id' => 2,
            'status' => 'in_progress',
            'work_description' => 'Perbaikan gear motor yang sering ngos-ngosan, periksa kompressor',
            'estimated_cost' => 250000,
            'actual_cost' => null,
            'started_at' => now()->subDays(2),
            'completed_at' => null,
        ]);

        ServiceOrder::create([
            'vehicle_id' => 3,
            'status' => 'pending',
            'work_description' => 'Service besar: ganti minyak, kampas rem depan, bearing roda depan',
            'estimated_cost' => 350000,
            'actual_cost' => null,
            'started_at' => null,
            'completed_at' => null,
        ]);
    }
}
