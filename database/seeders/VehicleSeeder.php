<?php

namespace Database\Seeders;

use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    public function run(): void
    {
        $vehicles = [
            // Passenger Vehicles - Company Owned
            [
                'name' => 'Toyota Innova Reborn',
                'license_plate' => 'B 1234 ABC',
                'type' => 'passenger',
                'ownership' => 'company',
                'brand' => 'Toyota',
                'model' => 'Innova Reborn',
                'year' => 2022,
                'capacity' => 7,
                'status' => 'available',
            ],
            [
                'name' => 'Toyota Avanza',
                'license_plate' => 'B 5678 DEF',
                'type' => 'passenger',
                'ownership' => 'company',
                'brand' => 'Toyota',
                'model' => 'Avanza',
                'year' => 2021,
                'capacity' => 7,
                'status' => 'available',
            ],
            [
                'name' => 'Toyota Fortuner',
                'license_plate' => 'B 9012 GHI',
                'type' => 'passenger',
                'ownership' => 'company',
                'brand' => 'Toyota',
                'model' => 'Fortuner',
                'year' => 2023,
                'capacity' => 7,
                'status' => 'available',
            ],
            [
                'name' => 'Mitsubishi Pajero Sport',
                'license_plate' => 'B 3456 JKL',
                'type' => 'passenger',
                'ownership' => 'company',
                'brand' => 'Mitsubishi',
                'model' => 'Pajero Sport',
                'year' => 2022,
                'capacity' => 7,
                'status' => 'available',
            ],
            
            // Passenger Vehicles - Rental
            [
                'name' => 'Honda Mobilio (Rental)',
                'license_plate' => 'B 7890 MNO',
                'type' => 'passenger',
                'ownership' => 'rental',
                'brand' => 'Honda',
                'model' => 'Mobilio',
                'year' => 2020,
                'capacity' => 7,
                'status' => 'available',
            ],
            
            // Cargo Vehicles - Company Owned
            [
                'name' => 'Mitsubishi L300 Pickup',
                'license_plate' => 'B 1111 PQR',
                'type' => 'cargo',
                'ownership' => 'company',
                'brand' => 'Mitsubishi',
                'model' => 'L300',
                'year' => 2021,
                'capacity' => 1000, // kg
                'status' => 'available',
            ],
            [
                'name' => 'Isuzu Elf',
                'license_plate' => 'B 2222 STU',
                'type' => 'cargo',
                'ownership' => 'company',
                'brand' => 'Isuzu',
                'model' => 'Elf',
                'year' => 2022,
                'capacity' => 3000, // kg
                'status' => 'available',
            ],
            [
                'name' => 'Hino Dutro',
                'license_plate' => 'B 3333 VWX',
                'type' => 'cargo',
                'ownership' => 'company',
                'brand' => 'Hino',
                'model' => 'Dutro',
                'year' => 2021,
                'capacity' => 4000, // kg
                'status' => 'available',
            ],
            
            // Cargo Vehicles - Rental
            [
                'name' => 'Daihatsu Gran Max Pickup (Rental)',
                'license_plate' => 'B 4444 YZA',
                'type' => 'cargo',
                'ownership' => 'rental',
                'brand' => 'Daihatsu',
                'model' => 'Gran Max',
                'year' => 2020,
                'capacity' => 800, // kg
                'status' => 'available',
            ],
            
            // One in maintenance
            [
                'name' => 'Toyota Hiace (Maintenance)',
                'license_plate' => 'B 5555 BCD',
                'type' => 'passenger',
                'ownership' => 'company',
                'brand' => 'Toyota',
                'model' => 'Hiace',
                'year' => 2019,
                'capacity' => 14,
                'status' => 'maintenance',
            ],
        ];

        foreach ($vehicles as $vehicle) {
            Vehicle::create($vehicle);
        }
    }
}
