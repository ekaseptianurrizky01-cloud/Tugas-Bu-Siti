<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    /**
     * Tampilkan halaman upload bukti pembayaran
     */
    public function show(Booking $booking)
    {
        // Cek apakah booking milik user yang login atau user adalah admin
        if ($booking->user_id != auth()->id() && auth()->user()->role != 'admin') {
            abort(403, 'Unauthorized access');
        }
        
        // Cek apakah booking sudah memiliki grand_total (termasuk ongkir)
        $totalPayment = $booking->grand_total ?? $booking->total_price;
        
        return view('payment.show', compact('booking', 'totalPayment'));
    }
    
    /**
     * Upload bukti pembayaran
     */
    public function uploadProof(Request $request, Booking $booking)
    {
        // Cek otorisasi
        if ($booking->user_id != auth()->id()) {
            abort(403);
        }
        
        // Validasi input
        $request->validate([
            'payment_method' => 'required|in:bank_transfer,ewallet,cod',
            'payment_proof' => 'required_if:payment_method,bank_transfer,ewallet|image|mimes:jpg,jpeg,png,pdf|max:2048',
        ], [
            'payment_proof.required_if' => 'Bukti pembayaran wajib diupload untuk metode Bank Transfer dan E-Wallet',
            'payment_proof.image' => 'File harus berupa gambar',
            'payment_proof.max' => 'Ukuran file maksimal 2MB',
            'payment_method.required' => 'Pilih metode pembayaran terlebih dahulu',
        ]);
        
        // Upload bukti pembayaran jika ada
        if ($request->hasFile('payment_proof')) {
            // Hapus file lama jika ada
            if ($booking->payment_proof && Storage::disk('public')->exists($booking->payment_proof)) {
                Storage::disk('public')->delete($booking->payment_proof);
            }
            
            $path = $request->file('payment_proof')->store('payment-proofs', 'public');
            $booking->payment_proof = $path;
        }
        
        // Update booking
        $booking->payment_method = $request->payment_method;
        $booking->payment_status = 'pending_verification';
        $booking->save();
        
        // Redirect ke halaman pesanan saya
        return redirect()->route('booking.my-bookings')->with('success', 'Bukti pembayaran berhasil diupload! Admin akan segera memverifikasi pembayaran Anda.');
    }
    
    /**
     * Generate invoice PDF
     */
    public function invoice(Booking $booking)
    {
        // Cek otorisasi
        if ($booking->user_id != auth()->id() && auth()->user()->role != 'admin') {
            abort(403);
        }
        
        $totalPayment = $booking->grand_total ?? $booking->total_price;
        
        return view('payment.invoice', compact('booking', 'totalPayment'));
    }
}