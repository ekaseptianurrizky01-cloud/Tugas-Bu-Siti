<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Tiles GTart System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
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
        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
    </style>
</head>
<body class="flex items-center justify-center p-4">
    <div class="login-card max-w-md w-full p-8" data-aos="fade-up">
        <div class="text-center mb-8">
            <div class="w-20 h-20 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                <i class="fas fa-microphone-alt text-white text-3xl"></i>
            </div>
            <h1 class="text-3xl font-bold gradient-text">Tiles GTart System</h1>
            <p class="text-gray-500 mt-2">Silakan login untuk melanjutkan</p>
        </div>
        
        @if($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 rounded-lg p-4 mb-6">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle text-red-500 mr-3"></i>
                    <p class="text-red-700 text-sm">{{ $errors->first() }}</p>
                </div>
            </div>
        @endif
        
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-5">
                <label class="block text-gray-700 font-semibold mb-2">
                    <i class="fas fa-envelope mr-2 text-indigo-600"></i>Email Address
                </label>
                <input type="email" name="email" value="{{ old('email') }}" 
                       class="input-field w-full rounded-xl px-4 py-3"
                       placeholder="admin@mcbooking.com" required autofocus>
            </div>
            
            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">
                    <i class="fas fa-lock mr-2 text-indigo-600"></i>Password
                </label>
                <input type="password" name="password" 
                       class="input-field w-full rounded-xl px-4 py-3"
                       placeholder="••••••••" required>
            </div>
            
            <button type="submit" class="btn-login w-full text-white py-3 rounded-xl font-semibold text-lg">
                <i class="fas fa-sign-in-alt mr-2"></i>Login
            </button>
        </form>
        
        <div class="mt-6 text-center">
            <p class="text-gray-600">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="text-indigo-600 font-semibold hover:underline">Daftar Sekarang</a>
            </p>
        </div>
        
        <div class="mt-8 pt-6 border-t border-gray-200">
            <div class="text-center text-sm text-gray-500">
                <p class="font-semibold text-gray-600 mb-2">📋 Demo Akun</p>
                <div class="bg-gray-50 rounded-lg p-3 text-left">
                    <p class="text-xs"><span class="font-medium">Admin:</span> admin@mcbooking.com / admin123</p>
                    <p class="text-xs mt-1"><span class="font-medium">Customer:</span> customer@example.com / password123</p>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script> AOS.init({ duration: 1000 }); </script>
</body>
</html>