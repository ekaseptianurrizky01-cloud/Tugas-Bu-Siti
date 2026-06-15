@extends('layouts.app')

@section('title', 'Home - Premium Event Services')

@section('content')
<!-- Hero Section Premium -->
<section class="relative overflow-hidden rounded-3xl mb-16">
    <!-- Background Gradient Premium -->
    <div class="absolute inset-0 bg-gradient-to-br from-blue-600 via-indigo-600 to-purple-700">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.05"%3E%3Cpath d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]"></div>
    </div>
    
    <!-- Floating Orbs -->
    <div class="absolute top-20 left-10 w-64 h-64 bg-blue-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse"></div>
    <div class="absolute bottom-20 right-10 w-80 h-80 bg-purple-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse delay-1000"></div>
    
    <div class="relative px-6 py-20 md:py-28 text-center">
        <!-- Badge -->
        <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm rounded-full px-4 py-1.5 mb-6 border border-white/20">
            <span class="relative flex h-2 w-2">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
            </span>
            <span class="text-white/90 text-sm font-medium">Professional Event Services</span>
        </div>
        
        <!-- Main Title -->
        <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold text-white mb-6 leading-tight">
            Layanan MC, Parcel & 
            <span class="bg-gradient-to-r from-yellow-400 to-pink-400 bg-clip-text text-transparent">Bucket Profesional</span>
        </h1>
        
        <!-- Description -->
        <p class="text-lg md:text-xl text-white/80 max-w-2xl mx-auto mb-10">
            Solusi lengkap untuk acara Anda dengan pelayanan terbaik, MC profesional, 
            parcel eksklusif, dan bucket custom berkualitas premium.
        </p>
        
        <!-- CTA Buttons -->
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            @auth
                <a href="{{ route('booking.index') }}" 
                   class="group relative inline-flex items-center gap-2 bg-white text-indigo-600 px-8 py-3.5 rounded-xl font-semibold hover:shadow-xl transition-all hover:scale-105 overflow-hidden">
                    <span class="absolute inset-0 bg-gradient-to-r from-indigo-100 to-purple-100 opacity-0 group-hover:opacity-100 transition"></span>
                    <span class="relative flex items-center gap-2">
                        <i class="fas fa-calendar-alt"></i>
                        Mulai Booking Sekarang
                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition"></i>
                    </span>
                </a>
            @else
                <a href="{{ route('login') }}" 
                   class="group relative inline-flex items-center gap-2 bg-white text-indigo-600 px-8 py-3.5 rounded-xl font-semibold hover:shadow-xl transition-all hover:scale-105">
                    <i class="fas fa-sign-in-alt"></i>
                    Login untuk Booking
                    <i class="fas fa-arrow-right group-hover:translate-x-1 transition"></i>
                </a>
                <a href="{{ route('register') }}" 
                   class="inline-flex items-center gap-2 bg-transparent border-2 border-white text-white px-8 py-3.5 rounded-xl font-semibold hover:bg-white/10 transition-all hover:scale-105">
                    <i class="fas fa-user-plus"></i>
                    Daftar Sekarang
                </a>
            @endauth
        </div>
        
        <!-- Stats Row -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mt-16 pt-8 border-t border-white/20">
            <div>
                <div class="text-2xl md:text-3xl font-bold text-white">500+</div>
                <div class="text-sm text-white/70">Acara Sukses</div>
            </div>
            <div>
                <div class="text-2xl md:text-3xl font-bold text-white">100+</div>
                <div class="text-sm text-white/70">MC Profesional</div>
            </div>
            <div>
                <div class="text-2xl md:text-3xl font-bold text-white">1000+</div>
                <div class="text-sm text-white/70">Parcel Terjual</div>
            </div>
            <div>
                <div class="text-2xl md:text-3xl font-bold text-white">98%</div>
                <div class="text-sm text-white/70">Kepuasan Customer</div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="mb-16">
    <div class="text-center mb-10">
        <span class="text-blue-600 font-semibold text-sm uppercase tracking-wider">Our Services</span>
        <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mt-2">Layanan Premium Kami</h2>
        <p class="text-gray-500 mt-3 max-w-2xl mx-auto">
            Pilih layanan terbaik yang sesuai dengan kebutuhan acara Anda
        </p>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- MC Service -->
        <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-6 text-center relative overflow-hidden">
                <div class="absolute inset-0 bg-white/10 transform -skew-x-12 group-hover:translate-x-full transition duration-700"></div>
                <div class="w-20 h-20 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-microphone-alt text-white text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-white">MC Profesional</h3>
            </div>
            <div class="p-5">
                <p class="text-gray-600 text-sm mb-4">
                    MC berpengalaman untuk berbagai acara formal maupun non-formal dengan kemampuan komunikasi yang luar biasa.
                </p>
                <div class="space-y-2 mb-5">
                    <div class="flex items-center gap-2 text-sm text-gray-600">
                        <i class="fas fa-check-circle text-green-500"></i>
                        <span>Berpengalaman 5+ tahun</span>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gray-600">
                        <i class="fas fa-check-circle text-green-500"></i>
                        <span>Bilingual (Indonesia & English)</span>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gray-600">
                        <i class="fas fa-check-circle text-green-500"></i>
                        <span>Tersedia untuk berbagai acara</span>
                    </div>
                </div>
                <a href="{{ route('booking.index') }}" class="block text-center bg-blue-50 text-blue-600 py-2 rounded-xl font-medium hover:bg-blue-100 transition">
                    Lihat Paket
                </a>
            </div>
        </div>
        
        <!-- Parcel Service -->
        <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 overflow-hidden">
            <div class="bg-gradient-to-r from-green-500 to-green-600 p-6 text-center relative overflow-hidden">
                <div class="absolute inset-0 bg-white/10 transform -skew-x-12 group-hover:translate-x-full transition duration-700"></div>
                <div class="w-20 h-20 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-gift text-white text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-white">Parcel Eksklusif</h3>
            </div>
            <div class="p-5">
                <p class="text-gray-600 text-sm mb-4">
                    Parcel spesial untuk momen istimewa Anda dengan kemasan premium dan isi berkualitas.
                </p>
                <div class="space-y-2 mb-5">
                    <div class="flex items-center gap-2 text-sm text-gray-600">
                        <i class="fas fa-check-circle text-green-500"></i>
                        <span>Kemasan premium</span>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gray-600">
                        <i class="fas fa-check-circle text-green-500"></i>
                        <span>Kustomisasi isi parcel</span>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gray-600">
                        <i class="fas fa-check-circle text-green-500"></i>
                        <span>Free gift card</span>
                    </div>
                </div>
                <a href="{{ route('booking.index') }}" class="block text-center bg-green-50 text-green-600 py-2 rounded-xl font-medium hover:bg-green-100 transition">
                    Lihat Paket
                </a>
            </div>
        </div>
        
        <!-- Bucket Service -->
        <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 overflow-hidden">
            <div class="bg-gradient-to-r from-purple-500 to-purple-600 p-6 text-center relative overflow-hidden">
                <div class="absolute inset-0 bg-white/10 transform -skew-x-12 group-hover:translate-x-full transition duration-700"></div>
                <div class="w-20 h-20 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-box-open text-white text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-white">Bucket Custom</h3>
            </div>
            <div class="p-5">
                <p class="text-gray-600 text-sm mb-4">
                    Bucket sesuai keinginan dan kebutuhan Anda dengan berbagai pilihan isi yang menarik.
                </p>
                <div class="space-y-2 mb-5">
                    <div class="flex items-center gap-2 text-sm text-gray-600">
                        <i class="fas fa-check-circle text-green-500"></i>
                        <span>Banyak pilihan isi</span>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gray-600">
                        <i class="fas fa-check-circle text-green-500"></i>
                        <span>Desain custom</span>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gray-600">
                        <i class="fas fa-check-circle text-green-500"></i>
                        <span>Bisa untuk berbagai acara</span>
                    </div>
                </div>
                <a href="{{ route('booking.index') }}" class="block text-center bg-purple-50 text-purple-600 py-2 rounded-xl font-medium hover:bg-purple-100 transition">
                    Lihat Paket
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="mb-16">
    <div class="text-center mb-10">
        <span class="text-blue-600 font-semibold text-sm uppercase tracking-wider">Why Choose Us</span>
        <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mt-2">Mengapa Memilih Kami?</h2>
        <p class="text-gray-500 mt-3 max-w-2xl mx-auto">
            Kami memberikan layanan terbaik dengan kualitas premium untuk acara Anda
        </p>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="text-center p-5 bg-white rounded-xl shadow-sm hover:shadow-md transition">
            <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-clock text-blue-600 text-xl"></i>
            </div>
            <h4 class="font-semibold text-gray-800 mb-1">Tepat Waktu</h4>
            <p class="text-sm text-gray-500">Datang tepat waktu sesuai jadwal yang disepakati</p>
        </div>
        <div class="text-center p-5 bg-white rounded-xl shadow-sm hover:shadow-md transition">
            <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-medal text-green-600 text-xl"></i>
            </div>
            <h4 class="font-semibold text-gray-800 mb-1">Berkualitas</h4>
            <p class="text-sm text-gray-500">Pelayanan premium dengan standar tinggi</p>
        </div>
        <div class="text-center p-5 bg-white rounded-xl shadow-sm hover:shadow-md transition">
            <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-headset text-purple-600 text-xl"></i>
            </div>
            <h4 class="font-semibold text-gray-800 mb-1">Support 24/7</h4>
            <p class="text-sm text-gray-500">Layanan customer service siap membantu Anda</p>
        </div>
        <div class="text-center p-5 bg-white rounded-xl shadow-sm hover:shadow-md transition">
            <div class="w-14 h-14 bg-amber-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-tag text-amber-600 text-xl"></i>
            </div>
            <h4 class="font-semibold text-gray-800 mb-1">Harga Terjangkau</h4>
            <p class="text-sm text-gray-500">Harga kompetitif dengan kualitas terbaik</p>
        </div>
    </div>
</section>

<!-- Testimonial Section -->
<section class="mb-16">
    <div class="text-center mb-10">
        <span class="text-blue-600 font-semibold text-sm uppercase tracking-wider">Testimonials</span>
        <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mt-2">Apa Kata Mereka?</h2>
        <p class="text-gray-500 mt-3 max-w-2xl mx-auto">
            Testimoni dari customer yang sudah menggunakan layanan kami
        </p>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full flex items-center justify-center text-white font-bold">
                    A
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800">Andi Wijaya</h4>
                    <div class="flex text-yellow-400 text-sm">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                </div>
            </div>
            <p class="text-gray-600 text-sm">"MC-nya profesional banget! Acara wedding kami berjalan lancar. Terima kasih Tiles GTart!"</p>
        </div>
        
        <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-teal-500 rounded-full flex items-center justify-center text-white font-bold">
                    S
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800">Siti Nurhaliza</h4>
                    <div class="flex text-yellow-400 text-sm">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                </div>
            </div>
            <p class="text-gray-600 text-sm">"Parcel-nya cantik dan berkualitas. Pengiriman tepat waktu. Recommended!"</p>
        </div>
        
        <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center text-white font-bold">
                    B
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800">Budi Santoso</h4>
                    <div class="flex text-yellow-400 text-sm">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                </div>
            </div>
            <p class="text-gray-600 text-sm">"Bucket-nya keren banget! Sesuai dengan request. Pelayanan ramah dan cepat."</p>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl p-8 md:p-12 text-center">
    <h2 class="text-2xl md:text-3xl font-bold text-white mb-3">Siap Membuat Acara Anda Spesial?</h2>
    <p class="text-white/80 mb-6 max-w-lg mx-auto">
        Dapatkan penawaran terbaik untuk acara Anda bersama Tiles GTart System
    </p>
    @auth
        <a href="{{ route('booking.index') }}" class="inline-flex items-center gap-2 bg-white text-indigo-600 px-6 py-3 rounded-xl font-semibold hover:shadow-lg transition">
            <i class="fas fa-calendar-alt"></i>
            Booking Sekarang
            <i class="fas fa-arrow-right"></i>
        </a>
    @else
        <a href="{{ route('register') }}" class="inline-flex items-center gap-2 bg-white text-indigo-600 px-6 py-3 rounded-xl font-semibold hover:shadow-lg transition">
            <i class="fas fa-user-plus"></i>
            Daftar Sekarang
            <i class="fas fa-arrow-right"></i>
        </a>
    @endauth
</section>
@endsection