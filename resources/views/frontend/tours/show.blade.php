@extends('frontend.layouts.app')

@php
    $translation = $tour->translations->where('locale', app()->getLocale())->first() 
                   ?? $tour->translations->first();
    $slug = get_slug($tour);
@endphp

@section('title', $translation->meta_title ?? $translation->name ?? 'Tour')
@section('meta_description', $translation->meta_description ?? $translation->short_description ?? '')

@section('hreflang')
    @foreach(hreflang_tags($tour) as $tag)
        <link rel="alternate" hreflang="{{ $tag['locale'] }}" href="{{ $tag['url'] }}" />
    @endforeach
@endsection

@section('content')
<!-- Hero Image Slider - Full Width -->
<section class="relative h-[400px] md:h-[500px] overflow-hidden">
    @if($tour->image)
        <div class="tour-gallery-slider absolute inset-0">
            <div class="slide absolute inset-0 opacity-100 transition-opacity duration-700" 
                 style="background: url('{{ asset('storage/' . $tour->image) }}') center/cover;"></div>
            @if($tour->gallery && count($tour->gallery) > 0)
                @foreach($tour->gallery as $index => $image)
                    <div class="slide absolute inset-0 opacity-0 transition-opacity duration-700" 
                         style="background: url('{{ asset('storage/' . $image) }}') center/cover;"></div>
                @endforeach
            @endif
        </div>
    @else
        <div class="absolute inset-0 bg-primary-500"></div>
    @endif
    
    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>
    
    <!-- Breadcrumb & Title -->
    <div class="absolute bottom-0 left-0 right-0 p-6 md:p-10 text-white">
        <div class="max-w-7xl mx-auto px-4 md:px-6">
            <nav class="text-sm mb-4 text-white/80">
                <a href="{{ route('home', ['locale' => app()->getLocale()]) }}" class="hover:text-white">{{ __('messages.home') }}</a>
                <span class="mx-2">/</span>
                <a href="{{ route('tours.index', ['locale' => app()->getLocale()]) }}" class="hover:text-white">{{ __('messages.tours') }}</a>
                <span class="mx-2">/</span>
                <span class="text-white">{{ $translation->name ?? '' }}</span>
            </nav>
            <h1 class="text-3xl md:text-5xl font-bold mb-3">{{ $translation->name ?? '' }}</h1>
            <div class="flex flex-wrap items-center gap-4 text-sm">
                @if($tour->duration)
                    <span class="flex items-center gap-1">
                        <i class="fas fa-clock"></i> {{ floor($tour->duration / 60) }} saat
                    </span>
                @endif
                @if($tour->has_guide)
                    <span class="flex items-center gap-1">
                        <i class="fas fa-user-tie"></i> Profesyonel Rehber
                    </span>
                @endif
                @if($tour->has_transfer)
                    <span class="flex items-center gap-1">
                        <i class="fas fa-bus"></i> Otel Transferi
                    </span>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Gallery Thumbnails -->
    @if($tour->gallery && count($tour->gallery) > 0)
    <div class="absolute bottom-4 right-4 md:right-10 flex gap-2 z-20">
        <button class="gallery-thumb w-16 h-12 rounded-lg overflow-hidden border-2 border-white shadow-lg opacity-100" data-slide="0">
            <img src="{{ asset('storage/' . $tour->image) }}" class="w-full h-full object-cover">
        </button>
        @foreach($tour->gallery as $index => $image)
            <button class="gallery-thumb w-16 h-12 rounded-lg overflow-hidden border-2 border-white/50 shadow-lg opacity-80 hover:opacity-100" data-slide="{{ $index + 1 }}">
                <img src="{{ asset('storage/' . $image) }}" class="w-full h-full object-cover">
            </button>
        @endforeach
    </div>
    @endif
</section>

