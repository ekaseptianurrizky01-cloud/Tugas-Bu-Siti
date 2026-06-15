<?php

namespace Database\Seeders;

use App\Models\ShippingZone;
use Illuminate\Database\Seeder;

class ShippingZoneSeeder extends Seeder
{
    public function run(): void
    {
        ShippingZone::truncate();
        
        $zones = [
            ['zone_name' => 'Default', 'city' => null, 'province' => null, 'postal_code' => null, 'cost' => 20000, 'estimation' => '3-5 hari', 'is_active' => true],
            ['zone_name' => 'Jabodetabek', 'city' => 'Jakarta', 'province' => 'DKI Jakarta', 'postal_code' => null, 'cost' => 15000, 'estimation' => '1-2 hari', 'is_active' => true],
            ['zone_name' => 'Bodetabek', 'city' => 'Bogor', 'province' => 'Jawa Barat', 'postal_code' => null, 'cost' => 20000, 'estimation' => '2-3 hari', 'is_active' => true],
            ['zone_name' => 'Bandung', 'city' => 'Bandung', 'province' => 'Jawa Barat', 'postal_code' => null, 'cost' => 25000, 'estimation' => '2-3 hari', 'is_active' => true],
            ['zone_name' => 'Semarang', 'city' => 'Semarang', 'province' => 'Jawa Tengah', 'postal_code' => null, 'cost' => 30000, 'estimation' => '3-4 hari', 'is_active' => true],
            ['zone_name' => 'Surabaya', 'city' => 'Surabaya', 'province' => 'Jawa Timur', 'postal_code' => null, 'cost' => 35000, 'estimation' => '3-5 hari', 'is_active' => true],
            ['zone_name' => 'Yogyakarta', 'city' => 'Yogyakarta', 'province' => 'DI Yogyakarta', 'postal_code' => null, 'cost' => 30000, 'estimation' => '3-4 hari', 'is_active' => true],
            ['zone_name' => 'Medan', 'city' => 'Medan', 'province' => 'Sumatera Utara', 'postal_code' => null, 'cost' => 50000, 'estimation' => '5-7 hari', 'is_active' => true],
            ['zone_name' => 'Bali', 'city' => 'Denpasar', 'province' => 'Bali', 'postal_code' => null, 'cost' => 45000, 'estimation' => '4-6 hari', 'is_active' => true],
            ['zone_name' => 'Makassar', 'city' => 'Makassar', 'province' => 'Sulawesi Selatan', 'postal_code' => null, 'cost' => 60000, 'estimation' => '6-8 hari', 'is_active' => true],
            ['zone_name' => 'Papua', 'city' => 'Jayapura', 'province' => 'Papua', 'postal_code' => null, 'cost' => 100000, 'estimation' => '7-10 hari', 'is_active' => true],
        ];
        
        foreach ($zones as $zone) {
            ShippingZone::create($zone);
        }
        
        $this->command->info('✅ Shipping zones seeded successfully!');
    }
}