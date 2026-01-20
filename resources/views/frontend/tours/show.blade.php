@extends('frontend.layouts.app')

@php
    $translation = $tour->translations->first();
    $slug = get_slug($tour);
@endphp

@section('title', $translation->meta_title ?? $translation->name)
@section('meta_description', $translation->meta_description ?? $translation->short_description)

@section('hreflang')
    @foreach(hreflang_tags($tour) as $tag)
        <link rel="alternate" hreflang="{{ $tag['locale'] }}" href="{{ $tag['url'] }}" />
    @endforeach
@endsection

@section('content')
<div class="bg-gray-100 py-8">
    <div class="container mx-auto px-4">
        <nav class="text-sm text-gray-600">
            <a href="{{ route('home', ['locale' => app()->getLocale()]) }}" class="hover:text-blue-600">{{ __('messages.home') }}</a>
            <span class="mx-2">/</span>
            <a href="{{ route('tours.index', ['locale' => app()->getLocale()]) }}" class="hover:text-blue-600">{{ __('messages.tours') }}</a>
            <span class="mx-2">/</span>
            <span>{{ $translation->name ?? '' }}</span>
        </nav>
    </div>
</div>

<div class="container mx-auto px-4 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
            <h1 class="text-4xl font-bold mb-4">{{ $translation->name ?? '' }}</h1>
            
            @if($tour->image)
                <img src="{{ asset('storage/' . $tour->image) }}" alt="{{ $translation->name ?? '' }}" 
                     class="w-full h-96 object-cover rounded-lg mb-6">
            @endif
            
            @if($tour->gallery && count($tour->gallery) > 0)
                <div class="grid grid-cols-4 gap-2 mb-6">
                    @foreach($tour->gallery as $image)
                        <img src="{{ asset('storage/' . $image) }}" alt="Gallery" 
                             class="w-full h-24 object-cover rounded cursor-pointer hover:opacity-75">
                    @endforeach
                </div>
            @endif
            
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                    <div class="text-center">
                        <div class="text-3xl mb-2">⏱️</div>
                        <div class="font-semibold">{{ $tour->duration }} dakika</div>
                    </div>
                    
                    @if($tour->start_time)
                        <div class="text-center">
                            <div class="text-3xl mb-2">🕐</div>
                            <div class="font-semibold">{{ $tour->start_time }}</div>
                        </div>
                    @endif
                    
                    @if($tour->has_guide)
                        <div class="text-center">
                            <div class="text-3xl mb-2">👨‍🏫</div>
                            <div class="font-semibold">Rehber</div>
                        </div>
                    @endif
                    
                    @if($tour->has_transfer)
                        <div class="text-center">
                            <div class="text-3xl mb-2">🚐</div>
                            <div class="font-semibold">Transfer</div>
                        </div>
                    @endif
                </div>
                
                @if($tour->days->count() > 0)
                    <div class="mb-6">
                        <h3 class="font-bold mb-2">Müsait Günler:</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach($tour->days as $day)
                                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded">
                                    {{ ucfirst($day->day_code) }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-2xl font-bold mb-4">{{ __('messages.tour_details') }}</h2>
                <div class="prose max-w-none">
                    {!! $translation->description ?? '' !!}
                </div>
            </div>
            
            @if($translation->included_services)
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <h3 class="text-xl font-bold mb-4 text-green-600">✓ {{ __('messages.included') }}</h3>
                    <div class="prose max-w-none">
                        {!! nl2br(e($translation->included_services)) !!}
                    </div>
                </div>
            @endif
            
            @if($translation->excluded_services)
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <h3 class="text-xl font-bold mb-4 text-red-600">✗ {{ __('messages.excluded') }}</h3>
                    <div class="prose max-w-none">
                        {!! nl2br(e($translation->excluded_services)) !!}
                    </div>
                </div>
            @endif
            
            @if($translation->important_notes)
                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-6 mb-6">
                    <h3 class="text-xl font-bold mb-4">⚠️ {{ __('messages.important_notes') }}</h3>
                    <div class="prose max-w-none">
                        {!! nl2br(e($translation->important_notes)) !!}
                    </div>
                </div>
            @endif
            
            @if($tour->reviews->count() > 0)
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <h3 class="text-2xl font-bold mb-4">{{ __('messages.reviews') }} ({{ $tour->reviews->count() }})</h3>
                    
                    @php
                        $avgRating = $tour->reviews->avg('rating');
                    @endphp
                    
                    <div class="mb-6">
                        <div class="flex items-center gap-2">
                            <span class="text-4xl font-bold">{{ number_format($avgRating, 1) }}</span>
                            <div>
                                <div class="text-yellow-400">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $avgRating)
                                            ★
                                        @else
                                            ☆
                                        @endif
                                    @endfor
                                </div>
                                <div class="text-sm text-gray-600">{{ $tour->reviews->count() }} değerlendirme</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="space-y-4">
                        @foreach($tour->reviews as $review)
                            <div class="border-b pb-4">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="font-semibold">{{ $review->customer_name }}</span>
                                    <span class="text-yellow-400">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $review->rating)
                                                ★
                                            @else
                                                ☆
                                            @endif
                                        @endfor
                                    </span>
                                </div>
                                <p class="text-gray-600">{{ $review->comment }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
        
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-4">
                <h3 class="text-2xl font-bold mb-4">{{ __('messages.booking_form') }}</h3>
                
                <div class="mb-6">
                    <div class="text-3xl font-bold text-blue-600 mb-2">{{ format_price($tour->price) }}</div>
                    <p class="text-sm text-gray-600">Kişi başı fiyat</p>
                </div>
                
                <form action="{{ route('booking.store', ['locale' => app()->getLocale()]) }}" method="POST">
                    @csrf
                    <input type="hidden" name="tour_id" value="{{ $tour->id }}">
                    
                    <div class="mb-4">
                        <label class="block font-semibold mb-2">{{ __('messages.date') }}</label>
                        <input type="date" name="booking_date" required min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                               class="w-full px-4 py-2 border rounded-lg">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block font-semibold mb-2">{{ __('messages.adults') }}</label>
                        <input type="number" name="number_of_adults" value="1" min="1" required
                               class="w-full px-4 py-2 border rounded-lg" onchange="calculateTotal()">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block font-semibold mb-2">{{ __('messages.children') }}</label>
                        <input type="number" name="number_of_children" value="0" min="0"
                               class="w-full px-4 py-2 border rounded-lg" onchange="calculateTotal()">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block font-semibold mb-2">{{ __('messages.name') }}</label>
                        <input type="text" name="customer_name" required
                               class="w-full px-4 py-2 border rounded-lg">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block font-semibold mb-2">{{ __('messages.email') }}</label>
                        <input type="email" name="customer_email" required
                               class="w-full px-4 py-2 border rounded-lg">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block font-semibold mb-2">{{ __('messages.phone') }}</label>
                        <input type="tel" name="customer_phone" required
                               class="w-full px-4 py-2 border rounded-lg">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block font-semibold mb-2">Otel Adı</label>
                        <input type="text" name="hotel_name"
                               class="w-full px-4 py-2 border rounded-lg">
                    </div>
                    
                    <div class="mb-6">
                        <label class="block font-semibold mb-2">Notlar</label>
                        <textarea name="notes" rows="3"
                                  class="w-full px-4 py-2 border rounded-lg"></textarea>
                    </div>
                    
                    <input type="hidden" name="total_price" id="total_price" value="{{ $tour->price }}">
                    
                    <div class="bg-gray-100 p-4 rounded-lg mb-4">
                        <div class="flex justify-between items-center">
                            <span class="font-semibold">{{ __('messages.total') }}:</span>
                            <span class="text-2xl font-bold text-blue-600" id="total_display">{{ format_price($tour->price) }}</span>
                        </div>
                    </div>
                    
                    <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white py-3 rounded-lg font-bold">
                        {{ __('messages.book_now') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    @if($similarTours->count() > 0)
        <div class="mt-16">
            <h2 class="text-3xl font-bold mb-8">Benzer Turlar</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                @foreach($similarTours as $similarTour)
                    @php
                        $simTranslation = $similarTour->translations->first();
                        $simSlug = get_slug($similarTour);
                    @endphp
                    
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                        @if($similarTour->image)
                            <img src="{{ asset('storage/' . $similarTour->image) }}" alt="{{ $simTranslation->name ?? '' }}" 
                                 class="w-full h-40 object-cover">
                        @endif
                        
                        <div class="p-4">
                            <h3 class="font-bold mb-2">{{ $simTranslation->name ?? '' }}</h3>
                            <div class="flex items-center justify-between">
                                <span class="text-lg font-bold text-blue-600">{{ format_price($similarTour->price) }}</span>
                                <a href="{{ route('tour.show', ['locale' => app()->getLocale(), 'slug' => $simSlug]) }}" 
                                   class="text-blue-600 hover:underline text-sm">
                                    {{ __('messages.view_details') }}
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

<script>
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
