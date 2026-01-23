<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Giriş - Marmaris Tours</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts - Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * { font-family: 'Inter', sans-serif; }
    </style>
    
    <!-- Tailwind Config -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        dark: {
                            900: '#0f0f1a',
                            800: '#1a1a2e',
                            700: '#252540',
                            600: '#2d2d4a',
                        },
                        accent: '#7c3aed'
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-600 min-h-screen flex items-center justify-center p-4">
    
    <!-- Ana Container -->
    <div class="bg-dark-800 rounded-3xl shadow-2xl overflow-hidden flex w-full max-w-5xl">
        
        <!-- Sol Taraf - Görsel ve Slogan -->
        <div class="hidden lg:flex lg:w-1/2 bg-dark-900 p-8 flex-col justify-between relative">
            
            <!-- Logo ve Siteye Dön -->
            <div class="flex items-center justify-between">
                <div class="text-white text-2xl font-bold tracking-wider">
                    MARMARIS
                </div>
                <a href="{{ url('/') }}" class="flex items-center gap-2 text-sm text-gray-300 border border-gray-600 rounded-full px-4 py-2 hover:bg-dark-700 transition">
                    Siteye Dön
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>
            
            <!-- Görsel -->
            <div class="flex-1 flex items-center justify-center py-8">
                <div class="relative w-full max-w-sm">
                    <img 
                        src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=600&h=800&fit=crop" 
                        alt="Marmaris Beach" 
                        class="rounded-2xl shadow-2xl w-full h-80 object-cover"
                    >
                    <!-- Gradient overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-purple-900/50 to-transparent rounded-2xl"></div>
                </div>
            </div>
            
            <!-- Slogan -->
            <div class="text-center">
                <h2 class="text-white text-2xl font-light mb-2">Unutulmaz Anlar,</h2>
                <h2 class="text-white text-2xl font-semibold">Eşsiz Deneyimler</h2>
                
                <!-- Dots indicator -->
                <div class="flex justify-center gap-2 mt-6">
                    <span class="w-2 h-2 bg-gray-600 rounded-full"></span>
                    <span class="w-2 h-2 bg-gray-600 rounded-full"></span>
                    <span class="w-6 h-2 bg-accent rounded-full"></span>
                </div>
            </div>
        </div>
        
        <!-- Sağ Taraf - Login Form -->
        <div class="w-full lg:w-1/2 p-8 md:p-12">
            
            <!-- Başlık -->
            <div class="mb-8">
                <h1 class="text-white text-3xl font-semibold mb-2">Hoş Geldiniz</h1>
                <p class="text-gray-400">Admin paneline giriş yapın</p>
            </div>
            
            <!-- Hata Mesajları -->
            @if ($errors->any())
                <div class="bg-red-500/10 border border-red-500/50 text-red-400 px-4 py-3 rounded-lg mb-6 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif
            
            @if (session('status'))
                <div class="bg-green-500/10 border border-green-500/50 text-green-400 px-4 py-3 rounded-lg mb-6 text-sm">
                    {{ session('status') }}
                </div>
            @endif
            
            <!-- Form -->
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                
                <!-- Email -->
                <div>
                    <input 
                        type="email" 
                        name="email" 
                        value="{{ old('email') }}"
                        placeholder="E-posta"
                        required
                        autofocus
                        class="w-full bg-dark-700 border border-dark-600 text-white placeholder-gray-500 rounded-lg px-4 py-3.5 focus:outline-none focus:border-accent focus:ring-1 focus:ring-accent transition"
                    >
                </div>
                
                <!-- Password -->
                <div class="relative">
                    <input 
                        type="password" 
                        name="password" 
                        id="password"
                        placeholder="Şifre"
                        required
                        class="w-full bg-dark-700 border border-dark-600 text-white placeholder-gray-500 rounded-lg px-4 py-3.5 pr-12 focus:outline-none focus:border-accent focus:ring-1 focus:ring-accent transition"
                    >
                    <button 
                        type="button" 
                        onclick="togglePassword()"
                        class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-300 transition"
                    >
                        <svg id="eyeIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>
                
                <!-- Remember Me -->
                <div class="flex items-center">
                    <input 
                        type="checkbox" 
                        name="remember" 
                        id="remember"
                        class="w-4 h-4 bg-dark-700 border-dark-600 rounded text-accent focus:ring-accent focus:ring-offset-0"
                    >
                    <label for="remember" class="ml-2 text-gray-400 text-sm">Beni hatırla</label>
                </div>
                
                <!-- Submit Button -->
                <button 
                    type="submit" 
                    class="w-full bg-accent hover:bg-purple-600 text-white font-medium py-3.5 rounded-lg transition duration-200"
                >
                    Giriş Yap
                </button>
            </form>
            
            <!-- Divider -->
            <div class="flex items-center my-8">
                <div class="flex-1 border-t border-dark-600"></div>
                <span class="px-4 text-gray-500 text-sm">veya</span>
                <div class="flex-1 border-t border-dark-600"></div>
            </div>
            
            <!-- Şifremi Unuttum -->
            <div class="text-center">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-gray-400 hover:text-accent text-sm transition">
                        Şifrenizi mi unuttunuz?
                    </a>
                @endif
            </div>
            
            <!-- Footer -->
            <div class="mt-12 pt-6 border-t border-dark-600 text-center">
                <p class="text-gray-500 text-xs">
                    &copy; {{ date('Y') }} Marmaris Tours. Tüm hakları saklıdır.
                </p>
            </div>
        </div>
    </div>
    
    <!-- Password Toggle Script -->
    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('eyeIcon');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                `;
            } else {
                input.type = 'password';
                icon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                `;
            }
        }
    </script>
</body>
</html>
