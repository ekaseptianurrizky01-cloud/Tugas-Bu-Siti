<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            // MC Services
            [
                'name' => 'MC Professional',
                'type' => 'MC',
                'description' => 'MC profesional untuk acara formal & non-formal dengan pengalaman 5+ tahun',
                'price' => 1500000,
                'is_active' => true
            ],
            [
                'name' => 'MC Premium',
                'type' => 'MC',
                'description' => 'MC premium dengan kemampuan bilingual dan pengalaman luas di acara besar',
                'price' => 2500000,
                'is_active' => true
            ],
            [
                'name' => 'MC Executive',
                'type' => 'MC',
                'description' => 'MC eksekutif untuk acara corporate dan kenegaraan',
                'price' => 3500000,
                'is_active' => true
            ],
            
            // Parcel Services
            [
                'name' => 'Parcel Lebaran',
                'type' => 'Parcel',
                'description' => 'Parcel spesial lebaran berisi kue kering, sirup, dan bingkisan eksklusif',
                'price' => 350000,
                'is_active' => true
            ],
            [
                'name' => 'Parcel Ultah',
                'type' => 'Parcel',
                'description' => 'Parcel untuk ulang tahun berisi snack, coklat, dan hadiah spesial',
                'price' => 250000,
                'is_active' => true
            ],
            [
                'name' => 'Parcel Wedding',
                'type' => 'Parcel',
                'description' => 'Parcel spesial pernikahan untuk tamu undangan',
                'price' => 500000,
                'is_active' => true
            ],
            [
                'name' => 'Parcel Baby',
                'type' => 'Parcel',
                'description' => 'Parcel untuk kelahiran bayi dengan perlengkapan baby',
                'price' => 300000,
                'is_active' => true
            ],
            
            // Bucket Services
            [
                'name' => 'Bucket Snack',
                'type' => 'Bucket',
                'description' => 'Bucket berisi aneka snack dan camilan favorit',
                'price' => 150000,
                'is_active' => true
            ],
            [
                'name' => 'Bucket Flower',
                'type' => 'Bucket',
                'description' => 'Bucket bunga segar dengan rangkaian cantik',
                'price' => 200000,
                'is_active' => true
            ],
            [
                'name' => 'Bucket Combination',
                'type' => 'Bucket',
                'description' => 'Kombinasi snack & bunga dalam satu bucket',
                'price' => 300000,
                'is_active' => true
            ],
            [
                'name' => 'Bucket Premium',
                'type' => 'Bucket',
                'description' => 'Bucket mewah untuk berbagai acara spesial',
                'price' => 450000,
                'is_active' => true
            ],
        ];
        
        foreach ($services as $service) {
            Service::updateOrCreate(
                ['name' => $service['name']],
                $service
            );
        }
        
        $this->command->info('✅ Services seeded successfully!');
        $this->command->info('📦 Total ' . count($services) . ' services added.');
    }
}