@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('content')
<div class="fade-in">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 mb-1">Pesanan Saya</h1>
            <p class="text-gray-500">Lihat status pesanan dan lacak pengiriman</p>
        </div>
        <a href="{{ route('booking.index') }}" class="btn-premium text-white px-5 py-2.5 rounded-xl flex items-center gap-2">
            <i class="fas fa-plus-circle"></i>
            Booking Baru
        </a>
    </div>
    
    @if($bookings->count() > 0)
        <div class="space-y-6">
            @foreach($bookings as $booking)
            <div class="bg-white rounded-2xl shadow-sm hover:shadow-md transition overflow-hidden">
                <!-- Header -->
                <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 flex flex-wrap justify-between items-center gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center
                            @if($booking->service->type == 'Parcel') bg-green-100
                            @else bg-purple-100
                            @endif">
                            <i class="fas 
                                @if($booking->service->type == 'Parcel') fa-gift text-green-600
                                @else fa-box-open text-purple-600
                                @endif text-xl"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Booking #{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</p>
                            <p class="font-semibold text-gray-800">{{ $booking->service->name }}</p>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            @if($booking->status == 'pending') bg-yellow-100 text-yellow-700
                            @elseif($booking->status == 'confirmed') bg-blue-100 text-blue-700
                            @elseif($booking->status == 'processing') bg-indigo-100 text-indigo-700
                            @elseif($booking->status == 'completed') bg-green-100 text-green-700
                            @else bg-red-100 text-red-700
                            @endif">
                            <i class="fas 
                                @if($booking->status == 'pending') fa-clock
                                @elseif($booking->status == 'confirmed') fa-check-circle
                                @elseif($booking->status == 'processing') fa-spinner
                                @elseif($booking->status == 'completed') fa-star
                                @else fa-times-circle
                                @endif mr-1"></i>
                            {{ ucfirst($booking->status) }}
                        </span>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            @if($booking->payment_status == 'paid') bg-green-100 text-green-700
                            @elseif($booking->payment_status == 'pending_verification') bg-yellow-100 text-yellow-700
                            @else bg-red-100 text-red-700
                            @endif">
                            <i class="fas 
                                @if($booking->payment_status == 'paid') fa-check-double
                                @elseif($booking->payment_status == 'pending_verification') fa-spinner
                                @else fa-credit-card
                                @endif mr-1"></i>
                            {{ str_replace('_', ' ', ucfirst($booking->payment_status)) }}
                        </span>
                    </div>
                </div>
                
                <!-- Body -->
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Left: Order Info -->
                        <div>
                            <h4 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                                <i class="fas fa-receipt text-blue-500"></i>
                                Detail Pesanan
                            </h4>
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Tanggal Booking:</span>
                                    <span class="font-medium">{{ \Carbon\Carbon::parse($booking->booking_date)->format('d F Y') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Jumlah:</span>
                                    <span class="font-medium">{{ $booking->quantity }} item</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Total Harga:</span>
                                    <span class="font-bold text-blue-600">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                                </div>
                                @if($booking->special_requests)
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Catatan:</span>
                                    <span class="font-medium">{{ $booking->special_requests }}</span>
                                </div>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Right: Tracking Info -->
                        <div>
                            <h4 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                                <i class="fas fa-truck text-blue-500"></i>
                                Status Pengiriman
                            </h4>
                            
                            @if($booking->service->type != 'MC')
                                <div class="mb-4">
                                    <div class="flex justify-between text-xs text-gray-500 mb-1">
                                        <span>Menunggu</span>
                                        <span>Diproses</span>
                                        <span>Packing</span>
                                        <span>Dikirim</span>
                                        <span>Selesai</span>
                                    </div>
                                    <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                                        <div class="h-full bg-gradient-to-r from-blue-500 to-purple-500 rounded-full transition-all duration-500" 
                                             style="width: {{ $booking->delivery_progress }}%"></div>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1">
                                        Status: {!! $booking->delivery_status_badge !!}
                                    </p>
                                </div>
                                
                                @if($booking->delivery_status != 'pending')
                                <div class="bg-gray-50 rounded-xl p-3 space-y-2">
                                    @if($booking->courier)
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-500">Kurir:</span>
                                        <span class="font-medium">{{ $booking->courier }}</span>
                                    </div>
                                    @endif
                                    @if($booking->tracking_number)
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-500">No. Resi:</span>
                                        <span class="font-mono font-medium text-blue-600">{{ $booking->tracking_number }}</span>
                                    </div>
                                    @endif
                                    @if($booking->estimated_delivery)
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-500">Estimasi Tiba:</span>
                                        <span class="font-medium">{{ \Carbon\Carbon::parse($booking->estimated_delivery)->format('d F Y') }}</span>
                                    </div>
                                    @endif
                                    @if($booking->delivery_note)
                                    <div class="text-sm">
                                        <span class="text-gray-500">Catatan:</span>
                                        <p class="text-gray-600 mt-1">{{ $booking->delivery_note }}</p>
                                    </div>
                                    @endif
                                </div>
                                @else
                                <div class="bg-yellow-50 rounded-xl p-3 text-center">
                                    <i class="fas fa-clock text-yellow-500 text-2xl mb-2"></i>
                                    <p class="text-sm text-yellow-700">Pesanan sedang diproses</p>
                                    <p class="text-xs text-yellow-600 mt-1">Nomor resi akan muncul setelah pesanan dikirim</p>
                                </div>
                                @endif
                            @else
                                <div class="bg-blue-50 rounded-xl p-3 text-center">
                                    <i class="fas fa-microphone-alt text-blue-500 text-2xl mb-2"></i>
                                    <p class="text-sm text-blue-700">Layanan MC (Tatap Muka)</p>
                                    <p class="text-xs text-blue-600 mt-1">Booking untuk MC profesional akan dikonfirmasi oleh admin</p>
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="flex gap-3 mt-6 pt-4 border-t border-gray-100 flex-wrap">
                        @if($booking->payment_status == 'unpaid')
                            <a href="{{ route('payment.show', $booking) }}" 
                               class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-xl text-sm font-medium transition">
                                <i class="fas fa-credit-card mr-2"></i>Bayar Sekarang
                            </a>
                        @endif
                        
                        @if($booking->payment_status == 'paid' || $booking->status == 'completed')
                            <a href="{{ route('payment.invoice', $booking) }}" 
                               class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-xl text-sm font-medium transition">
                                <i class="fas fa-download mr-2"></i>Download Invoice
                            </a>
                        @endif
                        
                        @if($booking->tracking_number && $booking->courier)
                            <button onclick="trackPackage('{{ $booking->tracking_number }}', '{{ $booking->courier }}')" 
                                    class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded-xl text-sm font-medium transition">
                                <i class="fas fa-map-marker-alt mr-2"></i>Lacak Paket
                            </button>
                        @endif
                        
                        <!-- Tombol Request Cancel -->
                        @if(in_array($booking->status, ['pending', 'confirmed', 'processing']) && !$booking->cancel_requested)
                            <button onclick="openCancelModal({{ $booking->id }}, '{{ $booking->service->name }}')" 
                                    class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl text-sm font-medium transition">
                                <i class="fas fa-times-circle mr-2"></i>Ajukan Pembatalan
                            </button>
                        @endif
                        
                        <!-- Status Cancel Request -->
                        @if($booking->cancel_requested)
                            <div class="bg-yellow-50 border border-yellow-200 rounded-xl px-4 py-2 text-sm text-yellow-700">
                                <i class="fas fa-clock mr-2"></i>
                                Permintaan pembatalan sedang diproses admin
                            </div>
                        @endif
                        
                        @if($booking->status == 'cancelled')
                            <div class="bg-red-50 border border-red-200 rounded-xl px-4 py-2 text-sm text-red-700">
                                <i class="fas fa-check-circle mr-2"></i>
                                Pesanan telah dibatalkan
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-16">
            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-shopping-bag text-4xl text-gray-400"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-600 mb-2">Belum ada pesanan</h3>
            <p class="text-gray-500 mb-6">Yuk booking parcel atau bucket sekarang!</p>
            <a href="{{ route('booking.index') }}" class="btn-premium text-white px-6 py-3 rounded-xl inline-flex items-center gap-2">
                <i class="fas fa-shopping-cart"></i>
                Mulai Belanja
            </a>
        </div>
    @endif
</div>

<!-- Modal Request Cancel -->
<div id="cancelModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-times-circle text-red-500"></i>
                    Ajukan Pembatalan
                </h3>
                <button onclick="closeCancelModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <form id="cancelForm" method="POST">
                @csrf
                <input type="hidden" name="booking_id" id="cancelBookingId">
                
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Alasan Pembatalan <span class="text-red-500">*</span>
                    </label>
                    <textarea name="cancel_reason" rows="4" class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:border-red-500 focus:outline-none" 
                              placeholder="Jelaskan alasan Anda ingin membatalkan pesanan ini..." required></textarea>
                    <p class="text-xs text-gray-400 mt-1">Minimal 10 karakter</p>
                </div>
                
                <div class="bg-yellow-50 rounded-xl p-3 mb-4">
                    <p class="text-sm text-yellow-800">
                        <i class="fas fa-info-circle mr-2"></i>
                        Permintaan pembatalan akan diproses oleh admin. Anda akan mendapatkan notifikasi setelah admin mengkonfirmasi.
                    </p>
                </div>
                
                <div class="flex gap-3">
                    <button type="submit" class="flex-1 bg-red-500 hover:bg-red-600 text-white py-3 rounded-xl font-semibold transition">
                        <i class="fas fa-paper-plane mr-2"></i>Ajukan
                    </button>
                    <button type="button" onclick="closeCancelModal()" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 py-3 rounded-xl font-semibold transition">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openCancelModal(bookingId, serviceName) {
    document.getElementById('cancelBookingId').value = bookingId;
    document.getElementById('cancelForm').action = `/booking/${bookingId}/request-cancel`;
    document.getElementById('cancelModal').classList.remove('hidden');
    document.getElementById('cancelModal').classList.add('flex');
}

function closeCancelModal() {
    document.getElementById('cancelModal').classList.add('hidden');
    document.getElementById('cancelModal').classList.remove('flex');
    document.getElementById('cancelForm').reset();
}

function trackPackage(trackingNumber, courier) {
    let trackingUrl = '';
    const courierLower = courier.toLowerCase();
    
    if (courierLower.includes('jne')) {
        trackingUrl = `https://tracking.jne.co.id/tracking/${trackingNumber}`;
    } else if (courierLower.includes('jnt')) {
        trackingUrl = `https://jet.co.id/tracking/${trackingNumber}`;
    } else if (courierLower.includes('sicepat')) {
        trackingUrl = `https://sicepat.com/tracking/${trackingNumber}`;
    } else if (courierLower.includes('anteraja')) {
        trackingUrl = `https://anteraja.id/tracking/${trackingNumber}`;
    } else {
        trackingUrl = `https://www.google.com/search?q=tracking+${courier}+${trackingNumber}`;
    }
    
    window.open(trackingUrl, '_blank');
}
</script>
@endsection