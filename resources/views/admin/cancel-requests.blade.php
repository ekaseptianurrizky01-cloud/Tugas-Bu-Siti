@extends('layouts.app')

@section('title', 'Permintaan Pembatalan')

@section('content')
<div class="fade-in">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 mb-1">Permintaan Pembatalan</h1>
            <p class="text-gray-500">Kelola permintaan pembatalan dari customer</p>
        </div>
        <div class="bg-red-100 text-red-700 px-4 py-2 rounded-xl">
            <i class="fas fa-clock mr-2"></i>
            Total: {{ $cancelRequests->total() }} permintaan
        </div>
    </div>
    
    @if($cancelRequests->count() > 0)
        <div class="grid gap-6">
            @foreach($cancelRequests as $booking)
            <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
                <div class="bg-gradient-to-r from-red-500 to-orange-500 px-6 py-3">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center gap-2 text-white">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span class="font-semibold">Permintaan Pembatalan</span>
                        </div>
                        <span class="text-white/80 text-sm">
                            {{ \Carbon\Carbon::parse($booking->cancel_requested_at)->diffForHumans() }}
                        </span>
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                                <i class="fas fa-user text-blue-500"></i>
                                Informasi Customer
                            </h4>
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Nama:</span>
                                    <span class="font-medium">{{ $booking->user->name }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Email:</span>
                                    <span class="font-medium">{{ $booking->user->email }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Telepon:</span>
                                    <span class="font-medium">{{ $booking->user->phone ?? '-' }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <h4 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                                <i class="fas fa-shopping-cart text-green-500"></i>
                                Informasi Pesanan
                            </h4>
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-500">ID Pesanan:</span>
                                    <span class="font-mono font-medium">#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Layanan:</span>
                                    <span class="font-medium">{{ $booking->service->name }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Tanggal:</span>
                                    <span class="font-medium">{{ \Carbon\Carbon::parse($booking->booking_date)->format('d F Y') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Total:</span>
                                    <span class="font-bold text-red-600">Rp {{ number_format($booking->grand_total ?? $booking->total_price, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4 p-4 bg-red-50 rounded-xl">
                        <h4 class="font-semibold text-red-800 mb-2 flex items-center gap-2">
                            <i class="fas fa-comment"></i>
                            Alasan Pembatalan
                        </h4>
                        <p class="text-red-700">{{ $booking->cancel_reason }}</p>
                    </div>
                    
                    <div class="flex gap-3 mt-6 pt-4 border-t border-gray-100">
                        <form action="{{ route('admin.cancel.approve', $booking) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-xl font-semibold transition"
                                    onclick="return confirm('Setujui pembatalan pesanan ini?')">
                                <i class="fas fa-check-circle mr-2"></i>Setujui Pembatalan
                            </button>
                        </form>
                        
                        <form action="{{ route('admin.cancel.reject', $booking) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-6 py-2 rounded-xl font-semibold transition"
                                    onclick="return confirm('Tolak permintaan pembatalan ini?')">
                                <i class="fas fa-times-circle mr-2"></i>Tolak Pembatalan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="mt-6">
            {{ $cancelRequests->links() }}
        </div>
    @else
        <div class="bg-white rounded-2xl shadow-sm p-12 text-center">
            <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-check-circle text-4xl text-green-500"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-600 mb-2">Tidak Ada Permintaan Pembatalan</h3>
            <p class="text-gray-500">Semua pesanan berjalan lancar</p>
        </div>
    @endif
</div>
@endsection