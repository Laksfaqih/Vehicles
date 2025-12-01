<?php

namespace Database\Seeders;

use App\Models\Driver;
use Illuminate\Database\Seeder;

class DriverSeeder extends Seeder
{
    public function run(): void
    {
        $drivers = [
            [
                'name' => 'Budi Santoso',
                'license_number' => 'SIM-001-2020',
                'phone' => '081234567801',
                'email' => 'budi.driver@gmail.com',
                'address' => 'Jakarta Selatan',
                'status' => 'available',
            ],
            [
                'name' => 'Ahmad Yani',
                'license_number' => 'SIM-002-2020',
                'phone' => '081234567802',
                'email' => 'ahmad.driver@gmail.com',
                'address' => 'Jakarta Timur',
                'status' => 'available',
            ],
            [
                'name' => 'Rizky Pratama',
                'license_number' => 'SIM-003-2021',
                'phone' => '081234567803',
                'email' => 'rizky.driver@gmail.com',
                'address' => 'Jakarta Barat',
                'status' => 'available',
            ],
            [
                'name' => 'Dedi Kurniawan',
                'license_number' => 'SIM-004-2021',
                'phone' => '081234567804',
                'email' => 'dedi.driver@gmail.com',
                'address' => 'Tangerang',
                'status' => 'available',
            ],
            [
                'name' => 'Eko Wijaya',
                'license_number' => 'SIM-005-2022',
                'phone' => '081234567805',
                'email' => 'eko.driver@gmail.com',
                'address' => 'Bekasi',
                'status' => 'available',
            ],
            [
                'name' => 'Hendra Gunawan',
                'license_number' => 'SIM-006-2022',
                'phone' => '081234567806',
                'email' => 'hendra.driver@gmail.com',
                'address' => 'Jakarta Utara',
                'status' => 'available',
            ],
            [
                'name' => 'Agus Setiawan',
                'license_number' => 'SIM-007-2023',
                'phone' => '081234567807',
                'email' => 'agus.driver@gmail.com',
                'address' => 'Depok',
                'status' => 'available',
            ],
            [
                'name' => 'Wawan Suryanto',
                'license_number' => 'SIM-008-2023',
                'phone' => '081234567808',
                'email' => 'wawan.driver@gmail.com',
                'address' => 'Bogor',
                'status' => 'off_duty', // sedang libur
            ],
        ];

        foreach ($drivers as $driver) {
            Driver::create($driver);
        }
    }
}
