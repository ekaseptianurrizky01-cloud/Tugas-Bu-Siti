<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use App\Models\McSchedule;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Dashboard
    public function dashboard()
    {
        $stats = [
            'total_bookings' => Booking::count(),
            'pending_payments' => Booking::where('payment_status', 'pending_verification')->count(),
            'total_customers' => User::where('role', 'customer')->count(),
            'total_revenue' => Booking::where('payment_status', 'paid')->sum('total_price'),
            'today_bookings' => Booking::whereDate('created_at', today())->count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
        ];
        
        $recentBookings = Booking::with(['user', 'service'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
            
        return view('admin.dashboard', compact('stats', 'recentBookings'));
    }
    
    // All Bookings
    public function allBookings()
    {
        $bookings = Booking::with(['user', 'service'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        return view('admin.bookings', compact('bookings'));
    }
    
    // Confirm Booking
    public function confirmBooking(Booking $booking)
    {
        $booking->update(['status' => 'confirmed']);
        return back()->with('success', 'Booking berhasil dikonfirmasi');
    }
    
    // Complete Booking
    public function completeBooking(Booking $booking)
    {
        $booking->update(['status' => 'completed']);
        return back()->with('success', 'Booking selesai');
    }
    
    // ============ CANCEL REQUESTS MANAGEMENT ============
    
    // Menampilkan semua permintaan pembatalan
    public function cancelRequests()
    {
        $cancelRequests = Booking::where('cancel_requested', true)
            ->where('status', '!=', 'cancelled')
            ->with(['user', 'service'])
            ->orderBy('cancel_requested_at', 'desc')
            ->paginate(20);
            
        return view('admin.cancel-requests', compact('cancelRequests'));
    }
    
    // Menyetujui permintaan pembatalan
    public function approveCancel(Booking $booking)
    {
        // Update MC schedule jika booking MC
        if ($booking->service->type == 'MC') {
            $schedule = McSchedule::where('date', $booking->booking_date)->first();
            if ($schedule) {
                $schedule->decrement('current_bookings');
                if ($schedule->current_bookings < $schedule->max_bookings) {
                    $status = $schedule->current_bookings > 0 ? 'booked' : 'available';
                    $schedule->update(['status' => $status]);
                }
            }
        }
        
        $booking->update([
            'status' => 'cancelled',
            'payment_status' => 'refunded',
            'cancelled_at' => now(),
            'cancelled_by' => 'admin',
            'cancel_requested' => false
        ]);
        
        return back()->with('success', 'Permintaan pembatalan disetujui. Pesanan telah dibatalkan.');
    }
    
    // Menolak permintaan pembatalan
    public function rejectCancel(Booking $booking)
    {
        $booking->update([
            'cancel_requested' => false,
            'cancel_reason' => null,
            'cancel_requested_at' => null,
        ]);
        
        return back()->with('success', 'Permintaan pembatalan ditolak. Pesanan akan tetap diproses.');
    }
    
    // ============ PAYMENTS MANAGEMENT ============
    
    public function payments()
    {
        $payments = Booking::where('payment_status', 'pending_verification')
            ->with(['user', 'service'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        return view('admin.payments', compact('payments'));
    }
    
    public function verifyPayment(Booking $booking)
    {
        $booking->update([
            'payment_status' => 'paid',
            'status' => 'confirmed'
        ]);
        
        return back()->with('success', 'Pembayaran diverifikasi');
    }
    
    public function rejectPayment(Booking $booking)
    {
        $booking->update([
            'payment_status' => 'failed',
            'status' => 'cancelled'
        ]);
        
        return back()->with('success', 'Pembayaran ditolak');
    }
    
    // ============ USERS MANAGEMENT ============
    
    public function users()
    {
        $users = User::orderBy('created_at', 'desc')->paginate(20);
        return view('admin.users', compact('users'));
    }
    
    public function changeRole(User $user, Request $request)
    {
        $request->validate(['role' => 'required|in:admin,customer']);
        $user->update(['role' => $request->role]);
        return back()->with('success', 'Role user berhasil diubah');
    }
    
    public function deleteUser(User $user)
    {
        if ($user->id == auth()->id()) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri');
        }
        $user->delete();
        return back()->with('success', 'User berhasil dihapus');
    }
    
    // ============ SCHEDULES MANAGEMENT ============
    
    public function schedules()
    {
        $schedules = McSchedule::orderBy('date', 'desc')->paginate(30);
        return view('admin.schedules', compact('schedules'));
    }
    
    public function updateSchedule(McSchedule $schedule, Request $request)
    {
        $request->validate([
            'status' => 'required|in:available,booked,full',
            'max_bookings' => 'required|integer|min:1|max:10'
        ]);
        
        $schedule->update($request->only(['status', 'max_bookings']));
        return back()->with('success', 'Jadwal berhasil diupdate');
    }
    
    // ============ DELIVERY MANAGEMENT ============
    
    public function updateDelivery(Request $request, Booking $booking)
    {
        $request->validate([
            'delivery_status' => 'required|in:pending,processing,packing,shipping,delivered,cancelled',
            'courier' => 'nullable|string|max:100',
            'tracking_number' => 'nullable|string|max:50',
            'estimated_delivery' => 'nullable|date',
            'delivery_note' => 'nullable|string',
        ]);
        
        $data = $request->only(['delivery_status', 'courier', 'tracking_number', 'delivery_note']);
        
        if ($request->estimated_delivery) {
            $data['estimated_delivery'] = $request->estimated_delivery;
        }
        
        if ($request->delivery_status == 'shipping' && !$booking->shipped_date) {
            $data['shipped_date'] = now();
        }
        
        if ($request->delivery_status == 'delivered' && !$booking->delivered_date) {
            $data['delivered_date'] = now();
            $data['delivery_status'] = 'delivered';
            $booking->update(['status' => 'completed']);
        }
        
        $booking->update($data);
        
        return back()->with('success', 'Status pengiriman berhasil diupdate');
    }
}