<!-- Content - Container -->
<div class="max-w-7xl mx-auto px-4 md:px-6 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Quick Info Cards -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white rounded-xl p-5 border border-gray-100 text-center shadow-sm">
                    <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-clock text-primary-500 text-xl"></i>
                    </div>
                    <div class="font-bold text-gray-800">{{ floor($tour->duration / 60) }} Saat</div>
                    <div class="text-xs text-gray-500">Süre</div>
                </div>
                
                @if($tour->start_time)
                <div class="bg-white rounded-xl p-5 border border-gray-100 text-center shadow-sm">
                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-sun text-green-500 text-xl"></i>
                    </div>
                    <div class="font-bold text-gray-800">{{ \Carbon\Carbon::parse($tour->start_time)->format('H:i') }}</div>
                    <div class="text-xs text-gray-500">Başlangıç</div>
                </div>
                @endif
                
                @if($tour->has_guide)
                <div class="bg-white rounded-xl p-5 border border-gray-100 text-center shadow-sm">
                    <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-user-tie text-purple-500 text-xl"></i>
                    </div>
                    <div class="font-bold text-gray-800">Dahil</div>
                    <div class="text-xs text-gray-500">Rehber</div>
                </div>
                @endif
                
                @if($tour->has_meal)
                <div class="bg-white rounded-xl p-5 border border-gray-100 text-center shadow-sm">
                    <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-utensils text-orange-500 text-xl"></i>
                    </div>
                    <div class="font-bold text-gray-800">Dahil</div>
                    <div class="text-xs text-gray-500">Yemek</div>
                </div>
                @endif
            </div>
            
            @if($tour->days->count() > 0)
            <!-- Available Days -->
            <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm">
                <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                    <i class="fas fa-calendar-alt text-primary-500"></i> Müsait Günler
                </h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($tour->days as $day)
                        <span class="bg-primary-50 text-primary-700 px-4 py-2 rounded-lg text-sm font-medium">
                            {{ ucfirst($day->day_code) }}
                        </span>
                    @endforeach
                </div>
            </div>
            @endif
            
            <!-- Tour Description -->
            <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm">
                <h2 class="text-2xl font-bold mb-4 flex items-center gap-2">
                    <i class="fas fa-info-circle text-primary-500"></i> {{ __('messages.tour_details') }}
                </h2>
                <div class="prose max-w-none text-gray-600">
                    {!! $translation->description ?? '' !!}
                </div>
            </div>
            
            <!-- Included / Excluded -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @if($translation && $translation->included_services)
                <div class="bg-green-50 rounded-xl p-6 border border-green-100">
                    <h3 class="text-lg font-bold mb-4 text-green-700 flex items-center gap-2">
                        <i class="fas fa-check-circle"></i> {{ __('messages.included') }}
                    </h3>
                    <ul class="space-y-2 text-gray-700">
                        @foreach(explode("\n", $translation->included_services) as $item)
                            @if(trim($item))
                            <li class="flex items-start gap-2">
                                <i class="fas fa-check text-green-500 mt-1"></i>
                                <span>{{ trim($item) }}</span>
                            </li>
                            @endif
                        @endforeach
                    </ul>
                </div>
                @endif
                
                @if($translation && $translation->excluded_services)
                <div class="bg-red-50 rounded-xl p-6 border border-red-100">
                    <h3 class="text-lg font-bold mb-4 text-red-700 flex items-center gap-2">
                        <i class="fas fa-times-circle"></i> {{ __('messages.excluded') }}
                    </h3>
                    <ul class="space-y-2 text-gray-700">
                        @foreach(explode("\n", $translation->excluded_services) as $item)
                            @if(trim($item))
                            <li class="flex items-start gap-2">
                                <i class="fas fa-times text-red-500 mt-1"></i>
                                <span>{{ trim($item) }}</span>
                            </li>
                            @endif
                        @endforeach
                    </ul>
                </div>
                @endif
            </div>
            
            @if($translation && $translation->important_notes)
            <!-- Important Notes -->
            <div class="bg-yellow-50 rounded-xl p-6 border-l-4 border-yellow-400">
                <h3 class="text-lg font-bold mb-3 text-yellow-800 flex items-center gap-2">
                    <i class="fas fa-exclamation-triangle"></i> {{ __('messages.important_notes') }}
                </h3>
                <div class="text-gray-700">
                    {!! nl2br(e($translation->important_notes)) !!}
                </div>
            </div>
            @endif
            
            @if($tour->reviews->count() > 0)
            <!-- Reviews -->
            <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-2xl font-bold">{{ __('messages.reviews') }}</h3>
                    @php $avgRating = $tour->reviews->avg('rating'); @endphp
                    <div class="flex items-center gap-2 bg-yellow-50 px-4 py-2 rounded-lg">
                        <span class="text-2xl font-bold text-yellow-600">{{ number_format($avgRating, 1) }}</span>
                        <div>
                            <div class="text-yellow-500 text-sm">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star{{ $i <= $avgRating ? '' : '-empty' }}"></i>
                                @endfor
                            </div>
                            <div class="text-xs text-gray-500">{{ $tour->reviews->count() }} yorum</div>
                        </div>
                    </div>
                </div>
                
                <div class="space-y-4">
                    @foreach($tour->reviews as $review)
                        <div class="border-b border-gray-100 pb-4 last:border-0">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center">
                                        <span class="font-bold text-primary-600">{{ strtoupper(substr($review->customer_name, 0, 1)) }}</span>
                                    </div>
                                    <span class="font-semibold">{{ $review->customer_name }}</span>
                                </div>
                                <div class="text-yellow-500 text-sm">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star{{ $i <= $review->rating ? '' : '-empty' }}"></i>
                                    @endfor
                                </div>
                            </div>
                            <p class="text-gray-600 ml-13">{{ $review->comment }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
        
        <!-- Sidebar - Booking Form -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden sticky top-24">
                <!-- Price Header -->
                <div class="bg-primary-500 text-white p-6">
                    <div class="text-sm opacity-80">Kişi başı fiyat</div>
                    <div class="text-4xl font-bold">{{ format_price($tour->price) }}</div>
                </div>
                
                <!-- Form -->
                <form action="{{ route('booking.store', ['locale' => app()->getLocale()]) }}" method="POST" class="p-6 space-y-4">
                    @csrf
                    <input type="hidden" name="tour_id" value="{{ $tour->id }}">
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-calendar mr-1 text-primary-500"></i> {{ __('messages.date') }}
                        </label>
                        <input type="date" name="booking_date" required min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:border-primary-500 focus:outline-none">
                    </div>
                    
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-user mr-1 text-primary-500"></i> {{ __('messages.adults') }}
                            </label>
                            <input type="number" name="number_of_adults" value="1" min="1" required
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:border-primary-500 focus:outline-none" 
                                   onchange="calculateTotal()">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-child mr-1 text-primary-500"></i> {{ __('messages.children') }}
                            </label>
                            <input type="number" name="number_of_children" value="0" min="0"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:border-primary-500 focus:outline-none" 
                                   onchange="calculateTotal()">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-user mr-1 text-primary-500"></i> {{ __('messages.name') }}
                        </label>
                        <input type="text" name="customer_name" required placeholder="Adınız Soyadınız"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:border-primary-500 focus:outline-none">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-envelope mr-1 text-primary-500"></i> {{ __('messages.email') }}
                        </label>
                        <input type="email" name="customer_email" required placeholder="email@example.com"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:border-primary-500 focus:outline-none">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-phone mr-1 text-primary-500"></i> {{ __('messages.phone') }}
                        </label>
                        <input type="tel" name="customer_phone" required placeholder="+90 5XX XXX XX XX"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:border-primary-500 focus:outline-none">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-hotel mr-1 text-primary-500"></i> Otel Adı
                        </label>
                        <input type="text" name="hotel_name" placeholder="Konakladığınız otel"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:border-primary-500 focus:outline-none">
                    </div>
                    
                    <input type="hidden" name="total_price" id="total_price" value="{{ $tour->price }}">
                    
                    <!-- Total -->
                    <div class="bg-gray-50 rounded-xl p-4">
                        <div class="flex justify-between items-center">
                            <span class="font-semibold text-gray-700">{{ __('messages.total') }}:</span>
                            <span class="text-2xl font-bold text-primary-500" id="total_display">{{ format_price($tour->price) }}</span>
                        </div>
                    </div>
                    
                    <button type="submit" class="w-full bg-secondary-500 hover:bg-secondary-600 text-white py-4 rounded-xl font-bold text-lg transition shadow-lg">
                        <i class="fas fa-check-circle mr-2"></i> {{ __('messages.book_now') }}
                    </button>
                    
                    <a href="https://wa.me/905XXXXXXXXX" target="_blank" 
                       class="block w-full text-center bg-green-500 hover:bg-green-600 text-white py-3 rounded-xl font-semibold transition">
                        <i class="fab fa-whatsapp mr-2"></i> WhatsApp ile Sor
                    </a>
                </form>
            </div>
        </div>
    </div>
    
    @if($similarTours->count() > 0)
    <!-- Similar Tours -->
    <div class="mt-16">
        <h2 class="text-3xl font-bold mb-8">Benzer Turlar</h2>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($similarTours as $similarTour)
                @php
                    $simTranslation = $similarTour->translations->where('locale', app()->getLocale())->first() 
                                      ?? $similarTour->translations->first();
                    $simSlug = get_slug($similarTour);
                @endphp
                
                @if($simTranslation && $simSlug)
                <a href="{{ route('tour.show', ['locale' => app()->getLocale(), 'slug' => $simSlug]) }}" 
                   class="group bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition">
                    @if($similarTour->image)
                        <div class="overflow-hidden">
                            <img src="{{ asset('storage/' . $similarTour->image) }}" alt="{{ $simTranslation->name ?? '' }}" 
                                 class="w-full h-40 object-cover group-hover:scale-105 transition-transform duration-300">
                        </div>
                    @endif
                    
                    <div class="p-4">
                        <h3 class="font-bold mb-2 group-hover:text-primary-500 transition">{{ $simTranslation->name ?? '' }}</h3>
                        <div class="flex items-center justify-between">
                            <span class="text-lg font-bold text-primary-500">{{ format_price($similarTour->price) }}</span>
                            <span class="text-primary-500 text-sm font-semibold">
                                {{ __('messages.view_details') }} <i class="fas fa-arrow-right"></i>
                            </span>
                        </div>
                    </div>
                </a>
                @endif
            @endforeach
        </div>
    </div>
    @endif
</div>

<script>
// Gallery Slider
document.addEventListener('DOMContentLoaded', function() {
    const slides = document.querySelectorAll('.tour-gallery-slider .slide');
    const thumbs = document.querySelectorAll('.gallery-thumb');
    
    if (slides.length > 0 && thumbs.length > 0) {
        thumbs.forEach((thumb, index) => {
            thumb.addEventListener('click', () => {
                slides.forEach((slide, i) => {
                    slide.style.opacity = i === index ? '1' : '0';
                });
                thumbs.forEach((t, i) => {
                    t.classList.toggle('border-white', i === index);
                    t.classList.toggle('border-white/50', i !== index);
                    t.classList.toggle('opacity-100', i === index);
                    t.classList.toggle('opacity-80', i !== index);
                });
            });
        });
    }
});

// Price Calculator
function calculateTotal() {
    const adults = parseInt(document.querySelector('input[name="number_of_adults"]').value) || 0;
    const children = parseInt(document.querySelector('input[name="number_of_children"]').value) || 0;
    const pricePerPerson = {{ $tour->price }};
    const total = (adults + children) * pricePerPerson;
    
    document.getElementById('total_price').value = total;
    document.getElementById('total_display').textContent = total.toFixed(2) + ' TRY';
}
</script>
@endsection
