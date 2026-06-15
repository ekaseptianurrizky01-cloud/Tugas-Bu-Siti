@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="fade-in">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Profil Saya</h1>
            <p class="text-gray-500">Kelola informasi akun dan alamat pengiriman Anda</p>
            <div class="w-24 h-1 bg-gradient-to-r from-blue-500 to-purple-500 mx-auto mt-4 rounded-full"></div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Informasi Akun -->
            <div class="bg-white rounded-2xl shadow-sm p-6">
                <div class="flex items-center gap-3 mb-4 pb-3 border-b border-gray-100">
                    <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-500 rounded-xl flex items-center justify-center">
                        <i class="fas fa-user text-white"></i>
                    </div>
                    <h3 class="font-semibold text-gray-800">Informasi Akun</h3>
                </div>
                
                <div class="space-y-4">
                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                        <i class="fas fa-user-circle text-gray-400 text-xl"></i>
                        <div>
                            <p class="text-xs text-gray-400">Nama Lengkap</p>
                            <p class="font-semibold text-gray-800">{{ auth()->user()->name }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                        <i class="fas fa-envelope text-gray-400 text-xl"></i>
                        <div>
                            <p class="text-xs text-gray-400">Email</p>
                            <p class="font-semibold text-gray-800">{{ auth()->user()->email }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                        <i class="fas fa-calendar text-gray-400 text-xl"></i>
                        <div>
                            <p class="text-xs text-gray-400">Bergabung Sejak</p>
                            <p class="font-semibold text-gray-800">{{ auth()->user()->created_at->format('d F Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Form Edit Profil -->
            <div class="bg-white rounded-2xl shadow-sm p-6">
                <div class="flex items-center gap-3 mb-4 pb-3 border-b border-gray-100">
                    <div class="w-10 h-10 bg-gradient-to-r from-green-500 to-teal-500 rounded-xl flex items-center justify-center">
                        <i class="fas fa-edit text-white"></i>
                    </div>
                    <h3 class="font-semibold text-gray-800">Edit Profil</h3>
                </div>
                
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PATCH')
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" 
                                   class="input-premium w-full" required>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Nomor Telepon</label>
                            <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}" 
                                   class="input-premium w-full" placeholder="0812-3456-7890">
                            <p class="text-xs text-gray-400 mt-1">Digunakan untuk keperluan pengiriman</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat Lengkap</label>
                            <textarea name="address" rows="2" class="input-premium w-full" 
                                      placeholder="Jalan, Nomor Rumah, RT/RW">{{ old('address', auth()->user()->address) }}</textarea>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Kota</label>
                                <input type="text" name="city" value="{{ old('city', auth()->user()->city) }}" 
                                       class="input-premium w-full" placeholder="Kota">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Provinsi</label>
                                <input type="text" name="province" value="{{ old('province', auth()->user()->province) }}" 
                                       class="input-premium w-full" placeholder="Provinsi">
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Kode Pos</label>
                            <input type="text" name="postal_code" value="{{ old('postal_code', auth()->user()->postal_code) }}" 
                                   class="input-premium w-full" placeholder="Kode Pos">
                        </div>
                        
                        <button type="submit" class="w-full bg-gradient-to-r from-green-500 to-teal-500 text-white py-2 rounded-xl font-semibold hover:shadow-lg transition">
                            <i class="fas fa-save mr-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Alamat Tersimpan -->
        <div class="mt-6 bg-white rounded-2xl shadow-sm p-6">
            <div class="flex items-center gap-3 mb-4 pb-3 border-b border-gray-100">
                <div class="w-10 h-10 bg-gradient-to-r from-orange-500 to-red-500 rounded-xl flex items-center justify-center">
                    <i class="fas fa-map-marker-alt text-white"></i>
                </div>
                <h3 class="font-semibold text-gray-800">Alamat Tersimpan</h3>
            </div>
            
            <div class="p-4 bg-gradient-to-r from-blue-50 to-purple-50 rounded-xl">
                <div class="flex items-start gap-3">
                    <i class="fas fa-location-dot text-blue-500 text-xl mt-1"></i>
                    <div>
                        <p class="font-semibold text-gray-800">Alamat Pengiriman</p>
                        <p class="text-gray-600 text-sm mt-1">
                            {{ auth()->user()->full_address }}
                        </p>
                        @if(!auth()->user()->address && !auth()->user()->city)
                            <p class="text-yellow-600 text-sm mt-2">
                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                Anda belum mengisi alamat lengkap. Silakan lengkapi alamat untuk memudahkan pengiriman.
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Ganti Password -->
        <div class="mt-6 bg-white rounded-2xl shadow-sm p-6">
            <div class="flex items-center gap-3 mb-4 pb-3 border-b border-gray-100">
                <div class="w-10 h-10 bg-gradient-to-r from-red-500 to-pink-500 rounded-xl flex items-center justify-center">
                    <i class="fas fa-lock text-white"></i>
                </div>
                <h3 class="font-semibold text-gray-800">Ganti Password</h3>
            </div>
            
            <form action="{{ route('password.update') }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Password Saat Ini</label>
                        <input type="password" name="current_password" class="input-premium w-full" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Password Baru</label>
                        <input type="password" name="password" class="input-premium w-full" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="input-premium w-full" required>
                    </div>
                </div>
                
                <button type="submit" class="mt-4 bg-gradient-to-r from-red-500 to-pink-500 text-white px-6 py-2 rounded-xl font-semibold hover:shadow-lg transition">
                    <i class="fas fa-key mr-2"></i>Update Password
                </button>
            </form>
        </div>
    </div>
</div>
@endsection