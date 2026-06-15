<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Booking;
use App\Models\McSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    /**
     * Tampilkan halaman booking (Parcel & Bucket saja)
     */
    public function index()
    {
        $services = Service::where('is_active', true)
            ->whereIn('type', ['Parcel', 'Bucket'])
            ->get();
            
        $groupedServices = [
            'Parcel' => $services->where('type', 'Parcel'),
            'Bucket' => $services->where('type', 'Bucket'),
        ];
        
        return view('booking.index', compact('groupedServices'));
    }
    
    /**
     * Tampilkan form booking untuk service tertentu
     */
    public function create(Service $service)
    {
        if (!in_array($service->type, ['Parcel', 'Bucket'])) {
            abort(404, 'Layanan tidak tersedia.');
        }
        
        return view('booking.create', compact('service'));
    }
    
    /**
     * Simpan booking Parcel/Bucket
     */
    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'booking_date' => 'required|date|after_or_equal:today',
            'quantity' => 'required|integer|min:1',
            'special_requests' => 'nullable|string',
        ]);
        
        $service = Service::findOrFail($request->service_id);
        $totalPrice = $service->price * $request->quantity;
        
        $booking = Booking::create([
            'user_id' => Auth::id(),
            'service_id' => $request->service_id,
            'booking_date' => $request->booking_date,
            'quantity' => $request->quantity,
            'special_requests' => $request->special_requests,
            'total_price' => $totalPrice,
            'grand_total' => $totalPrice,
            'status' => 'pending',
            'payment_status' => 'unpaid',
        ]);
        
        return redirect()->route('checkout.show', $booking)->with('success', 'Silakan lengkapi alamat dan pilih metode pembayaran.');
    }
    
    /**
     * Simpan booking MC dari kalender
     */
    public function storeMcBooking(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'booking_date' => 'required|date',
            'quantity' => 'required|integer|min:1',
            'special_requests' => 'nullable|string',
        ]);
        
        $service = Service::findOrFail($request->service_id);
        $totalPrice = $service->price * $request->quantity;
        
        // Cek ketersediaan schedule
        $schedule = McSchedule::where('date', $request->booking_date)->first();
        
        if (!$schedule) {
            $schedule = McSchedule::create([
                'date' => $request->booking_date,
                'status' => 'available',
                'max_bookings' => 5,
                'current_bookings' => 0
            ]);
        }
        
        if ($schedule->current_bookings >= $schedule->max_bookings) {
            return back()->with('error', 'Maaf, tanggal tersebut sudah penuh.');
        }
        
        $booking = Booking::create([
            'user_id' => Auth::id(),
            'service_id' => $request->service_id,
            'booking_date' => $request->booking_date,
            'quantity' => $request->quantity,
            'special_requests' => $request->special_requests,
            'total_price' => $totalPrice,
            'grand_total' => $totalPrice,
            'status' => 'pending',
            'payment_status' => 'unpaid',
        ]);
        
        // Update schedule
        $schedule->increment('current_bookings');
        if ($schedule->current_bookings >= $schedule->max_bookings) {
            $schedule->update(['status' => 'full']);
        } else {
            $schedule->update(['status' => 'booked']);
        }
        
        return redirect()->route('booking.my-bookings')->with('success', 'Booking MC berhasil! Silakan lanjutkan ke pembayaran.');
    }
    
    /**
     * Tampilkan daftar booking milik customer
     */
    public function myBookings()
    {
        $bookings = Booking::with('service')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('booking.my-bookings', compact('bookings'));
    }
    
    /**
     * Request cancel booking dari customer
     */
    public function requestCancel(Request $request, Booking $booking)
    {
        // Cek apakah booking milik user yang login
        if ($booking->user_id != Auth::id()) {
            return back()->with('error', 'Anda tidak memiliki akses ke booking ini.');
        }
        
        // Hanya booking yang statusnya pending, confirmed, atau processing yang bisa request cancel
        if (!in_array($booking->status, ['pending', 'confirmed', 'processing'])) {
            return back()->with('error', 'Booking tidak dapat dibatalkan karena sudah dalam proses pengiriman.');
        }
        
        // Cek apakah sudah pernah request cancel
        if ($booking->cancel_requested) {
            return back()->with('error', 'Permintaan pembatalan sudah diajukan. Mohon tunggu konfirmasi admin.');
        }
        
        $request->validate([
            'cancel_reason' => 'required|string|min:10|max:500',
        ], [
            'cancel_reason.required' => 'Alasan pembatalan wajib diisi.',
            'cancel_reason.min' => 'Alasan pembatalan minimal 10 karakter.',
            'cancel_reason.max' => 'Alasan pembatalan maksimal 500 karakter.',
        ]);
        
        // Update booking dengan permintaan cancel
        $booking->update([
            'cancel_requested' => true,
            'cancel_reason' => $request->cancel_reason,
            'cancel_requested_at' => now(),
        ]);
        
        return back()->with('success', 'Permintaan pembatalan berhasil diajukan. Admin akan segera memproses.');
    }
    
    /**
     * Cancel booking langsung (tanpa persetujuan admin)
     * Hanya untuk booking yang belum dibayar
     */
    public function cancel(Booking $booking)
    {
        if ($booking->user_id != Auth::id()) {
            abort(403);
        }
        
        if ($booking->status == 'pending' && $booking->payment_status == 'unpaid') {
            $booking->update([
                'status' => 'cancelled', 
                'payment_status' => 'failed',
                'cancelled_at' => now(),
                'cancelled_by' => 'customer'
            ]);
            return back()->with('success', 'Booking berhasil dibatalkan.');
        }
        
        return back()->with('error', 'Booking tidak dapat dibatalkan langsung. Silakan ajukan permintaan pembatalan.');
    }
}