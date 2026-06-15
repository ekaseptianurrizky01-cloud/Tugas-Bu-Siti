<?php

namespace App\Http\Controllers;

use App\Models\McSchedule;
use App\Models\Service;
use Illuminate\Http\Request;

class McCalendarController extends Controller
{
    public function index()
    {
        // Ambil semua layanan MC yang aktif
        $mcServices = Service::where('type', 'MC')->where('is_active', true)->get();
        
        return view('mc.calendar', compact('mcServices'));
    }
    
    public function getEvents()
    {
        $schedules = McSchedule::all();
        
        $events = [];
        
        foreach ($schedules as $schedule) {
            $color = match($schedule->status) {
                'available' => '#3b82f6',
                'booked' => '#10b981',
                'full' => '#ef4444',
                default => '#6b7280'
            };
            
            $statusText = match($schedule->status) {
                'available' => 'Tersedia',
                'booked' => 'Terbooking',
                'full' => 'Penuh',
                default => 'Tidak tersedia'
            };
            
            $title = "{$statusText} ({$schedule->current_bookings}/{$schedule->max_bookings})";
            
            $events[] = [
                'title' => $title,
                'start' => $schedule->date->format('Y-m-d'),
                'backgroundColor' => $color,
                'borderColor' => $color,
                'allDay' => true,
                'extendedProps' => [
                    'status' => $schedule->status,
                    'current_bookings' => $schedule->current_bookings,
                    'max_bookings' => $schedule->max_bookings
                ]
            ];
        }
        
        return response()->json($events);
    }
}