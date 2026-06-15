@extends('layouts.app')

@section('title', 'Booking Parcel & Bucket')

@section('content')
<div class="fade-in">
    <!-- Header -->
    <div class="text-center mb-10">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-3">Parcel & Bucket</h1>
        <p class="text-gray-500 text-lg">Pilih parcel atau bucket untuk momen spesial Anda</p>
        <div class="w-24 h-1 bg-gradient-to-r from-green-500 to-purple-500 mx-auto mt-4 rounded-full"></div>
    </div>
    
    <!-- Custom Order Banner -->
    <div class="mb-12 bg-gradient-to-r from-purple-600 to-pink-600 rounded-2xl overflow-hidden shadow-xl" data-aos="fade-up">
        <div class="flex flex-col md:flex-row items-center justify-between p-8">
            <div class="text-white mb-4 md:mb-0">
                <div class="flex items-center gap-2 mb-2">
                    <i class="fas fa-crown text-yellow-400 text-2xl"></i>
                    <span class="text-yellow-400 font-semibold">Custom Order</span>
                </div>
                <h3 class="text-2xl font-bold mb-2">Butuh Layanan Kustom?</h3>
                <p class="text-purple-100 mb-3">Hubungi kami untuk pemesanan khusus sesuai keinginan Anda</p>
                <div class="flex flex-wrap gap-3">
                    <a href="https://wa.me/6283159961715?text=Halo%20MC%20Booking%2C%20saya%20ingin%20memesan%20layanan%20kustom" target="_blank" 
                       class="inline-flex items-center gap-2 bg-white text-green-600 px-5 py-2 rounded-xl font-semibold hover:shadow-lg transition">
                        <i class="fab fa-whatsapp text-xl"></i>
                        Chat WhatsApp
                    </a>
                    <a href="https://www.instagram.com/officialtiamc" target="_blank" 
                       class="inline-flex items-center gap-2 bg-white/20 text-white px-5 py-2 rounded-xl font-semibold hover:bg-white/30 transition">
                        <i class="fab fa-instagram text-xl"></i>
                        @officialtiamc
                    </a>
                    <a href="https://www.instagram.com/goodtalentart" target="_blank" 
                       class="inline-flex items-center gap-2 bg-white/20 text-white px-5 py-2 rounded-xl font-semibold hover:bg-white/30 transition">
                        <i class="fab fa-instagram text-xl"></i>
                        @goodtalentart
                    </a>
                </div>
            </div>
            <div class="text-center">
                <div class="w-24 h-24 bg-white/20 rounded-full flex items-center justify-center">
                    <i class="fas fa-headset text-white text-4xl"></i>
                </div>
            </div>
        </div>
    </div>
    
    @php
        $typeInfo = [
            'Parcel' => [
                'color' => 'green',
                'icon' => 'gift',
                'bg' => 'bg-gradient-to-r from-green-500 to-emerald-500',
                'desc' => 'Parcel eksklusif dengan kemasan premium'
            ],
            'Bucket' => [
                'color' => 'purple',
                'icon' => 'box-open',
                'bg' => 'bg-gradient-to-r from-purple-500 to-pink-500',
                'desc' => 'Bucket custom sesuai keinginan Anda'
            ]
        ];
    @endphp
    
    @foreach(['Parcel', 'Bucket'] as $type)
        @if($groupedServices[$type]->count() > 0)
            <div class="mb-16">
                <!-- Section Header -->
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 {{ $typeInfo[$type]['bg'] }} rounded-xl flex items-center justify-center shadow-md">
                        <i class="fas fa-{{ $typeInfo[$type]['icon'] }} text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">{{ $type }}</h2>
                        <p class="text-sm text-gray-500">{{ $typeInfo[$type]['desc'] }}</p>
                    </div>
                </div>
                
                <!-- Product Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach($groupedServices[$type] as $service)
                        <div class="group bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden">
                            <!-- Image -->
                            <div class="relative h-48 overflow-hidden">
                                @if($service->image)
                                    <img src="{{ Storage::url($service->image) }}" alt="{{ $service->name }}" 
                                         class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                @else
                                    <div class="w-full h-full {{ $typeInfo[$type]['bg'] }} flex items-center justify-center">
                                        <i class="fas fa-{{ $typeInfo[$type]['icon'] }} text-white text-5xl"></i>
                                    </div>
                                @endif
                                
                                <!-- Badge -->
                                <div class="absolute top-3 right-3">
                                    <span class="px-2 py-1 bg-white/90 backdrop-blur-sm rounded-lg text-xs font-semibold text-gray-700">
                                        <i class="fas fa-star text-yellow-400 mr-1"></i>
                                        Best Seller
                                    </span>
                                </div>
                            </div>
                            
                            <!-- Content -->
                            <div class="p-5">
                                <h3 class="text-lg font-bold text-gray-800 mb-1">{{ $service->name }}</h3>
                                <p class="text-gray-500 text-sm mb-3 line-clamp-2">{{ Str::limit($service->description, 70) }}</p>
                                
                                <!-- Price -->
                                <div class="mb-4">
                                    <span class="text-xs text-gray-400">Mulai dari</span>
                                    <p class="text-2xl font-bold text-{{ $typeInfo[$type]['color'] }}-600">
                                        Rp {{ number_format($service->price, 0, ',', '.') }}
                                    </p>
                                </div>
                                
                                <!-- Features -->
                                <div class="flex flex-wrap gap-2 mb-4">
                                    <span class="px-2 py-1 bg-gray-100 rounded-lg text-xs text-gray-600">
                                        <i class="fas fa-box mr-1"></i> Premium
                                    </span>
                                    <span class="px-2 py-1 bg-gray-100 rounded-lg text-xs text-gray-600">
                                        <i class="fas fa-truck mr-1"></i> Free Delivery
                                    </span>
                                    <span class="px-2 py-1 bg-gray-100 rounded-lg text-xs text-gray-600">
                                        <i class="fas fa-gift mr-1"></i> Gift Card
                                    </span>
                                </div>
                                
                                <!-- Button -->
                                <a href="{{ route('booking.create', $service) }}" 
                                   class="block w-full text-center {{ $typeInfo[$type]['bg'] }} text-white py-2.5 rounded-xl font-medium hover:shadow-lg transition transform hover:scale-[1.02]">
                                    <i class="fas fa-shopping-cart mr-2"></i>
                                    Booking Sekarang
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    @endforeach
    
    <!-- Empty State -->
    @if($groupedServices['Parcel']->count() == 0 && $groupedServices['Bucket']->count() == 0)
    <div class="text-center py-16">
        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-box-open text-4xl text-gray-400"></i>
        </div>
        <h3 class="text-xl font-semibold text-gray-600 mb-2">Belum ada layanan</h3>
        <p class="text-gray-500">Silakan cek kembali nanti</p>
    </div>
    @endif
</div>

<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endsection