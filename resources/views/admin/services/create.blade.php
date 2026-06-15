@extends('layouts.app')

@section('title', 'Tambah Layanan Baru')

@section('content')
<div class="fade-in">
    <div class="max-w-3xl mx-auto">
        <!-- Header -->
        <div class="flex items-center gap-3 mb-6">
            <a href="{{ route('admin.services.index') }}" class="text-gray-500 hover:text-gray-700 transition">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Tambah Layanan Baru</h1>
                <p class="text-sm text-gray-500">Isi data layanan dengan lengkap</p>
            </div>
        </div>
        
        <!-- Form Card -->
        <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
            <div class="bg-gradient-to-r from-blue-500 to-purple-500 px-6 py-4">
                <div class="flex items-center gap-3">
                    <i class="fas fa-plus-circle text-white text-xl"></i>
                    <h2 class="text-lg font-semibold text-white">Form Tambah Layanan</h2>
                </div>
            </div>
            
            <div class="p-6">
                <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="space-y-5">
                        <!-- Nama Layanan -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-tag text-blue-500 mr-2"></i>Nama Layanan <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" value="{{ old('name') }}" 
                                   class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:border-blue-500 focus:outline-none transition @error('name') border-red-500 @enderror" 
                                   placeholder="Contoh: Bucket Snack, Parcel Lebaran" required>
                            @error('name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <!-- Tipe Layanan -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-layer-group text-blue-500 mr-2"></i>Tipe Layanan <span class="text-red-500">*</span>
                            </label>
                            <select name="type" class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:border-blue-500 focus:outline-none transition @error('type') border-red-500 @enderror" required>
                                <option value="">Pilih Tipe Layanan</option>
                                <option value="MC" {{ old('type') == 'MC' ? 'selected' : '' }}>🎤 MC (Master of Ceremony)</option>
                                <option value="Parcel" {{ old('type') == 'Parcel' ? 'selected' : '' }}>🎁 Parcel (Paket Hadiah)</option>
                                <option value="Bucket" {{ old('type') == 'Bucket' ? 'selected' : '' }}>📦 Bucket (Keranjang Hadiah)</option>
                            </select>
                            @error('type')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <!-- Deskripsi -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-align-left text-blue-500 mr-2"></i>Deskripsi <span class="text-red-500">*</span>
                            </label>
                            <textarea name="description" rows="5" class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:border-blue-500 focus:outline-none transition @error('description') border-red-500 @enderror" 
                                      placeholder="Jelaskan detail layanan, keunggulan, dan manfaat untuk customer" required>{{ old('description') }}</textarea>
                            @error('description')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <!-- Harga -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-money-bill-wave text-blue-500 mr-2"></i>Harga (Rp) <span class="text-red-500">*</span>
                                </label>
                                <input type="number" name="price" value="{{ old('price') }}" 
                                       class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:border-blue-500 focus:outline-none transition @error('price') border-red-500 @enderror" 
                                       placeholder="150000" required>
                                @error('price')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <!-- Gambar (Opsional) -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-image text-blue-500 mr-2"></i>Gambar Layanan <span class="text-gray-400 text-xs">(Opsional)</span>
                                </label>
                                <input type="file" name="image" accept="image/jpeg,image/jpg,image/png" 
                                       class="w-full border-2 border-dashed border-gray-300 rounded-xl px-4 py-3 focus:border-blue-500 focus:outline-none transition">
                                <p class="text-xs text-gray-400 mt-1">
                                    <i class="fas fa-info-circle mr-1"></i>Format: JPG, PNG (Max 2MB) - Tidak wajib diisi
                                </p>
                                @error('image')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Buttons -->
                        <div class="flex gap-3 pt-4">
                            <button type="submit" class="flex-1 bg-gradient-to-r from-blue-500 to-purple-500 text-white py-3 rounded-xl font-semibold hover:shadow-lg transition transform hover:scale-[1.02] flex items-center justify-center gap-2">
                                <i class="fas fa-save"></i>
                                Simpan Layanan
                            </button>
                            <a href="{{ route('admin.services.index') }}" class="flex-1 bg-gray-200 text-gray-700 py-3 rounded-xl font-semibold hover:bg-gray-300 transition text-center">
                                Batal
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Tips Card -->
        <div class="mt-6 bg-blue-50 border-l-4 border-blue-500 rounded-lg p-4">
            <div class="flex items-start gap-3">
                <i class="fas fa-lightbulb text-blue-500 text-xl"></i>
                <div>
                    <h4 class="font-semibold text-blue-800">💡 Tips Menambahkan Layanan</h4>
                    <ul class="text-sm text-blue-700 mt-1 space-y-1">
                        <li>• Gunakan nama yang jelas dan menarik untuk customer</li>
                        <li>• Deskripsi harus menjelaskan keunggulan layanan</li>
                        <li>• Harga yang kompetitif akan menarik lebih banyak customer</li>
                        <li>• Upload gambar tidak wajib, bisa diisi nanti saat edit</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection