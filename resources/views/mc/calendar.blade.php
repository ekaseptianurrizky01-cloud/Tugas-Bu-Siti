@extends('layouts.app')

@section('title', 'Kalender Jadwal MC - Booking Langsung')

@section('content')
<div class="fade-in">
    <!-- Hero Section -->
    <div class="relative mb-12">
        <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500 rounded-3xl overflow-hidden shadow-2xl">
            <div class="relative px-8 py-12 text-center">
                <div class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm rounded-full px-4 py-1.5 mb-4">
                    <i class="fas fa-calendar-alt text-white text-sm"></i>
                    <span class="text-white text-sm font-medium">Booking MC Online</span>
                </div>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">
                    Pilih Tanggal untuk MC Anda
                </h1>
                <p class="text-white/80 text-lg max-w-2xl mx-auto">
                    Klik tanggal yang tersedia, pilih MC favorit, dan langsung booking!
                </p>
            </div>
        </div>
    </div>
    
    <!-- Legend Premium -->
    <div class="bg-white rounded-2xl shadow-sm p-6 mb-8">
        <div class="flex flex-wrap justify-center gap-8">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-blue-600 rounded-xl shadow-md"></div>
                <div>
                    <p class="font-semibold text-gray-800">Tersedia</p>
                    <p class="text-xs text-gray-500">Slot masih kosong</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-green-400 to-green-600 rounded-xl shadow-md"></div>
                <div>
                    <p class="font-semibold text-gray-800">Terbooking</p>
                    <p class="text-xs text-gray-500">Masih ada slot tersisa</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-red-400 to-red-600 rounded-xl shadow-md"></div>
                <div>
                    <p class="font-semibold text-gray-800">Penuh</p>
                    <p class="text-xs text-gray-500">Tidak tersedia</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Calendar Container -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between flex-wrap gap-4">
                <div class="flex items-center gap-2">
                    <i class="fas fa-calendar-week text-indigo-600 text-xl"></i>
                    <h2 class="text-xl font-bold text-gray-800">Kalender Booking MC</h2>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-sm text-gray-500">Maksimal booking per hari:</span>
                    <span class="font-bold text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full">5 MC</span>
                </div>
            </div>
        </div>
        <div class="p-6">
            <div id="calendar" style="min-height: 550px;"></div>
        </div>
    </div>
</div>

