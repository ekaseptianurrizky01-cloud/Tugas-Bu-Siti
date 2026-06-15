<?php

namespace Database\Seeders;

use App\Models\McSchedule;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class McScheduleSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus data lama
        McSchedule::truncate();
        
        // Buat schedule untuk 30 hari ke depan
        for ($i = 0; $i < 30; $i++) {
            $date = Carbon::now()->addDays($i);
            
            if ($i % 5 == 0) {
                $status = 'full';
                $current = 5;
            } elseif ($i % 3 == 0) {
                $status = 'booked';
                $current = rand(2, 4);
            } else {
                $status = 'available';
                $current = 0;
            }
            
            McSchedule::updateOrCreate(
                ['date' => $date->format('Y-m-d')],
                [
                    'status' => $status,
                    'max_bookings' => 5,
                    'current_bookings' => $current,
                ]
            );
        }
        
        $this->command->info('✅ ' . McSchedule::count() . ' schedules created!');
    }
}