<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Giriş - Marmaris Tours</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Google Fonts - Poppins -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        
        * {
            font-family: 'Poppins', sans-serif;
        }
        
        /* Animasyonlu gradient arka plan */
        .animated-bg {
            background: linear-gradient(-45deg, #0066CC, #667eea, #764ba2, #0066CC);
            background-size: 400% 400%;
            animation: gradient 15s ease infinite;
        }
        
        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        /* Floating animasyonu */
        .float {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        /* Input focus efekti */
        .input-focus:focus {
            box-shadow: 0 0 0 3px rgba(0, 102, 204, 0.3);
        }
        
        /* Buton hover efekti */
        .btn-hover {
            transition: all 0.3s ease;
        }
        
        .btn-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 102, 204, 0.3);
        }
        
        /* Glassmorphism efekti */
        .glass {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
    </style>
</head>
<body class="animated-bg min-h-screen flex items-center justify-center p-4">
    
    <!-- Dekoratif elementler -->
    <div class="absolute top-10 left-10 text-white/20 text-9xl float">
        <i class="fas fa-umbrella-beach"></i>
    </div>
    <div class="absolute bottom-10 right-10 text-white/20 text-8xl float" style="animation-delay: -3s;">
        <i class="fas fa-ship"></i>
    </div>
    <div class="absolute top-1/4 right-1/4 text-white/10 text-6xl float" style="animation-delay: -1.5s;">
        <i class="fas fa-sun"></i>
    </div>
    
    <!-- Login kartı -->
    <div class="glass rounded-3xl shadow-2xl w-full max-w-md overflow-hidden">
        
        <!-- Üst kısım - Logo ve başlık -->
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 p-8 text-center">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-white/20 rounded-2xl mb-4">
                <i class="fas fa-umbrella-beach text-white text-4xl"></i>
            </div>
            <h1 class="text-2xl font-bold text-white">Marmaris Tours</h1>
            <p class="text-white/80 text-sm mt-1">Admin Panel</p>
        </div>
        
        <!-- Form kısmı -->
        <div class="p-8">
            
            <!-- Hata mesajları -->
            @if ($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <span class="text-sm">{{ $errors->first() }}</span>
                    </div>
                </div>
            @endif
            
            <!-- Session Status -->
            @if (session('status'))
                <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        <span class="text-sm">{{ session('status') }}</span>
                    </div>
                </div>
            @endif
            
            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <!-- Email alanı -->
                <div class="mb-5">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-envelope mr-2 text-blue-600"></i>E-posta Adresi
                    </label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="{{ old('email') }}"
                        required 
                        autofocus
                        autocomplete="username"
                        placeholder="admin@marmaristours.com"
                        class="input-focus w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-blue-500 transition-all"
                    >
                </div>
                
                <!-- Şifre alanı -->
                <div class="mb-5">
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-lock mr-2 text-blue-600"></i>Şifre
                    </label>
                    <div class="relative">
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            required
                            autocomplete="current-password"
                            placeholder="••••••••"
                            class="input-focus w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-blue-500 transition-all pr-12"
                        >
                        <!-- Şifre göster/gizle butonu -->
                        <button 
                            type="button" 
                            onclick="togglePassword()"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition"
                        >
                            <i class="fas fa-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Beni hatırla ve şifremi unuttum -->
                <div class="flex items-center justify-between mb-6">
                    <label class="flex items-center cursor-pointer">
                        <input 
                            type="checkbox" 
                            name="remember" 
                            id="remember_me"
                            class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                        >
                        <span class="ml-2 text-sm text-gray-600">Beni hatırla</span>
                    </label>
                    
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:text-blue-800 transition">
                            Şifremi unuttum
                        </a>
                    @endif
                </div>
                
                <!-- Giriş butonu -->
                <button 
                    type="submit" 
                    class="btn-hover w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 px-6 rounded-xl font-semibold text-lg"
                >
                    <i class="fas fa-sign-in-alt mr-2"></i>Giriş Yap
                </button>
            </form>
            
            <!-- Alt bilgi -->
            <div class="mt-8 pt-6 border-t border-gray-200 text-center">
                <p class="text-sm text-gray-500">
                    <i class="fas fa-shield-alt mr-1"></i>
                    Güvenli bağlantı ile korunmaktadır
                </p>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <div class="absolute bottom-4 text-center text-white/60 text-sm">
        &copy; {{ date('Y') }} Marmaris Tours. Tüm hakları saklıdır.
    </div>
    
    <!-- Şifre göster/gizle script -->
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>
