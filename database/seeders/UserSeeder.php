<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin - menggunakan updateOrCreate untuk menghindari duplikasi
        User::updateOrCreate(
            ['email' => 'admin@mcbooking.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'phone' => '081234567890',
                'address' => 'Jakarta, Indonesia'
            ]
        );
        
        // Customer Demo
        User::updateOrCreate(
            ['email' => 'customer@example.com'],
            [
                'name' => 'Customer Demo',
                'password' => Hash::make('password123'),
                'role' => 'customer',
                'phone' => '089876543210',
                'address' => 'Bandung, Indonesia'
            ]
        );
        
        // Customer Tambahan
        User::updateOrCreate(
            ['email' => 'budi@example.com'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password123'),
                'role' => 'customer',
            ]
        );
        
        $this->command->info('✅ Users seeded successfully!');
        $this->command->info('👑 Admin: admin@mcbooking.com | admin123');
        $this->command->info('👤 Customer: customer@example.com | password123');
    }
}