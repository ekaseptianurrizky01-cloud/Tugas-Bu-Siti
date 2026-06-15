@extends('layouts.app')

@section('title', 'Verifikasi Pembayaran - Admin')

@section('content')
<div class="max-w-7xl mx-auto px-4">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Verifikasi Pembayaran</h1>
    
    <div class="grid gap-6">
        @foreach($payments as $booking)
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-6">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-xl font-bold text-gray-800">Booking #{{ $booking->id }}</h3>
                        <p class="text-gray-600">Customer: {{ $booking->user->name }}</p>
                        <p class="text-gray-600">Email: {{ $booking->user->email }}</p>
                        <p class="text-gray-600">Layanan: {{ $booking->service->name }}</p>
                        <p class="text-gray-600">Tanggal: {{ \Carbon\Carbon::parse($booking->booking_date)->format('d F Y') }}</p>
                        <p class="text-gray-600">Total: <span class="font-bold text-green-600">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span></p>
                        <p class="text-gray-600">Metode: {{ str_replace('_', ' ', $booking->payment_method) }}</p>
                    </div>
                    
                    @if($booking->payment_proof)
                    <div class="text-center">
                        <p class="text-sm text-gray-500 mb-2">Bukti Pembayaran</p>
                        <a href="{{ Storage::url($booking->payment_proof) }}" target="_blank" 
                           class="bg-indigo-500 text-white px-4 py-2 rounded-lg hover:bg-indigo-600 inline-block">
                            <i class="fas fa-eye mr-2"></i> Lihat Bukti
                        </a>
                    </div>
                    @endif
                </div>
                
                <div class="flex gap-3 mt-6 pt-4 border-t">
                    <form action="{{ route('admin.payment.verify', $booking) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="bg-green-500 text-white px-6 py-2 rounded-lg hover:bg-green-600">
                            <i class="fas fa-check-circle mr-2"></i> Verifikasi & Konfirmasi
                        </button>
                    </form>
                    
                    <form action="{{ route('admin.payment.reject', $booking) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="bg-red-500 text-white px-6 py-2 rounded-lg hover:bg-red-600" 
                                onclick="return confirm('Yakin ingin menolak pembayaran ini?')">
                            <i class="fas fa-times-circle mr-2"></i> Tolak Pembayaran
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
        
        @if($payments->isEmpty())
        <div class="bg-white rounded-xl shadow-lg p-12 text-center">
            <i class="fas fa-check-circle text-6xl text-green-500 mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-600">Tidak ada pembayaran pending</h3>
            <p class="text-gray-500 mt-2">Semua pembayaran sudah diverifikasi</p>
        </div>
        @endif
    </div>
    
    <div class="mt-6">
        {{ $payments->links() }}
    </div>
</div>
@endsection