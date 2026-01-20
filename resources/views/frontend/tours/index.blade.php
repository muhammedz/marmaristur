@extends('frontend.layouts.app')

@section('title', __('messages.tours') . ' - Marmaris Tours')

@section('content')
<div class="bg-gray-100 py-8">
    <div class="container mx-auto px-4">
        <h1 class="text-4xl font-bold mb-2">{{ __('messages.all_tours') }}</h1>
        <nav class="text-sm text-gray-600">
            <a href="{{ route('home', ['locale' => app()->getLocale()]) }}" class="hover:text-blue-600">{{ __('messages.home') }}</a>
            <span class="mx-2">/</span>
            <span>{{ __('messages.tours') }}</span>
        </nav>
    </div>
</div>

<div class="container mx-auto px-4 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <aside class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-bold mb-4">{{ __('messages.filter') }}</h3>
                
                <form method="GET" action="{{ route('tours.index', ['locale' => app()->getLocale()]) }}">
                    <div class="mb-6">
                        <label class="block font-semibold mb-2">{{ __('messages.categories') }}</label>
                        @foreach($categories as $category)
                            @php $translation = $category->translations->first(); @endphp
                            <label class="flex items-center mb-2">
                                <input type="radio" name="category" value="{{ $category->id }}" 
                                       {{ request('category') == $category->id ? 'checked' : '' }}
                                       class="mr-2">
                                {{ $translation->name ?? '' }}
                            </label>
                        @endforeach
                    </div>
                    
                    <div class="mb-6">
                        <label class="block font-semibold mb-2">{{ __('messages.price') }}</label>
                        <div class="flex gap-2">
                            <input type="number" name="min_price" placeholder="Min" 
                                   value="{{ request('min_price') }}"
                                   class="w-full px-3 py-2 border rounded">
                            <input type="number" name="max_price" placeholder="Max" 
                                   value="{{ request('max_price') }}"
                                   class="w-full px-3 py-2 border rounded">
                        </div>
                    </div>
                    
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg">
                        {{ __('messages.filter') }}
                    </button>
                    
                    @if(request()->hasAny(['category', 'min_price', 'max_price']))
                        <a href="{{ route('tours.index', ['locale' => app()->getLocale()]) }}" 
                           class="block text-center mt-2 text-gray-600 hover:text-blue-600">
                            Filtreleri Temizle
                        </a>
                    @endif
                </form>
            </div>
        </aside>
        
        <div class="lg:col-span-3">
            <div class="flex justify-between items-center mb-6">
                <p class="text-gray-600">{{ $tours->total() }} tur bulundu</p>
                
                <select name="sort" onchange="window.location.href='{{ route('tours.index', ['locale' => app()->getLocale()]) }}?sort=' + this.value" 
                        class="px-4 py-2 border rounded-lg">
                    <option value="">{{ __('messages.sort_by') }}</option>
                    <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Fiyat (Düşük-Yüksek)</option>
                    <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Fiyat (Yüksek-Düşük)</option>
                    <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Popülerlik</option>
                </select>
            </div>
            
                @if($tours->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($tours as $tour)
                        @php
                            $translation = $tour->translations->where('locale', app()->getLocale())->first() 
                                           ?? $tour->translations->first();
                            $slug = get_slug($tour);
                        @endphp
                        
                        @if($translation && $slug)
                        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                            @if($tour->image)
                                <img src="{{ asset('storage/' . $tour->image) }}" alt="{{ $translation->name ?? '' }}" 
                                     class="w-full h-48 object-cover">
                            @else
                                <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                                    <span class="text-gray-400">No Image</span>
                                </div>
                            @endif
                            
                            <div class="p-4">
                                <h3 class="text-xl font-bold mb-2">{{ $translation->name ?? '' }}</h3>
                                <p class="text-gray-600 mb-4 text-sm">{{ Str::limit($translation->short_description ?? '', 80) }}</p>
                                
                                <div class="flex items-center gap-2 mb-4 text-sm text-gray-600">
                                    @if($tour->has_guide)
                                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded">Rehber</span>
                                    @endif
                                    @if($tour->has_transfer)
                                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded">Transfer</span>
                                    @endif
                                    @if($tour->has_meal)
                                        <span class="bg-orange-100 text-orange-800 px-2 py-1 rounded">Yemek</span>
                                    @endif
                                </div>
                                
                                <div class="flex items-center justify-between">
                                    <span class="text-2xl font-bold text-blue-600">{{ format_price($tour->price) }}</span>
                                    <a href="{{ route('tour.show', ['locale' => app()->getLocale(), 'slug' => $slug]) }}" 
                                       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                                        {{ __('messages.view_details') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endif
                    @endforeach
                </div>
                
                <div class="mt-8">
                    {{ $tours->links() }}
                </div>
            @else
                <div class="bg-white rounded-lg shadow-md p-12 text-center">
                    <p class="text-gray-600 text-lg">Tur bulunamadı.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
