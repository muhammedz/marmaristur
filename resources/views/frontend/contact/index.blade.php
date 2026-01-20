@extends('frontend.layouts.app')

@section('title', __('messages.contact') . ' - Marmaris Tours')

@section('content')
<div class="bg-gradient-to-r from-blue-600 to-purple-600 py-16">
    <div class="container mx-auto px-4 text-center text-white">
        <h1 class="text-5xl font-bold mb-4">{{ __('messages.contact') }}</h1>
        <p class="text-xl">Bizimle iletişime geçin, size yardımcı olmaktan mutluluk duyarız</p>
    </div>
</div>

<div class="container mx-auto px-4 py-16">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        <!-- İletişim Formu -->
        <div>
            <h2 class="text-3xl font-bold mb-6">Bize Mesaj Gönderin</h2>
            
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif
            
            <form action="{{ route('contact.store', ['locale' => app()->getLocale()]) }}" method="POST" class="space-y-4">
                @csrf
                
                <div>
                    <label class="block font-semibold mb-2">{{ __('messages.name') }} *</label>
                    <input type="text" name="name" required
                           class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:border-blue-500">
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block font-semibold mb-2">{{ __('messages.email') }} *</label>
                    <input type="email" name="email" required
                           class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:border-blue-500">
                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block font-semibold mb-2">{{ __('messages.phone') }}</label>
                    <input type="tel" name="phone"
                           class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:border-blue-500">
                </div>
                
                <div>
                    <label class="block font-semibold mb-2">Konu *</label>
                    <input type="text" name="subject" required
                           class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:border-blue-500">
                    @error('subject')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block font-semibold mb-2">Mesajınız *</label>
                    <textarea name="message" rows="6" required
                              class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:border-blue-500"></textarea>
                    @error('message')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <button type="submit" class="btn-primary text-white px-8 py-4 rounded-lg font-bold text-lg w-full">
                    <i class="fas fa-paper-plane mr-2"></i> Gönder
                </button>
            </form>
        </div>
        
        <!-- İletişim Bilgileri -->
        <div>
            <h2 class="text-3xl font-bold mb-6">İletişim Bilgileri</h2>
            
            <div class="space-y-6">
                <div class="bg-white rounded-xl shadow-lg p-6 card-hover">
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-map-marker-alt text-blue-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg mb-1">Adres</h3>
                            <p class="text-gray-600">Marmaris, Muğla<br>Türkiye</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl shadow-lg p-6 card-hover">
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-phone text-green-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg mb-1">Telefon</h3>
                            <p class="text-gray-600">
                                <a href="tel:+902521234567" class="hover:text-blue-600">+90 252 123 45 67</a>
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl shadow-lg p-6 card-hover">
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-envelope text-purple-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg mb-1">E-posta</h3>
                            <p class="text-gray-600">
                                <a href="mailto:info@marmaristours.com" class="hover:text-blue-600">info@marmaristours.com</a>
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white card-hover">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fab fa-whatsapp text-white text-2xl"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-lg mb-1">WhatsApp</h3>
                            <p class="text-green-100">Hızlı iletişim için</p>
                        </div>
                        <a href="https://wa.me/905XXXXXXXXX" target="_blank" 
                           class="bg-white text-green-600 px-6 py-2 rounded-lg font-bold hover:bg-green-50 transition">
                            Mesaj Gönder
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="mt-8">
                <h3 class="font-bold text-xl mb-4">Çalışma Saatleri</h3>
                <div class="bg-gray-50 rounded-xl p-6">
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Pazartesi - Cuma:</span>
                            <span class="font-semibold">09:00 - 18:00</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Cumartesi:</span>
                            <span class="font-semibold">09:00 - 14:00</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Pazar:</span>
                            <span class="font-semibold text-red-600">Kapalı</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Harita -->
    <div class="mt-16">
        <h2 class="text-3xl font-bold mb-6 text-center">Bizi Haritada Bulun</h2>
        <div class="rounded-2xl overflow-hidden shadow-2xl">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d102134.14793734488!2d28.174285!3d36.855!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14c73f6f3e1a5c3d%3A0x3e0b0b0b0b0b0b0b!2sMarmaris%2C%20Mu%C4%9Fla!5e0!3m2!1str!2str!4v1234567890"
                width="100%" 
                height="450" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy">
            </iframe>
        </div>
    </div>
</div>
@endsection
