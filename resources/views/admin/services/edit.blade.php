@extends('layouts.app')

@section('title', 'Edit Layanan')

@section('content')
<div class="fade-in">
    <div class="max-w-3xl mx-auto">
        <!-- Header -->
        <div class="flex items-center gap-3 mb-6">
            <a href="{{ route('admin.services.index') }}" class="text-gray-500 hover:text-gray-700 transition">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Edit Layanan</h1>
                <p class="text-sm text-gray-500">Ubah data layanan yang sudah ada</p>
            </div>
        </div>
        
        <!-- Form Card -->
        <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
            <div class="bg-gradient-to-r from-yellow-500 to-orange-500 px-6 py-4">
                <div class="flex items-center gap-3">
                    <i class="fas fa-edit text-white text-xl"></i>
                    <h2 class="text-lg font-semibold text-white">Edit: {{ $service->name }}</h2>
                </div>
            </div>
            
            <div class="p-6">
                <form action="{{ route('admin.services.update', $service) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="space-y-5">
                        <!-- Nama Layanan -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-tag text-yellow-500 mr-2"></i>Nama Layanan <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" value="{{ old('name', $service->name) }}" 
                                   class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:border-yellow-500 focus:outline-none transition" required>
                        </div>
                        
                        <!-- Tipe Layanan -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-layer-group text-yellow-500 mr-2"></i>Tipe Layanan <span class="text-red-500">*</span>
                            </label>
                            <select name="type" class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:border-yellow-500 focus:outline-none transition" required>
                                <option value="MC" {{ $service->type == 'MC' ? 'selected' : '' }}>🎤 MC (Master of Ceremony)</option>
                                <option value="Parcel" {{ $service->type == 'Parcel' ? 'selected' : '' }}>🎁 Parcel (Paket Hadiah)</option>
                                <option value="Bucket" {{ $service->type == 'Bucket' ? 'selected' : '' }}>📦 Bucket (Keranjang Hadiah)</option>
                            </select>
                        </div>
                        
                        <!-- Deskripsi -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-align-left text-yellow-500 mr-2"></i>Deskripsi <span class="text-red-500">*</span>
                            </label>
                            <textarea name="description" rows="5" class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:border-yellow-500 focus:outline-none transition" required>{{ old('description', $service->description) }}</textarea>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <!-- Harga -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-money-bill-wave text-yellow-500 mr-2"></i>Harga (Rp) <span class="text-red-500">*</span>
                                </label>
                                <input type="number" name="price" value="{{ old('price', $service->price) }}" 
                                       class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:border-yellow-500 focus:outline-none transition" required>
                            </div>
                            
                            <!-- Gambar -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-image text-yellow-500 mr-2"></i>Gambar Layanan <span class="text-gray-400 text-xs">(Opsional)</span>
                                </label>
                                @if($service->image)
                                <div class="mb-2">
                                    <img src="{{ Storage::url($service->image) }}" class="w-20 h-20 object-cover rounded-lg">
                                    <p class="text-xs text-gray-400 mt-1">Gambar saat ini</p>
                                </div>
                                @endif
                                <input type="file" name="image" accept="image/jpeg,image/jpg,image/png" 
                                       class="w-full border-2 border-dashed border-gray-300 rounded-xl px-4 py-3 focus:border-yellow-500 focus:outline-none transition">
                                <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG (Max 2MB) - Kosongkan jika tidak ingin mengubah gambar</p>
                            </div>
                        </div>
                        
                        <!-- Buttons -->
                        <div class="flex gap-3 pt-4">
                            <button type="submit" class="flex-1 bg-gradient-to-r from-yellow-500 to-orange-500 text-white py-3 rounded-xl font-semibold hover:shadow-lg transition transform hover:scale-[1.02] flex items-center justify-center gap-2">
                                <i class="fas fa-save"></i>
                                Update Layanan
                            </button>
                            <a href="{{ route('admin.services.index') }}" class="flex-1 bg-gray-200 text-gray-700 py-3 rounded-xl font-semibold hover:bg-gray-300 transition text-center">
                                Batal
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection