<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Tiles GTart System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .register-card {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 30px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        .input-field {
            transition: all 0.3s ease;
            border: 2px solid #e2e8f0;
        }
        .input-field:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            outline: none;
        }
        .btn-register {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s ease;
        }
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
    </style>
</head>
<body class="flex items-center justify-center p-4">
    <div class="register-card max-w-2xl w-full p-8">
        <div class="text-center mb-8">
            <div class="w-20 h-20 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                <i class="fas fa-microphone-alt text-white text-3xl"></i>
            </div>
            <h1 class="text-3xl font-bold gradient-text">Buat Akun Baru</h1>
            <p class="text-gray-500 mt-2">Isi data diri Anda dengan lengkap</p>
        </div>
        
        @if($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 rounded-lg p-4 mb-6">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle text-red-500 mr-3"></i>
                    <div>
                        @foreach($errors->all() as $error)
                            <p class="text-red-700 text-sm">{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
        
        <form method="POST" action="{{ route('register') }}">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Nama Lengkap -->
                <div class="md:col-span-2">
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-user mr-2 text-indigo-600"></i>Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}" 
                           class="input-field w-full rounded-xl px-4 py-3"
                           placeholder="Masukkan nama lengkap" required autofocus>
                </div>
                
                <!-- Email -->
                <div class="md:col-span-2">
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-envelope mr-2 text-indigo-600"></i>Email <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}" 
                           class="input-field w-full rounded-xl px-4 py-3"
                           placeholder="contoh@email.com" required>
                </div>
                
                <!-- Password -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-lock mr-2 text-indigo-600"></i>Password <span class="text-red-500">*</span>
                    </label>
                    <input type="password" name="password" 
                           class="input-field w-full rounded-xl px-4 py-3"
                           placeholder="Minimal 6 karakter" required>
                </div>
                
                <!-- Konfirmasi Password -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-check-circle mr-2 text-indigo-600"></i>Konfirmasi Password <span class="text-red-500">*</span>
                    </label>
                    <input type="password" name="password_confirmation" 
                           class="input-field w-full rounded-xl px-4 py-3"
                           placeholder="Ulangi password" required>
                </div>
            </div>
            
            <!-- Informasi Alamat -->
            <div class="mt-6 pt-4 border-t border-gray-200">
                <div class="flex items-center gap-2 mb-4">
                    <i class="fas fa-map-marker-alt text-indigo-600"></i>
                    <h3 class="font-semibold text-gray-800">Informasi Alamat</h3>
                    <span class="text-xs text-gray-400">(Opsional, bisa diisi nanti)</span>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Telepon -->
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-phone mr-2 text-indigo-600"></i>Nomor Telepon
                        </label>
                        <input type="text" name="phone" value="{{ old('phone') }}" 
                               class="input-field w-full rounded-xl px-4 py-3"
                               placeholder="0812-3456-7890">
                    </div>
                    
                    <!-- Kode Pos -->
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-mail-bulk mr-2 text-indigo-600"></i>Kode Pos
                        </label>
                        <input type="text" name="postal_code" value="{{ old('postal_code') }}" 
                               class="input-field w-full rounded-xl px-4 py-3"
                               placeholder="Kode Pos">
                    </div>
                    
                    <!-- Alamat -->
                    <div class="md:col-span-2">
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-road mr-2 text-indigo-600"></i>Alamat Lengkap
                        </label>
                        <textarea name="address" rows="2" class="input-field w-full rounded-xl px-4 py-3" 
                                  placeholder="Jalan, Nomor Rumah, RT/RW">{{ old('address') }}</textarea>
                    </div>
                    
                    <!-- Kota -->
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-city mr-2 text-indigo-600"></i>Kota
                        </label>
                        <input type="text" name="city" value="{{ old('city') }}" 
                               class="input-field w-full rounded-xl px-4 py-3"
                               placeholder="Kota">
                    </div>
                    
                    <!-- Provinsi -->
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-globe mr-2 text-indigo-600"></i>Provinsi
                        </label>
                        <input type="text" name="province" value="{{ old('province') }}" 
                               class="input-field w-full rounded-xl px-4 py-3"
                               placeholder="Provinsi">
                    </div>
                </div>
            </div>
            
            <button type="submit" class="btn-register w-full text-white py-3 rounded-xl font-semibold text-lg mt-6">
                <i class="fas fa-user-plus mr-2"></i>Daftar Sekarang
            </button>
        </form>
        
        <div class="mt-6 text-center">
            <p class="text-gray-600">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="text-indigo-600 font-semibold hover:underline">Login Sekarang</a>
            </p>
        </div>
    </div>
</body>
</html>