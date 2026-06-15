@extends('layouts.app')

@section('title', 'Manage Services')

@section('content')
<div class="fade-in">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 mb-1">Manage Services</h1>
            <p class="text-gray-500">Kelola semua layanan MC, Parcel, dan Bucket</p>
        </div>
        <a href="{{ route('admin.services.create') }}" class="btn-premium text-white px-6 py-3 rounded-xl flex items-center gap-2 shadow-lg">
            <i class="fas fa-plus-circle text-lg"></i>
            <span>Tambah Layanan Baru</span>
        </a>
    </div>
    
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <div class="stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Total Layanan</p>
                    <p class="text-2xl font-bold gradient-text-premium">{{ $services->total() }}</p>
                </div>
                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-boxes text-blue-600"></i>
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">MC Services</p>
                    <p class="text-2xl font-bold text-blue-600">{{ $services->where('type', 'MC')->count() }}</p>
                </div>
                <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-microphone text-indigo-600"></i>
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Parcel Services</p>
                    <p class="text-2xl font-bold text-green-600">{{ $services->where('type', 'Parcel')->count() }}</p>
                </div>
                <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-gift text-green-600"></i>
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Bucket Services</p>
                    <p class="text-2xl font-bold text-purple-600">{{ $services->where('type', 'Bucket')->count() }}</p>
                </div>
                <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-box text-purple-600"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Filter Tabs -->
    <div class="flex flex-wrap gap-2 mb-6">
        <a href="?type=all" class="px-5 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ request('type', 'all') == 'all' ? 'bg-gradient-to-r from-blue-500 to-purple-500 text-white shadow-md' : 'bg-white text-gray-600 hover:bg-gray-50 border border-gray-200' }}">
            <i class="fas fa-th-large mr-2"></i>Semua
        </a>
        <a href="?type=MC" class="px-5 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ request('type') == 'MC' ? 'bg-gradient-to-r from-blue-500 to-indigo-500 text-white shadow-md' : 'bg-white text-gray-600 hover:bg-gray-50 border border-gray-200' }}">
            <i class="fas fa-microphone mr-2"></i>MC
        </a>
        <a href="?type=Parcel" class="px-5 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ request('type') == 'Parcel' ? 'bg-gradient-to-r from-green-500 to-emerald-500 text-white shadow-md' : 'bg-white text-gray-600 hover:bg-gray-50 border border-gray-200' }}">
            <i class="fas fa-gift mr-2"></i>Parcel
        </a>
        <a href="?type=Bucket" class="px-5 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ request('type') == 'Bucket' ? 'bg-gradient-to-r from-purple-500 to-pink-500 text-white shadow-md' : 'bg-white text-gray-600 hover:bg-gray-50 border border-gray-200' }}">
            <i class="fas fa-box mr-2"></i>Bucket
        </a>
    </div>
    
    <!-- Services Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @foreach($services as $service)
        <div class="group bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden">
            <!-- Image -->
            <div class="relative h-48 overflow-hidden">
                @if($service->image)
                    <img src="{{ Storage::url($service->image) }}" alt="{{ $service->name }}" 
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                @else
                    <div class="w-full h-full bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                        <i class="fas fa-image text-5xl text-gray-400"></i>
                    </div>
                @endif
                
                <!-- Type Badge -->
                <div class="absolute top-3 left-3">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold shadow-md
                        @if($service->type == 'MC') bg-gradient-to-r from-blue-500 to-indigo-500 text-white
                        @elseif($service->type == 'Parcel') bg-gradient-to-r from-green-500 to-emerald-500 text-white
                        @else bg-gradient-to-r from-purple-500 to-pink-500 text-white
                        @endif">
                        <i class="fas 
                            @if($service->type == 'MC') fa-microphone
                            @elseif($service->type == 'Parcel') fa-gift
                            @else fa-box
                            @endif mr-1"></i>
                        {{ $service->type }}
                    </span>
                </div>
                
                <!-- Status Badge -->
                <div class="absolute top-3 right-3">
                    <form action="{{ route('admin.services.toggle', $service) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="px-2 py-1 rounded-full text-xs font-semibold backdrop-blur-sm
                            {{ $service->is_active ? 'bg-green-500 text-white' : 'bg-red-500 text-white' }}">
                            <i class="fas {{ $service->is_active ? 'fa-check-circle' : 'fa-times-circle' }} mr-1"></i>
                            {{ $service->is_active ? 'Active' : 'Inactive' }}
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Content -->
            <div class="p-5">
                <h3 class="text-lg font-bold text-gray-800 mb-1 line-clamp-1">{{ $service->name }}</h3>
                <p class="text-gray-500 text-sm mb-3 line-clamp-2">{{ Str::limit($service->description, 70) }}</p>
                
                <!-- Price -->
                <div class="mb-4">
                    <span class="text-xs text-gray-400">Harga</span>
                    <p class="text-xl font-bold gradient-text-premium">Rp {{ number_format($service->price, 0, ',', '.') }}</p>
                </div>
                
                <!-- Actions -->
                <div class="flex gap-2">
                    <a href="{{ route('admin.services.edit', $service) }}" 
                       class="flex-1 bg-amber-500 hover:bg-amber-600 text-white py-2 rounded-xl text-sm font-medium transition flex items-center justify-center gap-1">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white py-2 rounded-xl text-sm font-medium transition flex items-center justify-center gap-1"
                                onclick="return confirm('Yakin ingin menghapus layanan {{ $service->name }}?')">
                            <i class="fas fa-trash-alt"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    
    <!-- Empty State -->
    @if($services->isEmpty())
    <div class="text-center py-16">
        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-box-open text-4xl text-gray-400"></i>
        </div>
        <h3 class="text-xl font-semibold text-gray-600 mb-2">Belum ada layanan</h3>
        <p class="text-gray-500 mb-6">Tambahkan layanan baru untuk mulai menjual</p>
        <a href="{{ route('admin.services.create') }}" class="btn-premium text-white px-6 py-3 rounded-xl inline-flex items-center gap-2">
            <i class="fas fa-plus-circle"></i> Tambah Layanan Pertama
        </a>
    </div>
    @endif
    
    <!-- Pagination -->
    <div class="mt-8">
        {{ $services->appends(request()->query())->links() }}
    </div>
</div>

<style>
    .line-clamp-1 {
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endsection