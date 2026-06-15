@extends('layouts.app')

@section('title', 'Upload Bukti Pembayaran')

@section('content')
<div class="fade-in">
    <div class="max-w-3xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Upload Bukti Pembayaran</h1>
            <p class="text-gray-500">Lengkapi pembayaran untuk menyelesaikan pesanan</p>
            <div class="w-24 h-1 bg-gradient-to-r from-blue-500 to-purple-500 mx-auto mt-4 rounded-full"></div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Order Summary -->
            <div class="bg-white rounded-2xl shadow-sm p-5">
                <div class="flex items-center gap-3 mb-4 pb-3 border-b border-gray-100">
                    <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-500 rounded-xl flex items-center justify-center">
                        <i class="fas fa-receipt text-white"></i>
                    </div>
                    <h3 class="font-semibold text-gray-800">Detail Pesanan</h3>
                </div>
                
                <div class="space-y-3">
                    <div>
                        <p class="text-xs text-gray-400">ID Pesanan</p>
                        <p class="font-mono font-semibold text-gray-800">#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Layanan</p>
                        <p class="font-semibold text-gray-800">{{ $booking->service->name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Tanggal</p>
                        <p class="font-semibold text-gray-800">{{ \Carbon\Carbon::parse($booking->booking_date)->format('d F Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Jumlah</p>
                        <p class="font-semibold text-gray-800">{{ $booking->quantity }} item</p>
                    </div>
                    
                    @if($booking->shipping_cost > 0)
                    <div class="flex justify-between pt-2">
                        <span class="text-gray-600">Subtotal</span>
                        <span>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Ongkos Kirim</span>
                        <span>Rp {{ number_format($booking->shipping_cost, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between pt-2 border-t border-gray-100">
                        <span class="font-bold text-gray-800">Total</span>
                        <span class="font-bold text-xl gradient-text-premium">Rp {{ number_format($totalPayment, 0, ',', '.') }}</span>
                    </div>
                    @else
                    <div class="pt-3 border-t border-gray-100">
                        <p class="text-xs text-gray-400">Total Pembayaran</p>
                        <p class="text-2xl font-bold gradient-text-premium">Rp {{ number_format($totalPayment, 0, ',', '.') }}</p>
                    </div>
                    @endif
                </div>
            </div>
            
            <!-- Upload Form -->
            <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
                <div class="bg-gradient-to-r from-green-500 to-teal-500 px-6 py-4">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-upload text-white"></i>
                        <h3 class="font-semibold text-white">Upload Bukti Pembayaran</h3>
                    </div>
                </div>
                
                <div class="p-6">
                    <form action="{{ route('payment.upload', $booking) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <!-- Metode Pembayaran (Read Only) -->
                        <div class="mb-4">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-credit-card text-blue-500 mr-2"></i>Metode Pembayaran
                            </label>
                            <div class="p-3 bg-gray-50 rounded-xl">
                                @if($booking->payment_method == 'bank_transfer')
                                    <p><i class="fas fa-university text-blue-500 mr-2"></i> Bank Transfer</p>
                                @elseif($booking->payment_method == 'ewallet')
                                    <p><i class="fas fa-mobile-alt text-green-500 mr-2"></i> E-Wallet</p>
                                @else
                                    <p><i class="fas fa-money-bill-wave text-purple-500 mr-2"></i> COD (Bayar di Tempat)</p>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Informasi Pembayaran -->
                        <div class="mb-5 p-4 bg-blue-50 rounded-xl">
                            <div class="flex items-start gap-3">
                                <i class="fas fa-info-circle text-blue-500 mt-0.5"></i>
                                <div>
                                    <p class="font-semibold text-blue-800 text-sm mb-2">Informasi Pembayaran</p>
                                    @if($booking->payment_method == 'bank_transfer')
                                        <div class="space-y-2 text-sm">
                                            <div class="flex justify-between">
                                                <span class="text-blue-700">Bank BCA</span>
                                                <span class="font-mono font-semibold">123-456-7890</span>
                                            </div>
                                            <div class="flex justify-between">
                                                <span class="text-blue-700">Bank Mandiri</span>
                                                <span class="font-mono font-semibold">987-654-3210</span>
                                            </div>
                                            <div class="flex justify-between">
                                                <span class="text-blue-700">Bank BNI</span>
                                                <span class="font-mono font-semibold">555-123-4567</span>
                                            </div>
                                            <div class="mt-2 pt-2 border-t border-blue-200">
                                                <p class="text-blue-700 text-xs">Atas nama: <strong>Tiles GTart System</strong></p>
                                            </div>
                                        </div>
                                    @elseif($booking->payment_method == 'ewallet')
                                        <div class="space-y-2 text-sm">
                                            <div class="flex justify-between">
                                                <span class="text-green-700">OVO / DANA / GoPay</span>
                                                <span class="font-mono font-semibold">0812-3456-7890</span>
                                            </div>
                                        </div>
                                    @else
                                        <p class="text-purple-700 text-sm">Pembayaran dilakukan saat barang diterima.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <!-- Upload File (kecuali COD) -->
                        @if($booking->payment_method != 'cod')
                        <div class="mb-5">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-image text-blue-500 mr-2"></i>Upload Bukti Transfer <span class="text-red-500">*</span>
                            </label>
                            <input type="file" name="payment_proof" accept="image/*,application/pdf" 
                                   class="w-full border-2 border-dashed border-gray-300 rounded-xl px-4 py-8 text-center focus:ring-2 focus:ring-blue-500 focus:border-transparent file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                                   required>
                            <p class="text-xs text-gray-400 mt-2">
                                <i class="fas fa-info-circle mr-1"></i>Format: JPG, PNG, PDF (Max 2MB)
                            </p>
                        </div>
                        @endif
                        
                        <button type="submit" class="w-full bg-gradient-to-r from-blue-500 to-purple-500 text-white py-3 rounded-xl font-semibold hover:shadow-lg transition transform hover:scale-[1.02]">
                            <i class="fas fa-check-circle mr-2"></i>Konfirmasi Pembayaran
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection