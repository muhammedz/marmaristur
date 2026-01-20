@extends('frontend.layouts.app')

@section('title', 'Marmaris Tours - ' . __('messages.home'))

@section('content')
<!-- Hero Section -->
<section class="hero-pattern relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-blue-600/90 to-purple-600/90"></div>
    <div class="container mx-auto px-4 py-24 relative z-10">
        <div class="max-w-4xl mx-auto text-center text-white">
            <h1 class="text-5xl md:text-6xl font-bold mb-6 animate-fade-in">
                Marmaris'te Unutulmaz <br>
                <span class="text-yellow-300">Maceralar Sizi Bekliyor!</span>
            </h1>
            <p class="text-xl md:text-2xl mb-8 text-blue-100">
                Deniz, güneş ve eğlence dolu turlarla hayallerinizdeki tatili yaşayın
            </p>
            
            <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-2xl p-6">
                <form action="{{ route('tours.index', ['locale' => app()->getLocale()]) }}" method="GET" class="flex flex-col md:flex-row gap-4">
                    <div class="flex-1">
                        <input type="text" name="search" placeholder="Hangi turu arıyorsunuz?" 
                               class="w-full px-6 py-4 rounded-xl text-gray-900 border-2 border-gray-200 focus:border-blue-500 focus:outline-none">
                    </div>
                    <button type="submit" class="btn-secondary text-white px-8 py-4 rounded-xl font-bold text-lg">
                        <i class="fas fa-search mr-2"></i> Ara
                    </button>
                </form>
            </div>
            
            <div class="mt-12 flex flex-wrap justify-center gap-6">
                <div class="flex items-center space-x-2 text-white">
                    <i class="fas fa-check-circle text-green-400 text-xl"></i>
                    <span class="font-semibold">En İyi Fiyat Garantisi</span>
                </div>
                <div class="flex items-center space-x-2 text-white">
                    <i class="fas fa-check-circle text-green-400 text-xl"></i>
                    <span class="font-semibold">Ücretsiz İptal</span>
                </div>
                <div class="flex items-center space-x-2 text-white">
                    <i class="fas fa-check-circle text-green-400 text-xl"></i>
                    <span class="font-semibold">7/24 Destek</span>
                </div>
            </div>
        </div>
    </div>
    <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 120L60 105C120 90 240 60 360 45C480 30 600 30 720 37.5C840 45 960 60 1080 67.5C1200 75 1320 75 1380 75L1440 75V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" fill="#F9FAFB"/>
        </svg>
    </div>
</section>

@if($featuredTours->count() > 0)
<!-- Featured Tours -->
<section class="container mx-auto px-4 py-20">
    <div class="text-center mb-12">
        <span class="text-blue-600 font-semibold text-sm uppercase tracking-wider">Öne Çıkan Turlar</span>
        <h2 class="text-4xl font-bold mt-2 mb-4">{{ __('messages.featured_tours') }}</h2>
        <p class="text-gray-600 text-lg">En popüler ve beğenilen turlarımızı keşfedin</p>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @foreach($featuredTours as $tour)
            @php
                $translation = $tour->translations->first();
                $slug = get_slug($tour);
            @endphp
            
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden card-hover">
                <div class="relative">
                    @if($tour->image)
                        <img src="{{ asset('storage/' . $tour->image) }}" alt="{{ $translation->name ?? '' }}" 
                             class="w-full h-64 object-cover">
                    @else
                        <div class="w-full h-64 bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center">
                            <i class="fas fa-image text-white text-6xl opacity-50"></i>
                        </div>
                    @endif
                    <div class="absolute top-4 right-4">
                        <span class="bg-yellow-400 text-gray-900 px-3 py-1 rounded-full text-sm font-bold">
                            <i class="fas fa-star"></i> Öne Çıkan
                        </span>
                    </div>
                </div>
                
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-3 text-gray-900">{{ $translation->name ?? '' }}</h3>
                    <p class="text-gray-600 mb-4 line-clamp-2">{{ $translation->short_description ?? '' }}</p>
                    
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
                    
                    <div class="flex items-center justify-between pt-4 border-t">
                        <div>
                            <span class="text-sm text-gray-500">Başlangıç</span>
                            <div class="text-2xl font-bold text-blue-600">{{ format_price($tour->price) }}</div>
                        </div>
                        <a href="{{ route('tour.show', ['locale' => app()->getLocale(), 'slug' => $slug]) }}" 
                           class="btn-primary text-white px-6 py-3 rounded-xl font-semibold">
                            Detaylar <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif

@if($categories->count() > 0)
<!-- Categories -->
<section class="bg-gradient-to-br from-blue-50 to-purple-50 py-20">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <span class="text-blue-600 font-semibold text-sm uppercase tracking-wider">Kategoriler</span>
            <h2 class="text-4xl font-bold mt-2 mb-4">{{ __('messages.categories') }}</h2>
            <p class="text-gray-600 text-lg">Size uygun tur kategorisini seçin</p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($categories as $category)
                @php
                    $translation = $category->translations->first();
                @endphp
                
                <div class="bg-white rounded-2xl shadow-lg p-8 text-center card-hover cursor-pointer">
                    <div class="feature-icon">
                        <span class="text-3xl">{{ $category->icon }}</span>
                    </div>
                    <h3 class="font-bold text-lg text-gray-900">{{ $translation->name ?? '' }}</h3>
                    <p class="text-gray-600 text-sm mt-2">{{ $translation->description ?? '' }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($popularTours->count() > 0)
<!-- Popular Tours -->
<section class="container mx-auto px-4 py-20">
    <div class="text-center mb-12">
        <span class="text-blue-600 font-semibold text-sm uppercase tracking-wider">En Çok Tercih Edilenler</span>
        <h2 class="text-4xl font-bold mt-2 mb-4">{{ __('messages.popular_tours') }}</h2>
        <p class="text-gray-600 text-lg">Misafirlerimizin favorileri</p>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        @foreach($popularTours as $tour)
            @php
                $translation = $tour->translations->first();
                $slug = get_slug($tour);
            @endphp
            
            <div class="bg-white rounded-xl shadow-md overflow-hidden card-hover">
                @if($tour->image)
                    <img src="{{ asset('storage/' . $tour->image) }}" alt="{{ $translation->name ?? '' }}" 
                         class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-gradient-to-br from-blue-400 to-purple-500"></div>
                @endif
                
                <div class="p-4">
                    <h3 class="font-bold mb-2 text-gray-900">{{ $translation->name ?? '' }}</h3>
                    <div class="flex items-center justify-between">
                        <span class="text-lg font-bold text-blue-600">{{ format_price($tour->price) }}</span>
                        <a href="{{ route('tour.show', ['locale' => app()->getLocale(), 'slug' => $slug]) }}" 
                           class="text-blue-600 hover:text-blue-800 font-semibold text-sm">
                            İncele <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif

<!-- Why Choose Us -->
<section class="bg-gray-900 text-white py-20">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold mb-4">Neden Bizi Seçmelisiniz?</h2>
            <p class="text-gray-400 text-lg">Marmaris'te en iyi tur deneyimi için</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="w-20 h-20 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-shield-alt text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Güvenli & Sigortalı</h3>
                <p class="text-gray-400">Tüm turlarımız sigortalı ve güvenli</p>
            </div>
            
            <div class="text-center">
                <div class="w-20 h-20 bg-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-tag text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">En İyi Fiyat</h3>
                <p class="text-gray-400">Fiyat garantisi ile rezervasyon</p>
            </div>
            
            <div class="text-center">
                <div class="w-20 h-20 bg-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-headset text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">7/24 Destek</h3>
                <p class="text-gray-400">Her zaman yanınızdayız</p>
            </div>
            
            <div class="text-center">
                <div class="w-20 h-20 bg-yellow-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-star text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Mükemmel Deneyim</h3>
                <p class="text-gray-400">Binlerce mutlu müşteri</p>
            </div>
        </div>
    </div>
</section>
@endsection
