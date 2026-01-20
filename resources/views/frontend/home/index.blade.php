@extends('frontend.layouts.app')

@section('title', 'Marmaris Tours - ' . __('messages.home'))

@section('content')
<!-- Hero Section with Slider - Full Width -->
<section class="relative h-[600px] overflow-hidden">
    <!-- Slider Images -->
    <div class="hero-slider absolute inset-0">
        <div class="slide absolute inset-0 transition-opacity duration-1000" style="opacity: 1; background-image: url('https://images.unsplash.com/photo-1499793983690-e29da59ef1c2?w=1920&q=80'); background-size: cover; background-position: center;"></div>
        <div class="slide absolute inset-0 transition-opacity duration-1000" style="opacity: 0; background-image: url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=1920&q=80'); background-size: cover; background-position: center;"></div>
        <div class="slide absolute inset-0 transition-opacity duration-1000" style="opacity: 0; background-image: url('https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=1920&q=80'); background-size: cover; background-position: center;"></div>
        <div class="slide absolute inset-0 transition-opacity duration-1000" style="opacity: 0; background-image: url('https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?w=1920&q=80'); background-size: cover; background-position: center;"></div>
    </div>
    
    <!-- Overlay -->
    <div class="absolute inset-0 bg-black/40"></div>
    
    <!-- Content -->
    <div class="relative z-10 h-full flex items-center">
        <div class="max-w-7xl mx-auto px-4 md:px-6 w-full">
            <div class="max-w-3xl">
                <h1 class="text-4xl md:text-6xl font-bold text-white mb-4 leading-tight">
                    Marmaris'te Unutulmaz <br>
                    <span class="text-yellow-400">Maceralar Sizi Bekliyor!</span>
                </h1>
                <p class="text-lg md:text-xl text-white/90 mb-8">
                    Deniz, güneş ve eğlence dolu turlarla hayallerinizdeki tatili yaşayın
                </p>
                
                <!-- Search Box -->
                <div class="bg-white rounded-xl shadow-2xl p-4 md:p-5 max-w-2xl">
                    <form action="{{ route('tours.index', ['locale' => app()->getLocale()]) }}" method="GET" class="flex flex-col md:flex-row gap-3">
                        <div class="flex-1">
                            <input type="text" name="search" placeholder="Hangi turu arıyorsunuz?" 
                                   class="w-full px-4 py-3 rounded-lg text-gray-800 border border-gray-200 focus:border-primary-500 focus:outline-none">
                        </div>
                        <button type="submit" class="btn-secondary px-8 py-3 rounded-lg font-semibold text-lg">
                            <i class="fas fa-search mr-2"></i> Ara
                        </button>
                    </form>
                </div>
                
                <!-- Trust Badges -->
                <div class="mt-8 flex flex-wrap gap-6">
                    <div class="flex items-center space-x-2 text-white">
                        <i class="fas fa-check-circle text-green-400 text-lg"></i>
                        <span class="font-medium">En İyi Fiyat Garantisi</span>
                    </div>
                    <div class="flex items-center space-x-2 text-white">
                        <i class="fas fa-check-circle text-green-400 text-lg"></i>
                        <span class="font-medium">Ücretsiz İptal</span>
                    </div>
                    <div class="flex items-center space-x-2 text-white">
                        <i class="fas fa-check-circle text-green-400 text-lg"></i>
                        <span class="font-medium">7/24 Destek</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Slider Dots -->
    <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex gap-2 z-20">
        <button class="slider-dot w-3 h-3 rounded-full bg-white/50 hover:bg-white transition active" data-slide="0"></button>
        <button class="slider-dot w-3 h-3 rounded-full bg-white/50 hover:bg-white transition" data-slide="1"></button>
        <button class="slider-dot w-3 h-3 rounded-full bg-white/50 hover:bg-white transition" data-slide="2"></button>
        <button class="slider-dot w-3 h-3 rounded-full bg-white/50 hover:bg-white transition" data-slide="3"></button>
    </div>
</section>

@if($featuredTours->count() > 0)
<!-- Featured Tours -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 md:px-6">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-bold text-gray-800 mb-2">{{ __('messages.featured_tours') }}</h2>
            <div class="section-divider mx-auto"></div>
            <p class="text-gray-500 mt-4">En popüler ve beğenilen turlarımızı keşfedin</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featuredTours as $tour)
                @php
                    $translation = $tour->translations->where('locale', app()->getLocale())->first() 
                                   ?? $tour->translations->first();
                    $slug = get_slug($tour) ?? $tour->id;
                @endphp
                
                @if($translation)
                <div class="bg-white rounded-xl border border-gray-100 overflow-hidden card-hover shadow-sm">
                    <div class="relative">
                        @if($tour->image)
                            <img src="{{ asset('storage/' . $tour->image) }}" alt="{{ $translation->name ?? '' }}" 
                                 class="w-full h-56 object-cover">
                        @else
                            <div class="w-full h-56 bg-gray-100 flex items-center justify-center">
                                <i class="fas fa-image text-gray-300 text-5xl"></i>
                            </div>
                        @endif
                        <div class="absolute top-3 left-3">
                            <span class="bg-yellow-400 text-gray-900 px-3 py-1 rounded-full text-xs font-bold">
                                <i class="fas fa-star mr-1"></i> Öne Çıkan
                            </span>
                        </div>
                    </div>
                    
                    <div class="p-5">
                        <h3 class="text-lg font-bold mb-2 text-gray-800">{{ $translation->name ?? '' }}</h3>
                        <p class="text-gray-500 text-sm mb-4 line-clamp-2">{{ $translation->short_description ?? '' }}</p>
                        
                        <div class="flex flex-wrap gap-2 mb-4">
                            @if($tour->has_guide)
                                <span class="badge badge-blue"><i class="fas fa-user-tie"></i> Rehber</span>
                            @endif
                            @if($tour->has_transfer)
                                <span class="badge badge-green"><i class="fas fa-bus"></i> Transfer</span>
                            @endif
                            @if($tour->has_meal)
                                <span class="badge badge-orange"><i class="fas fa-utensils"></i> Yemek</span>
                            @endif
                        </div>
                        
                        <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                            <div>
                                <span class="text-xs text-gray-400">Başlangıç</span>
                                <div class="text-xl font-bold text-primary-500">{{ format_price($tour->price) }}</div>
                            </div>
                            @if($slug)
                            <a href="{{ route('tour.show', ['locale' => app()->getLocale(), 'slug' => $slug]) }}" 
                               class="btn-primary px-5 py-2.5 rounded-lg font-semibold text-sm">
                                Detaylar <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
                @endif
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Parallax CTA Section - Full Width -->
<section class="relative py-24 bg-fixed bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=1920&q=80');">
    <div class="absolute inset-0 bg-primary-500/80"></div>
    <div class="relative z-10 max-w-7xl mx-auto px-4 md:px-6 text-center text-white">
        <h2 class="text-3xl md:text-5xl font-bold mb-4">Hayalinizdeki Tatile Hazır Mısınız?</h2>
        <p class="text-lg md:text-xl text-white/90 mb-8 max-w-2xl mx-auto">
            Marmaris'in en güzel turlarını keşfedin. Profesyonel rehberler, konforlu transferler ve unutulmaz anılar.
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('tours.index', ['locale' => app()->getLocale()]) }}" 
               class="px-8 py-4 bg-white text-primary-500 font-bold rounded-lg hover:bg-gray-100 transition shadow-lg">
                <i class="fas fa-compass mr-2"></i> Turları İncele
            </a>
            <a href="https://wa.me/905XXXXXXXXX" target="_blank"
               class="px-8 py-4 bg-green-500 text-white font-bold rounded-lg hover:bg-green-600 transition shadow-lg">
                <i class="fab fa-whatsapp mr-2"></i> Hemen Ara
            </a>
        </div>
    </div>
</section>

@if($categories->count() > 0)
<!-- Categories -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 md:px-6">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-bold text-gray-800 mb-2">{{ __('messages.categories') }}</h2>
            <div class="section-divider mx-auto"></div>
            <p class="text-gray-500 mt-4">Size uygun tur kategorisini seçin</p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
            @foreach($categories as $category)
                @php
                    $translation = $category->translations->first();
                @endphp
                
                <a href="{{ route('tours.index', ['locale' => app()->getLocale(), 'category' => $category->id]) }}" 
                   class="bg-white rounded-xl p-6 text-center card-hover cursor-pointer border border-gray-100 block">
                    <div class="feature-icon mx-auto mb-4">
                        <span class="text-xl">{{ $category->icon }}</span>
                    </div>
                    <h3 class="font-semibold text-gray-800">{{ $translation->name ?? '' }}</h3>
                    <p class="text-gray-500 text-sm mt-1 line-clamp-2">{{ $translation->description ?? '' }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($popularTours->count() > 0)
<!-- Popular Tours - Enhanced Design -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 md:px-6">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between mb-10">
            <div>
                <h2 class="text-3xl font-bold text-gray-800 mb-2">{{ __('messages.popular_tours') }}</h2>
                <div class="section-divider"></div>
                <p class="text-gray-500 mt-4">Misafirlerimizin favorileri</p>
            </div>
            <a href="{{ route('tours.index', ['locale' => app()->getLocale()]) }}" 
               class="mt-4 md:mt-0 text-primary-500 font-semibold hover:underline">
                Tüm Turları Gör <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($popularTours as $tour)
                @php
                    $translation = $tour->translations->where('locale', app()->getLocale())->first() 
                                   ?? $tour->translations->first();
                    $slug = get_slug($tour) ?? $tour->id;
                @endphp
                
                @if($translation && $slug)
                <a href="{{ route('tour.show', ['locale' => app()->getLocale(), 'slug' => $slug]) }}" 
                   class="group bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300">
                    <div class="relative overflow-hidden">
                        @if($tour->image)
                            <img src="{{ asset('storage/' . $tour->image) }}" alt="{{ $translation->name ?? '' }}" 
                                 class="w-full h-52 object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-52 bg-gray-100 flex items-center justify-center">
                                <i class="fas fa-image text-gray-300 text-4xl"></i>
                            </div>
                        @endif
                        <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full">
                            <span class="text-primary-500 font-bold">{{ format_price($tour->price) }}</span>
                        </div>
                    </div>
                    
                    <div class="p-5">
                        <h3 class="font-bold text-gray-800 mb-2 group-hover:text-primary-500 transition">{{ $translation->name ?? '' }}</h3>
                        <div class="flex items-center text-sm text-gray-500">
                            @if($tour->duration)
                                <span class="flex items-center mr-4">
                                    <i class="fas fa-clock mr-1"></i> {{ floor($tour->duration / 60) }} saat
                                </span>
                            @endif
                            @if($tour->has_transfer)
                                <span class="flex items-center">
                                    <i class="fas fa-bus mr-1"></i> Transfer
                                </span>
                            @endif
                        </div>
                    </div>
                </a>
                @endif
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Hero Slider Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const slides = document.querySelectorAll('.hero-slider .slide');
    const dots = document.querySelectorAll('.slider-dot');
    let currentSlide = 0;
    
    function showSlide(index) {
        slides.forEach((slide, i) => {
            slide.style.opacity = i === index ? '1' : '0';
        });
        dots.forEach((dot, i) => {
            dot.classList.toggle('bg-white', i === index);
            dot.classList.toggle('bg-white/50', i !== index);
        });
        currentSlide = index;
    }
    
    dots.forEach((dot, i) => {
        dot.addEventListener('click', () => showSlide(i));
    });
    
    setInterval(() => {
        showSlide((currentSlide + 1) % slides.length);
    }, 5000);
});
</script>
@endsection

