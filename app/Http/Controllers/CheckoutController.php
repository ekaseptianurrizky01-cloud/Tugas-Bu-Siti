<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\ShippingZone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function show(Booking $booking)
    {
        if ($booking->user_id != Auth::id()) {
            abort(403);
        }
        
        $user = Auth::user();
        
        // Dapatkan ongkir berdasarkan alamat user
        $shipping = ShippingZone::getShippingCost($user->city, $user->province, $user->postal_code);
        
        // Daftar kurir
        $couriers = [
            'jne' => ['name' => 'JNE', 'services' => ['REG' => 'Reguler', 'YES' => 'YES (Yakin Esok)', 'OKE' => 'OKE']],
            'jnt' => ['name' => 'J&T Express', 'services' => ['REG' => 'Reguler', 'EZ' => 'EZ (Ekonomi)', 'ONS' => 'ONS (One Night Service)']],
            'sicepat' => ['name' => 'SiCepat', 'services' => ['REG' => 'Reguler', 'BEST' => 'BEST', 'GOKIL' => 'Gokil Kilat']],
            'anteraja' => ['name' => 'AnterAja', 'services' => ['REG' => 'Reguler', 'SAME' => 'Same Day']],
        ];
        
        return view('checkout.show', compact('booking', 'user', 'shipping', 'couriers'));
    }
    
    public function process(Request $request, Booking $booking)
    {
        if ($booking->user_id != Auth::id()) {
            abort(403);
        }
        
        $request->validate([
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'postal_code' => 'required|string|max:10',
            'phone' => 'required|string|max:20',
            'payment_method' => 'required|in:bank_transfer,ewallet,cod',
            'courier' => 'required|string',
            'shipping_service' => 'required|string',
            'shipping_cost' => 'required|numeric|min:0',
        ]);
        
        // Update alamat user
        $user = Auth::user();
        $user->update([
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'province' => $request->province,
            'postal_code' => $request->postal_code,
        ]);
        
        // Hitung grand total
        $grandTotal = $booking->total_price + $request->shipping_cost;
        
        // Update booking
        $booking->update([
            'payment_method' => $request->payment_method,
            'shipping_courier' => $request->courier,
            'shipping_service' => $request->shipping_service,
            'shipping_cost' => $request->shipping_cost,
            'grand_total' => $grandTotal,
        ]);
        
        if ($request->payment_method == 'cod') {
            $booking->update(['payment_status' => 'pending_verification', 'status' => 'confirmed']);
            return redirect()->route('booking.my-bookings')->with('success', 'Pesanan berhasil! Biaya pengiriman: Rp ' . number_format($request->shipping_cost, 0, ',', '.'));
        }
        
        return redirect()->route('payment.show', $booking)->with('success', 'Silakan upload bukti pembayaran. Total termasuk ongkir: Rp ' . number_format($grandTotal, 0, ',', '.'));
    }
    
    // API untuk hitung ongkir berdasarkan kota
    public function calculateShipping(Request $request)
    {
        $city = $request->city;
        $province = $request->province;
        $postalCode = $request->postal_code;
        
        $shipping = ShippingZone::getShippingCost($city, $province, $postalCode);
        
        return response()->json([
            'success' => true,
            'cost' => $shipping['cost'],
            'estimation' => $shipping['estimation'],
            'zone' => $shipping['zone']
        ]);
    }
}