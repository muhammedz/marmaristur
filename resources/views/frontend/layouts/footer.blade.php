<footer class="bg-gray-900 text-white mt-20">
    <div class="container mx-auto px-4 py-16">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
            <div>
                <div class="flex items-center space-x-2 mb-4">
                    <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-umbrella-beach text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold">Marmaris Tours</h3>
                    </div>
                </div>
                <p class="text-gray-400 mb-4">Marmaris'te unutulmaz anılar biriktirin. En iyi turlar, en iyi fiyatlar!</p>
                <div class="flex space-x-3">
                    <a href="#" class="w-10 h-10 bg-gray-800 hover:bg-blue-600 rounded-lg flex items-center justify-center transition">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-gray-800 hover:bg-pink-600 rounded-lg flex items-center justify-center transition">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-gray-800 hover:bg-blue-400 rounded-lg flex items-center justify-center transition">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-gray-800 hover:bg-green-600 rounded-lg flex items-center justify-center transition">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>
            </div>
            
            <div>
                <h4 class="font-bold text-lg mb-4">{{ __('messages.tours') }}</h4>
                <ul class="space-y-3">
                    <li>
                        <a href="{{ route('tours.index', ['locale' => app()->getLocale()]) }}" 
                           class="text-gray-400 hover:text-white transition flex items-center">
                            <i class="fas fa-chevron-right text-xs mr-2"></i>
                            {{ __('messages.all_tours') }}
                        </a>
                    </li>
                    <li>
                        <a href="#" class="text-gray-400 hover:text-white transition flex items-center">
                            <i class="fas fa-chevron-right text-xs mr-2"></i>
                            Jeep Safari
                        </a>
                    </li>
                    <li>
                        <a href="#" class="text-gray-400 hover:text-white transition flex items-center">
                            <i class="fas fa-chevron-right text-xs mr-2"></i>
                            Boat Tours
                        </a>
                    </li>
                    <li>
                        <a href="#" class="text-gray-400 hover:text-white transition flex items-center">
                            <i class="fas fa-chevron-right text-xs mr-2"></i>
                            Diving
                        </a>
                    </li>
                </ul>
            </div>
            
            <div>
                <h4 class="font-bold text-lg mb-4">{{ __('messages.contact') }}</h4>
                <ul class="space-y-3">
                    <li class="flex items-start text-gray-400">
                        <i class="fas fa-map-marker-alt mt-1 mr-3 text-blue-500"></i>
                        <span>Marmaris, Muğla<br>Türkiye</span>
                    </li>
                    <li class="flex items-center text-gray-400">
                        <i class="fas fa-phone mt-1 mr-3 text-blue-500"></i>
                        <a href="tel:+902521234567" class="hover:text-white transition">+90 252 123 45 67</a>
                    </li>
                    <li class="flex items-center text-gray-400">
                        <i class="fas fa-envelope mt-1 mr-3 text-blue-500"></i>
                        <a href="mailto:info@marmaristours.com" class="hover:text-white transition">info@marmaristours.com</a>
                    </li>
                    <li class="flex items-center text-gray-400">
                        <i class="fab fa-whatsapp mt-1 mr-3 text-green-500"></i>
                        <a href="https://wa.me/905XXXXXXXXX" class="hover:text-white transition">WhatsApp</a>
                    </li>
                </ul>
            </div>
            
            <div>
                <h4 class="font-bold text-lg mb-4">Newsletter</h4>
                <p class="text-gray-400 mb-4">En iyi fırsatlardan haberdar olun!</p>
                <form class="flex flex-col space-y-2">
                    <input type="email" placeholder="E-posta adresiniz" 
                           class="px-4 py-3 rounded-lg bg-gray-800 border border-gray-700 text-white placeholder-gray-500 focus:outline-none focus:border-blue-500">
                    <button type="submit" class="btn-primary text-white px-6 py-3 rounded-lg font-semibold">
                        Abone Ol
                    </button>
                </form>
            </div>
        </div>
        
        <div class="border-t border-gray-800 pt-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <p class="text-gray-400 text-sm mb-4 md:mb-0">
                    &copy; {{ date('Y') }} Marmaris Tours. Tüm hakları saklıdır.
                </p>
                <div class="flex space-x-6 text-sm">
                    <a href="#" class="text-gray-400 hover:text-white transition">Gizlilik Politikası</a>
                    <a href="#" class="text-gray-400 hover:text-white transition">Kullanım Koşulları</a>
                    <a href="#" class="text-gray-400 hover:text-white transition">SSS</a>
                </div>
            </div>
        </div>
    </div>
</footer>
