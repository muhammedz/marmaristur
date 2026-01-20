<header class="bg-white shadow-lg sticky top-0 z-50">
    <!-- Üst Bilgi Çubuğu - Full Width -->
    <div class="bg-gray-900 text-white text-sm">
        <div class="max-w-9xl mx-auto px-4 md:px-8 py-2 flex justify-between items-center">
            <div class="flex items-center space-x-6">
                <span class="hidden sm:flex items-center gap-2">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                    </svg>
                    info@marmaristours.com
                </span>
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path>
                    </svg>
                    +90 252 123 45 67
                </span>
            </div>
            <div class="flex items-center space-x-4">
                @php
                    $currentRoute = request()->route();
                    $routeName = $currentRoute ? $currentRoute->getName() : null;
                    $routeParams = $currentRoute ? $currentRoute->parameters() : [];
                    
                    $currentModel = null;
                    if ($routeName === 'tour.show' && isset($routeParams['slug'])) {
                        try {
                            $currentModel = find_by_slug(\App\Models\Tour::class, $routeParams['slug'], app()->getLocale());
                        } catch (\Exception $e) {
                            $currentModel = null;
                        }
                    } elseif ($routeName === 'page.show' && isset($routeParams['slug'])) {
                        try {
                            $currentModel = find_by_slug(\App\Models\Page::class, $routeParams['slug'], app()->getLocale());
                        } catch (\Exception $e) {
                            $currentModel = null;
                        }
                    }
                @endphp
                
                @foreach(config('app.locales') as $locale)
                    @php
                        if ($currentModel) {
                            $localeUrl = locale_route($locale, $currentModel);
                        }
                        elseif ($routeName && !in_array($routeName, ['tour.show', 'page.show'])) {
                            try {
                                $params = array_merge($routeParams, ['locale' => $locale]);
                                $localeUrl = route($routeName, $params);
                            } catch (\Exception $e) {
                                $localeUrl = route('home', ['locale' => $locale]);
                            }
                        }
                        else {
                            $localeUrl = route('home', ['locale' => $locale]);
                        }
                    @endphp
                    
                    <a href="{{ $localeUrl }}" 
                       class="hover:text-yellow-400 transition {{ app()->getLocale() == $locale ? 'text-yellow-400 font-semibold' : '' }}">
                        {{ strtoupper($locale) }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Ana Menü -->
    <div class="max-w-9xl mx-auto px-4 md:px-8 py-4">
        <div class="flex justify-between items-center">
            <!-- Logo -->
            <a href="{{ route('home', ['locale' => app()->getLocale()]) }}" class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-primary-500 rounded-xl flex items-center justify-center shadow-lg">
                    <i class="fas fa-umbrella-beach text-white text-xl"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-800">Marmaris Tours</div>
                    <div class="text-xs text-gray-500">Unforgettable Experiences</div>
                </div>
            </a>
            
            <!-- Arama Çubuğu -->
            <div class="hidden lg:flex flex-1 max-w-xl mx-8">
                <form action="{{ route('tours.index', ['locale' => app()->getLocale()]) }}" method="GET" class="relative w-full">
                    <input type="text" name="search" placeholder="Tur ara..." 
                           class="w-full px-6 py-3 border-2 border-gray-200 rounded-full focus:outline-none focus:border-primary-500 transition">
                    <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 px-6 py-2 bg-secondary-500 text-white font-semibold rounded-full hover:bg-secondary-600 transition">
                        Ara
                    </button>
                </form>
            </div>

            <!-- Navigasyon -->
            <nav class="hidden lg:flex items-center space-x-6">
                <a href="{{ route('home', ['locale' => app()->getLocale()]) }}" 
                   class="text-gray-700 hover:text-primary-500 transition font-medium">
                    {{ __('messages.home') }}
                </a>
                <div class="relative group">
                    <a href="{{ route('tours.index', ['locale' => app()->getLocale()]) }}" 
                       class="text-gray-700 hover:text-primary-500 transition font-medium flex items-center gap-1">
                        {{ __('messages.tours') }}
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </a>
                    <div class="absolute left-0 mt-2 w-56 bg-white rounded-lg shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50">
                        <a href="#" class="block px-5 py-3 hover:bg-gray-50 transition border-b text-gray-700">Jeep Safari</a>
                        <a href="#" class="block px-5 py-3 hover:bg-gray-50 transition border-b text-gray-700">Tekne Turları</a>
                        <a href="#" class="block px-5 py-3 hover:bg-gray-50 transition border-b text-gray-700">Dalış</a>
                        <a href="#" class="block px-5 py-3 hover:bg-gray-50 transition text-gray-700">Günübirlik Turlar</a>
                    </div>
                </div>
                <a href="{{ route('about', ['locale' => app()->getLocale()]) }}" 
                   class="text-gray-700 hover:text-primary-500 transition font-medium">
                    {{ __('messages.about') }}
                </a>
                <a href="{{ route('contact.index', ['locale' => app()->getLocale()]) }}" 
                   class="text-gray-700 hover:text-primary-500 transition font-medium">
                    {{ __('messages.contact') }}
                </a>
                <a href="https://wa.me/905XXXXXXXXX" target="_blank"
                   class="px-5 py-2.5 bg-green-500 text-white font-bold rounded-lg hover:bg-green-600 transition shadow-md flex items-center gap-2">
                    <i class="fab fa-whatsapp"></i>
                    WhatsApp
                </a>
            </nav>

            <!-- Mobil Menü Butonu -->
            <button class="lg:hidden text-gray-700 p-2" id="mobile-menu-btn">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobil Menü -->
    <div id="mobile-menu" class="hidden lg:hidden border-t border-gray-100">
        <div class="max-w-9xl mx-auto px-4 md:px-8 py-4 space-y-3">
            <form action="{{ route('tours.index', ['locale' => app()->getLocale()]) }}" method="GET" class="mb-4">
                <div class="flex">
                    <input type="text" name="search" placeholder="Tur ara..." 
                           class="flex-1 px-4 py-2 border border-gray-200 rounded-l-lg focus:outline-none focus:border-primary-500">
                    <button type="submit" class="px-4 py-2 bg-secondary-500 text-white rounded-r-lg">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>
            
            <a href="{{ route('home', ['locale' => app()->getLocale()]) }}" 
               class="block text-gray-700 hover:text-primary-500 font-medium py-2 border-b border-gray-100">
                {{ __('messages.home') }}
            </a>
            <a href="{{ route('tours.index', ['locale' => app()->getLocale()]) }}" 
               class="block text-gray-700 hover:text-primary-500 font-medium py-2 border-b border-gray-100">
                {{ __('messages.tours') }}
            </a>
            <a href="{{ route('about', ['locale' => app()->getLocale()]) }}" 
               class="block text-gray-700 hover:text-primary-500 font-medium py-2 border-b border-gray-100">
                {{ __('messages.about') }}
            </a>
            <a href="{{ route('contact.index', ['locale' => app()->getLocale()]) }}" 
               class="block text-gray-700 hover:text-primary-500 font-medium py-2">
                {{ __('messages.contact') }}
            </a>
            <a href="https://wa.me/905XXXXXXXXX" target="_blank"
               class="block w-full text-center px-4 py-2.5 bg-green-500 text-white font-bold rounded-lg mt-3">
                <i class="fab fa-whatsapp mr-2"></i> WhatsApp ile İletişim
            </a>
        </div>
    </div>
</header>

<script>
document.getElementById('mobile-menu-btn')?.addEventListener('click', function() {
    document.getElementById('mobile-menu').classList.toggle('hidden');
});
</script>
