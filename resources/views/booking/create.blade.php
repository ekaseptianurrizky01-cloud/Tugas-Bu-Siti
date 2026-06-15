@extends('layouts.app')

@section('title', 'Booking ' . $service->name)

@section('content')
<div class="max-w-4xl mx-auto px-4">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-4">
            <h1 class="text-2xl font-bold text-white">Booking {{ $service->name }}</h1>
        </div>
        
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-gray-600">Detail Layanan</p>
                    <p class="font-semibold text-gray-800 mt-1">{{ $service->description }}</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-gray-600">Harga</p>
                    <p class="text-2xl font-bold text-indigo-600">Rp {{ number_format($service->price, 0, ',', '.') }}</p>
                    <p class="text-sm text-gray-500">per item</p>
                </div>
            </div>
            
            <form action="{{ route('booking.store') }}" method="POST">
                @csrf
                <input type="hidden" name="service_id" value="{{ $service->id }}">
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-calendar-alt mr-2 text-indigo-600"></i>
                            Tanggal Booking
                        </label>
                        <input type="date" name="booking_date" 
                               class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                               min="{{ date('Y-m-d') }}" required>
                        @error('booking_date')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-boxes mr-2 text-indigo-600"></i>
                            Jumlah
                        </label>
                        <input type="number" name="quantity" value="1" min="1"
                               class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                               required>
                        @error('quantity')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-pen mr-2 text-indigo-600"></i>
                            Permintaan Khusus
                        </label>
                        <textarea name="special_requests" rows="4"
                                  class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                  placeholder="Tulis permintaan khusus Anda..."></textarea>
                    </div>
                    
                    <div class="bg-gradient-to-r from-indigo-50 to-purple-50 rounded-lg p-4">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-700 font-semibold">Total yang harus dibayar:</span>
                            <span class="text-2xl font-bold text-indigo-600" id="totalPrice">
                                Rp {{ number_format($service->price, 0, ',', '.') }}
                            </span>
                        </div>
                        <p class="text-sm text-gray-500 mt-2">
                            <i class="fas fa-info-circle mr-1"></i>
                            Pembayaran dapat dilakukan setelah booking dikonfirmasi
                        </p>
                    </div>
                    
                    <div class="flex space-x-3 pt-4">
                        <button type="submit" class="flex-1 bg-indigo-600 text-white py-3 rounded-lg hover:bg-indigo-700 transition font-semibold">
                            <i class="fas fa-check-circle mr-2"></i>
                            Konfirmasi Booking
                        </button>
                        <a href="{{ route('booking.index') }}" class="flex-1 bg-gray-300 text-gray-700 py-3 rounded-lg hover:bg-gray-400 transition text-center">
                            <i class="fas fa-times-circle mr-2"></i>
                            Batal
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const price = {{ $service->price }};
    const quantityInput = document.querySelector('input[name="quantity"]');
    const totalSpan = document.getElementById('totalPrice');
    
    quantityInput.addEventListener('input', function() {
        const total = price * this.value;
        totalSpan.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
    });
</script>
@endsection