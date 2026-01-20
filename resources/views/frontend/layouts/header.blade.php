<header class="bg-white shadow-lg sticky top-0 z-50">
    <div class="container mx-auto px-4">
        <nav class="flex items-center justify-between py-4">
            <a href="{{ route('home', ['locale' => app()->getLocale()]) }}" class="flex items-center space-x-2">
                <div class="w-10 h-10 gradient-primary rounded-lg flex items-center justify-center">
                    <i class="fas fa-umbrella-beach text-white text-xl"></i>
                </div>
                <div>
                    <div class="text-xl font-bold text-gray-900">Marmaris Tours</div>
                    <div class="text-xs text-gray-500">Unforgettable Experiences</div>
                </div>
            </a>
            
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home', ['locale' => app()->getLocale()]) }}" 
                   class="text-gray-700 hover:text-blue-600 font-medium transition">
                    <i class="fas fa-home mr-1"></i> {{ __('messages.home') }}
                </a>
                <a href="{{ route('tours.index', ['locale' => app()->getLocale()]) }}" 
                   class="text-gray-700 hover:text-blue-600 font-medium transition">
                    <i class="fas fa-map-marked-alt mr-1"></i> {{ __('messages.tours') }}
                </a>
                <a href="#" class="text-gray-700 hover:text-blue-600 font-medium transition">
                    <i class="fas fa-info-circle mr-1"></i> {{ __('messages.about') }}
                </a>
                <a href="#" class="text-gray-700 hover:text-blue-600 font-medium transition">
                    <i class="fas fa-envelope mr-1"></i> {{ __('messages.contact') }}
                </a>
            </div>
            
            <div class="flex items-center space-x-3">
                @foreach(config('app.locales') as $locale)
                    <a href="{{ url('/' . $locale . request()->getPathInfo()) }}" 
                       class="px-3 py-1.5 rounded-lg font-semibold text-sm transition {{ app()->getLocale() == $locale ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        {{ strtoupper($locale) }}
                    </a>
                @endforeach
                
                <a href="tel:+902521234567" class="hidden lg:flex items-center space-x-2 bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition">
                    <i class="fab fa-whatsapp text-xl"></i>
                    <span class="font-semibold">WhatsApp</span>
                </a>
            </div>
        </nav>
    </div>
</header>
