<footer class="bg-gray-900 text-white">
    <!-- Why Choose Us - Compact -->
    <div class="py-12 border-b border-gray-800">
        <div class="max-w-7xl mx-auto px-4 md:px-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="text-center">
                    <div class="w-14 h-14 bg-primary-500/20 border border-primary-500/30 rounded-xl flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-shield-alt text-xl text-primary-400"></i>
                    </div>
                    <h3 class="font-semibold text-sm">Güvenli & Sigortalı</h3>
                </div>
                <div class="text-center">
                    <div class="w-14 h-14 bg-green-500/20 border border-green-500/30 rounded-xl flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-tag text-xl text-green-400"></i>
                    </div>
                    <h3 class="font-semibold text-sm">En İyi Fiyat</h3>
                </div>
                <div class="text-center">
                    <div class="w-14 h-14 bg-purple-500/20 border border-purple-500/30 rounded-xl flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-headset text-xl text-purple-400"></i>
                    </div>
                    <h3 class="font-semibold text-sm">7/24 Destek</h3>
                </div>
                <div class="text-center">
                    <div class="w-14 h-14 bg-yellow-500/20 border border-yellow-500/30 rounded-xl flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-star text-xl text-yellow-400"></i>
                    </div>
                    <h3 class="font-semibold text-sm">Mükemmel Deneyim</h3>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer Content -->
    <div class="max-w-7xl mx-auto px-4 md:px-6 py-10">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
            <!-- Brand -->
            <div>
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-10 h-10 bg-primary-500 rounded-lg flex items-center justify-center">
                        <i class="fas fa-umbrella-beach text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold">Marmaris Tours</h3>
                </div>
                <p class="text-gray-400 mb-4 text-sm">Marmaris'te unutulmaz anılar biriktirin.</p>
                <div class="flex space-x-2">
                    <a href="#" class="w-8 h-8 bg-gray-800 hover:bg-primary-500 rounded-lg flex items-center justify-center transition-colors">
                        <i class="fab fa-facebook-f text-xs"></i>
                    </a>
                    <a href="#" class="w-8 h-8 bg-gray-800 hover:bg-pink-500 rounded-lg flex items-center justify-center transition-colors">
                        <i class="fab fa-instagram text-xs"></i>
                    </a>
                    <a href="#" class="w-8 h-8 bg-gray-800 hover:bg-green-500 rounded-lg flex items-center justify-center transition-colors">
                        <i class="fab fa-whatsapp text-xs"></i>
                    </a>
                </div>
            </div>
            
            <!-- Tours -->
            <div>
                <h4 class="font-semibold mb-3">{{ __('messages.tours') }}</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('tours.index', ['locale' => app()->getLocale()]) }}" class="text-gray-400 hover:text-white transition-colors">{{ __('messages.all_tours') }}</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Jeep Safari</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Tekne Turları</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Dalış</a></li>
                </ul>
            </div>
            
            <!-- Contact -->
            <div>
                <h4 class="font-semibold mb-3">{{ __('messages.contact') }}</h4>
                <ul class="space-y-2 text-sm">
                    <li class="flex items-center text-gray-400">
                        <i class="fas fa-map-marker-alt mr-2 text-primary-400"></i>
                        Marmaris, Muğla
                    </li>
                    <li class="flex items-center text-gray-400">
                        <i class="fas fa-phone mr-2 text-primary-400"></i>
                        <a href="tel:+902521234567" class="hover:text-white">+90 252 123 45 67</a>
                    </li>
                    <li class="flex items-center text-gray-400">
                        <i class="fas fa-envelope mr-2 text-primary-400"></i>
                        <a href="mailto:info@marmaristours.com" class="hover:text-white">info@marmaristours.com</a>
                    </li>
                </ul>
            </div>
            
            <!-- Newsletter -->
            <div>
                <h4 class="font-semibold mb-3">Bülten</h4>
                <p class="text-gray-400 mb-3 text-sm">Fırsatlardan haberdar olun!</p>
                <form class="flex gap-2">
                    <input type="email" placeholder="E-posta" 
                           class="flex-1 px-3 py-2 rounded-lg bg-gray-800 border border-gray-700 text-white text-sm focus:border-primary-500">
                    <button type="submit" class="btn-primary px-4 py-2 rounded-lg text-sm font-semibold">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Bottom Bar -->
        <div class="border-t border-gray-800 pt-6">
            <div class="flex flex-col md:flex-row justify-between items-center gap-3">
                <p class="text-gray-400 text-sm">&copy; {{ date('Y') }} Marmaris Tours</p>
                <div class="flex gap-4 text-sm">
                    <a href="{{ route('privacy', ['locale' => app()->getLocale()]) }}" class="text-gray-400 hover:text-white">{{ __('messages.privacy_policy') }}</a>
                    <a href="{{ route('terms', ['locale' => app()->getLocale()]) }}" class="text-gray-400 hover:text-white">{{ __('messages.terms_conditions') }}</a>
                </div>
            </div>
        </div>
    </div>
</footer>
