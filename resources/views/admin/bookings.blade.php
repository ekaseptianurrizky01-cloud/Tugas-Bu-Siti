@extends('layouts.app')

@section('title', 'All Bookings - Admin')

@section('content')
<div class="fade-in">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 mb-1">All Bookings</h1>
            <p class="text-gray-500">Kelola semua pesanan customer</p>
        </div>
        <div class="flex gap-3">
            <button onclick="window.print()" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-xl text-sm transition">
                <i class="fas fa-print mr-2"></i>Print
            </button>
            <a href="{{ route('admin.dashboard') }}" class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-2 rounded-xl text-sm transition">
                <i class="fas fa-chart-line mr-2"></i>Dashboard
            </a>
        </div>
    </div>
    
    <!-- Stats Summary -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl p-4 shadow-sm">
            <p class="text-xs text-gray-500">Total Booking</p>
            <p class="text-2xl font-bold text-blue-600">{{ $bookings->total() }}</p>
        </div>
        <div class="bg-white rounded-xl p-4 shadow-sm">
            <p class="text-xs text-gray-500">Pending</p>
            <p class="text-2xl font-bold text-yellow-600">{{ $bookings->where('status', 'pending')->count() }}</p>
        </div>
        <div class="bg-white rounded-xl p-4 shadow-sm">
            <p class="text-xs text-gray-500">Confirmed</p>
            <p class="text-2xl font-bold text-green-600">{{ $bookings->where('status', 'confirmed')->count() }}</p>
        </div>
        <div class="bg-white rounded-xl p-4 shadow-sm">
            <p class="text-xs text-gray-500">Completed</p>
            <p class="text-2xl font-bold text-purple-600">{{ $bookings->where('status', 'completed')->count() }}</p>
        </div>
    </div>
    
    <!-- Bookings Table -->
    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Service</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Payment</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tracking</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($bookings as $booking)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 font-mono text-sm">#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-4 py-3">
                            <div>
                                <p class="font-medium text-gray-800">{{ $booking->user->name }}</p>
                                <p class="text-xs text-gray-500">{{ $booking->user->email }}</p>
                            </div>
                        </td>
                        <td class="px-4 py-3">{{ $booking->service->name }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold
                                @if($booking->service->type == 'MC') bg-blue-100 text-blue-700
                                @elseif($booking->service->type == 'Parcel') bg-green-100 text-green-700
                                @else bg-purple-100 text-purple-700
                                @endif">
                                {{ $booking->service->type }}
                            </span>
                        </td>
                        <td class="px-4 py-3">{{ \Carbon\Carbon::parse($booking->booking_date)->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 font-semibold text-blue-600">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold
                                @if($booking->status == 'pending') bg-yellow-100 text-yellow-700
                                @elseif($booking->status == 'confirmed') bg-blue-100 text-blue-700
                                @elseif($booking->status == 'completed') bg-green-100 text-green-700
                                @else bg-red-100 text-red-700
                                @endif">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold
                                @if($booking->payment_status == 'paid') bg-green-100 text-green-700
                                @elseif($booking->payment_status == 'pending_verification') bg-yellow-100 text-yellow-700
                                @else bg-red-100 text-red-700
                                @endif">
                                {{ str_replace('_', ' ', ucfirst($booking->payment_status)) }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            @if($booking->tracking_number)
                                <span class="text-xs font-mono">{{ $booking->tracking_number }}</span>
                            @else
                                <span class="text-xs text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex gap-2">
                                <button onclick="openDeliveryModal({{ $booking->id }}, '{{ $booking->delivery_status }}', '{{ $booking->courier }}', '{{ $booking->tracking_number }}')" 
                                        class="bg-purple-500 hover:bg-purple-600 text-white px-3 py-1 rounded-lg text-xs transition">
                                    <i class="fas fa-truck"></i> Update
                                </button>
                                @if($booking->status == 'pending')
                                <form action="{{ route('admin.booking.confirm', $booking) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded-lg text-xs transition">
                                        <i class="fas fa-check"></i> Confirm
                                    </button>
                                </form>
                                @endif
                                @if($booking->status == 'confirmed')
                                <form action="{{ route('admin.booking.complete', $booking) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-lg text-xs transition">
                                        <i class="fas fa-star"></i> Complete
                                    </button>
                                </form>
                                @endif
                                <a href="{{ route('payment.show', $booking) }}" class="bg-indigo-500 hover:bg-indigo-600 text-white px-3 py-1 rounded-lg text-xs transition">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $bookings->links() }}
        </div>
    </div>
</div>

<!-- Modal Update Delivery -->
<div id="deliveryModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-truck text-purple-500"></i>
                    Update Pengiriman
                </h3>
                <button onclick="closeDeliveryModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <form id="deliveryForm" method="POST">
                @csrf
                @method('PUT')
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Status Pengiriman</label>
                        <select name="delivery_status" id="delivery_status" class="w-full border border-gray-200 rounded-xl px-4 py-2">
                            <option value="pending">⏳ Menunggu</option>
                            <option value="processing">📦 Diproses</option>
                            <option value="packing">📦 Packing</option>
                            <option value="shipping">🚚 Dikirim</option>
                            <option value="delivered">✅ Selesai</option>
                            <option value="cancelled">❌ Dibatalkan</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Kurir</label>
                        <select name="courier" id="courier" class="w-full border border-gray-200 rounded-xl px-4 py-2">
                            <option value="">Pilih Kurir</option>
                            <option value="JNE">JNE</option>
                            <option value="J&T Express">J&T Express</option>
                            <option value="SiCepat">SiCepat</option>
                            <option value="AnterAja">AnterAja</option>
                            <option value="Pos Indonesia">Pos Indonesia</option>
                            <option value="Lion Parcel">Lion Parcel</option>
                            <option value="Grab Express">Grab Express</option>
                            <option value="GoSend">GoSend</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">No. Resi</label>
                        <input type="text" name="tracking_number" id="tracking_number" class="w-full border border-gray-200 rounded-xl px-4 py-2" placeholder="Masukkan nomor resi">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Estimasi Tiba</label>
                        <input type="date" name="estimated_delivery" id="estimated_delivery" class="w-full border border-gray-200 rounded-xl px-4 py-2">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Catatan</label>
                        <textarea name="delivery_note" id="delivery_note" rows="2" class="w-full border border-gray-200 rounded-xl px-4 py-2" placeholder="Catatan untuk customer..."></textarea>
                    </div>
                </div>
                
                <div class="flex gap-3 mt-6">
                    <button type="submit" class="flex-1 bg-purple-500 hover:bg-purple-600 text-white py-2 rounded-xl font-medium transition">
                        <i class="fas fa-save mr-2"></i>Simpan
                    </button>
                    <button type="button" onclick="closeDeliveryModal()" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 py-2 rounded-xl font-medium transition">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openDeliveryModal(bookingId, deliveryStatus, courier, trackingNumber) {
    const form = document.getElementById('deliveryForm');
    form.action = `/admin/delivery/${bookingId}`;
    document.getElementById('delivery_status').value = deliveryStatus || 'pending';
    document.getElementById('courier').value = courier || '';
    document.getElementById('tracking_number').value = trackingNumber || '';
    document.getElementById('deliveryModal').classList.remove('hidden');
    document.getElementById('deliveryModal').classList.add('flex');
}

function closeDeliveryModal() {
    document.getElementById('deliveryModal').classList.add('hidden');
    document.getElementById('deliveryModal').classList.remove('flex');
}
</script>
@endsection