<!-- Modal Booking MC -->
<div id="bookingModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl transform transition-all">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-purple-500 rounded-lg flex items-center justify-center">
                        <i class="fas fa-microphone-alt text-white text-sm"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">Booking MC</h3>
                </div>
                <button onclick="closeBookingModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <form id="bookingForm" action="{{ route('booking.mc.store') }}" method="POST">
                @csrf
                <input type="hidden" name="booking_date" id="booking_date">
                
                <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-xl p-4 mb-4">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-calendar-day text-blue-500 text-xl"></i>
                        <div>
                            <p class="text-xs text-gray-500">Tanggal Booking</p>
                            <p class="font-bold text-gray-800" id="selectedDate"></p>
                        </div>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-microphone text-blue-500 mr-2"></i>Pilih MC
                    </label>
                    <select name="service_id" id="mcSelect" class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:border-blue-500 focus:outline-none" required>
                        <option value="">Pilih MC...</option>
                        @php
                            $mcServices = App\Models\Service::where('type', 'MC')->where('is_active', true)->get();
                        @endphp
                        @foreach($mcServices as $mc)
                            <option value="{{ $mc->id }}" data-price="{{ $mc->price }}">
                                {{ $mc->name }} - Rp {{ number_format($mc->price, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-boxes text-blue-500 mr-2"></i>Jumlah
                    </label>
                    <input type="number" name="quantity" id="quantity" value="1" min="1" class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:border-blue-500 focus:outline-none">
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-pen text-blue-500 mr-2"></i>Permintaan Khusus
                    </label>
                    <textarea name="special_requests" rows="3" class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:border-blue-500 focus:outline-none" 
                              placeholder="Tulis permintaan khusus Anda..."></textarea>
                </div>
                
                <div class="bg-gray-50 rounded-xl p-4 mb-4">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Total Pembayaran:</span>
                        <span id="totalPrice" class="text-2xl font-bold gradient-text-premium">Rp 0</span>
                    </div>
                </div>
                
                <button type="submit" class="w-full bg-gradient-to-r from-blue-500 to-purple-500 text-white py-3 rounded-xl font-semibold hover:shadow-lg transition">
                    <i class="fas fa-check-circle mr-2"></i>Konfirmasi Booking
                </button>
            </form>
        </div>
    </div>
</div>

<style>
    .fc-event-available {
        background: linear-gradient(135deg, #3b82f6, #2563eb) !important;
        border: none !important;
        border-radius: 10px !important;
        cursor: pointer;
    }
    .fc-event-booked {
        background: linear-gradient(135deg, #10b981, #059669) !important;
        border: none !important;
        border-radius: 10px !important;
        cursor: pointer;
    }
    .fc-event-full {
        background: linear-gradient(135deg, #ef4444, #dc2626) !important;
        border: none !important;
        border-radius: 10px !important;
        cursor: not-allowed;
    }
    .fc-daygrid-event {
        cursor: pointer;
    }
</style>

<script>
// Data MC prices
const mcPrices = {};
@php
    $mcServices = App\Models\Service::where('type', 'MC')->where('is_active', true)->get();
@endphp
@foreach($mcServices as $mc)
    mcPrices[{{ $mc->id }}] = {{ $mc->price }};
@endforeach

function updateTotalPrice() {
    const mcId = document.getElementById('mcSelect').value;
    const quantity = parseInt(document.getElementById('quantity').value) || 1;
    const price = mcPrices[mcId] || 0;
    const total = price * quantity;
    document.getElementById('totalPrice').innerHTML = 'Rp ' + total.toLocaleString('id-ID');
}

document.getElementById('mcSelect').addEventListener('change', updateTotalPrice);
document.getElementById('quantity').addEventListener('input', updateTotalPrice);

function openBookingModal(date, formattedDate, status) {
    if (status === 'full') {
        Swal.fire({
            title: 'Maaf, Tanggal Penuh!',
            text: 'Tanggal ini sudah tidak tersedia untuk booking.',
            icon: 'error',
            confirmButtonText: 'Tutup'
        });
        return;
    }
    
    document.getElementById('booking_date').value = date;
    document.getElementById('selectedDate').innerHTML = formattedDate;
    document.getElementById('bookingModal').classList.remove('hidden');
    document.getElementById('bookingModal').classList.add('flex');
}

function closeBookingModal() {
    document.getElementById('bookingModal').classList.add('hidden');
    document.getElementById('bookingModal').classList.remove('flex');
    document.getElementById('bookingForm').reset();
    document.getElementById('totalPrice').innerHTML = 'Rp 0';
}

document.getElementById('bookingModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeBookingModal();
    }
});

document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    if (!calendarEl) return;
    
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,dayGridWeek'
        },
        events: '{{ route("mc.calendar.events") }}',
        locale: 'id',
        buttonText: {
            today: 'Hari Ini',
            month: 'Bulan Ini',
            week: 'Minggu Ini'
        },
        eventClassNames: function(arg) {
            if (arg.event.backgroundColor === '#3b82f6') return ['fc-event-available'];
            if (arg.event.backgroundColor === '#10b981') return ['fc-event-booked'];
            if (arg.event.backgroundColor === '#ef4444') return ['fc-event-full'];
            return [];
        },
        eventClick: function(info) {
            const date = info.event.start;
            const formattedDate = date.toLocaleDateString('id-ID', { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            });
            
            const status = info.event.extendedProps.status;
            const currentBookings = info.event.extendedProps.current_bookings;
            const maxBookings = info.event.extendedProps.max_bookings;
            const remaining = maxBookings - currentBookings;
            
            if (status === 'full') {
                Swal.fire({
                    title: '📅 ' + formattedDate,
                    html: `
                        <div class="text-center">
                            <div class="text-red-500 font-bold text-lg">❌ TANGGAL PENUH</div>
                            <p class="mt-2">Booking saat ini: ${currentBookings}/${maxBookings}</p>
                            <p>Sisa slot: 0</p>
                        </div>
                    `,
                    icon: 'error',
                    confirmButtonText: 'Tutup'
                });
            } else {
                let statusText = status === 'available' ? '✅ TERSEDIA' : '📅 TERBOOKING';
                let statusColor = status === 'available' ? 'text-green-500' : 'text-blue-500';
                
                Swal.fire({
                    title: '📅 ' + formattedDate,
                    html: `
                        <div class="text-center">
                            <div class="${statusColor} font-bold text-lg">${statusText}</div>
                            <p class="mt-2">Booking saat ini: ${currentBookings}/${maxBookings}</p>
                            <p>Sisa slot: <span class="font-bold ${remaining > 0 ? 'text-green-600' : 'text-red-600'}">${remaining}</span></p>
                        </div>
                    `,
                    icon: status === 'available' ? 'success' : 'info',
                    showCancelButton: true,
                    confirmButtonText: 'Booking Sekarang',
                    cancelButtonText: 'Tutup',
                    confirmButtonColor: '#3b82f6'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const dateStr = info.event.start.toISOString().split('T')[0];
                        openBookingModal(dateStr, formattedDate, status);
                    }
                });
            }
        },
        eventDidMount: function(info) {
            info.el.style.cursor = info.event.extendedProps.status === 'full' ? 'not-allowed' : 'pointer';
            info.el.style.borderRadius = '10px';
            info.el.style.fontWeight = '600';
            info.el.style.fontSize = '11px';
            info.el.style.padding = '5px';
            info.el.style.textAlign = 'center';
        },
        height: 'auto',
        contentHeight: 600
    });
    
    calendar.render();
    console.log('Calendar rendered');
});
</script>
@endsection