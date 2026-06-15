@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="fade-in">
    <!-- Welcome Section -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl p-6 mb-8 text-white">
        <div class="flex justify-between items-center flex-wrap gap-4">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold mb-2">Welcome back, {{ Auth::user()->name }}!</h1>
                <p class="text-blue-100">Here's what's happening with your business today.</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.bookings') }}" class="bg-white/20 hover:bg-white/30 px-4 py-2 rounded-xl transition flex items-center gap-2">
                    <i class="fas fa-shopping-cart"></i>
                    <span>View All Orders</span>
                </a>
                <button onclick="window.location.reload()" class="bg-white/20 hover:bg-white/30 px-4 py-2 rounded-xl transition">
                    <i class="fas fa-sync-alt"></i>
                </button>
            </div>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-5 mb-8">
        <div class="bg-white rounded-xl p-5 shadow-sm hover:shadow-md transition border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Total Booking</p>
                    <p class="text-2xl font-bold text-gray-800">{{ number_format($stats['total_bookings']) }}</p>
                </div>
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-shopping-cart text-blue-600 text-lg"></i>
                </div>
            </div>
            <div class="mt-2 text-xs text-green-600">
                <i class="fas fa-arrow-up"></i> +0% from last month
            </div>
        </div>
        
        <div class="bg-white rounded-xl p-5 shadow-sm hover:shadow-md transition border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Pending Payment</p>
                    <p class="text-2xl font-bold text-yellow-600">{{ number_format($stats['pending_payments']) }}</p>
                </div>
                <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-clock text-yellow-600 text-lg"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl p-5 shadow-sm hover:shadow-md transition border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Total Customer</p>
                    <p class="text-2xl font-bold text-green-600">{{ number_format($stats['total_customers']) }}</p>
                </div>
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-green-600 text-lg"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl p-5 shadow-sm hover:shadow-md transition border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Total Revenue</p>
                    <p class="text-xl font-bold text-purple-600">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
                </div>
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-money-bill-wave text-purple-600 text-lg"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl p-5 shadow-sm hover:shadow-md transition border-l-4 border-indigo-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Today's Booking</p>
                    <p class="text-2xl font-bold text-indigo-600">{{ number_format($stats['today_bookings']) }}</p>
                </div>
                <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-calendar-day text-indigo-600 text-lg"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl p-5 shadow-sm hover:shadow-md transition border-l-4 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Pending Confirm</p>
                    <p class="text-2xl font-bold text-red-600">{{ number_format($stats['pending_bookings']) }}</p>
                </div>
                <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-hourglass-half text-red-600 text-lg"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions & Revenue Chart -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Quick Actions -->
        <div class="bg-white rounded-xl p-5 shadow-sm">
            <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                <i class="fas fa-bolt text-yellow-500"></i>
                Quick Actions
            </h3>
            <div class="space-y-3">
                <a href="{{ route('admin.payments') }}" class="flex items-center justify-between p-3 bg-gradient-to-r from-yellow-50 to-transparent rounded-xl hover:from-yellow-100 transition">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-credit-card text-yellow-600"></i>
                        <span class="text-sm font-medium">Verifikasi Pembayaran</span>
                    </div>
                    <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-semibold">{{ $stats['pending_payments'] }} pending</span>
                </a>
                <a href="{{ route('admin.bookings') }}" class="flex items-center justify-between p-3 bg-gradient-to-r from-blue-50 to-transparent rounded-xl hover:from-blue-100 transition">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-shopping-cart text-blue-600"></i>
                        <span class="text-sm font-medium">Kelola Booking</span>
                    </div>
                    <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-semibold">{{ $stats['pending_bookings'] }} need confirm</span>
                </a>
                <a href="{{ route('admin.services.create') }}" class="flex items-center justify-between p-3 bg-gradient-to-r from-green-50 to-transparent rounded-xl hover:from-green-100 transition">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-plus-circle text-green-600"></i>
                        <span class="text-sm font-medium">Tambah Layanan Baru</span>
                    </div>
                    <i class="fas fa-arrow-right text-green-600"></i>
                </a>
                <a href="{{ route('admin.schedules') }}" class="flex items-center justify-between p-3 bg-gradient-to-r from-purple-50 to-transparent rounded-xl hover:from-purple-100 transition">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-calendar text-purple-600"></i>
                        <span class="text-sm font-medium">Kelola Jadwal MC</span>
                    </div>
                    <i class="fas fa-arrow-right text-purple-600"></i>
                </a>
            </div>
        </div>
        
        <!-- Revenue Chart -->
        <div class="bg-white rounded-xl p-5 shadow-sm lg:col-span-2">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-chart-line text-blue-500"></i>
                    Revenue Overview
                </h3>
                <select id="yearSelect" class="text-sm border border-gray-200 rounded-lg px-3 py-1.5 bg-white">
                    <option value="2024">2024</option>
                    <option value="2025" selected>2025</option>
                    <option value="2026">2026</option>
                </select>
            </div>
            <canvas id="revenueChart" height="250"></canvas>
        </div>
    </div>
    
    <!-- Recent Bookings Table -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
            <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                <i class="fas fa-history text-blue-500"></i>
                Recent Bookings
            </h3>
            <a href="{{ route('admin.bookings') }}" class="text-sm text-blue-500 hover:text-blue-600">View All →</a>
        </div>
        
        @if($recentBookings->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Service</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Payment</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($recentBookings as $booking)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-mono text-sm">#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-6 py-4">
                            <div>
                                <p class="font-medium text-gray-800">{{ $booking->user->name }}</p>
                                <p class="text-xs text-gray-500">{{ $booking->user->email }}</p>
                            </div>
                        </td>
                        <td class="px-6 py-4">{{ $booking->service->name }}</td>
                        <td class="px-6 py-4">{{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}</td>
                        <td class="px-6 py-4 font-semibold text-blue-600">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold
                                @if($booking->status == 'pending') bg-yellow-100 text-yellow-700
                                @elseif($booking->status == 'confirmed') bg-blue-100 text-blue-700
                                @elseif($booking->status == 'completed') bg-green-100 text-green-700
                                @else bg-red-100 text-red-700
                                @endif">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold
                                @if($booking->payment_status == 'paid') bg-green-100 text-green-700
                                @elseif($booking->payment_status == 'pending_verification') bg-yellow-100 text-yellow-700
                                @else bg-red-100 text-red-700
                                @endif">
                                {{ str_replace('_', ' ', ucfirst($booking->payment_status)) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-12">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-shopping-cart text-2xl text-gray-400"></i>
            </div>
            <p class="text-gray-500">Belum ada booking</p>
            <p class="text-sm text-gray-400 mt-1">Booking akan muncul di sini setelah customer melakukan pemesanan</p>
        </div>
        @endif
    </div>
</div>

<script>
// Revenue Chart
const ctx = document.getElementById('revenueChart').getContext('2d');
let revenueChart;

// Data untuk chart
const chartData = {
    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
    datasets: [{
        label: 'Pendapatan (Rp)',
        data: [5000000, 7500000, 10000000, 8500000, 12000000, 15000000, 18000000, 20000000, 22000000, 25000000, 28000000, 30000000],
        borderColor: '#3b82f6',
        backgroundColor: 'rgba(59, 130, 246, 0.05)',
        borderWidth: 3,
        fill: true,
        tension: 0.4,
        pointBackgroundColor: '#8b5cf6',
        pointBorderColor: '#ffffff',
        pointBorderWidth: 2,
        pointRadius: 5,
        pointHoverRadius: 7
    }]
};

function initChart() {
    revenueChart = new Chart(ctx, {
        type: 'line',
        data: chartData,
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        boxWidth: 8,
                        font: { size: 11 }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let value = context.raw;
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            if (value >= 1000000) {
                                return 'Rp ' + (value / 1000000).toFixed(0) + 'jt';
                            }
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    },
                    grid: {
                        color: '#e2e8f0'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
}

// Year selector change
document.getElementById('yearSelect').addEventListener('change', function() {
    const year = this.value;
    // Update chart data based on year (example data)
    if (year == '2024') {
        revenueChart.data.datasets[0].data = [3000000, 4500000, 7000000, 5500000, 8000000, 10000000, 12000000, 15000000, 17000000, 20000000, 22000000, 25000000];
    } else if (year == '2025') {
        revenueChart.data.datasets[0].data = [5000000, 7500000, 10000000, 8500000, 12000000, 15000000, 18000000, 20000000, 22000000, 25000000, 28000000, 30000000];
    } else if (year == '2026') {
        revenueChart.data.datasets[0].data = [8000000, 10000000, 15000000, 12000000, 18000000, 22000000, 25000000, 28000000, 30000000, 35000000, 38000000, 42000000];
    }
    revenueChart.update();
});

// Initialize chart
initChart();
</script>
@endsection