@extends('admin.layouts.app')

@section('title', 'Tur Düzenle')
@section('page-title', 'Tur Düzenle')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <form action="{{ route('admin.tours.update', $tour) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="mb-6">
            <h3 class="text-lg font-bold mb-4">Genel Bilgiler</h3>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold mb-2">Fiyat (TRY)</label>
                    <input type="number" name="price" step="0.01" value="{{ $tour->price }}" required
                           class="w-full px-4 py-2 border rounded-lg">
                </div>
                
                <div>
                    <label class="block font-semibold mb-2">Süre (dakika)</label>
                    <input type="number" name="duration" value="{{ $tour->duration }}" required
                           class="w-full px-4 py-2 border rounded-lg">
                </div>
                
                <div>
                    <label class="block font-semibold mb-2">Kategori</label>
                    <select name="category_id" required class="w-full px-4 py-2 border rounded-lg">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $tour->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->translations->first()->name ?? '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label class="block font-semibold mb-2">Görsel</label>
                    <input type="file" name="image" accept="image/*"
                           class="w-full px-4 py-2 border rounded-lg">
                    @if($tour->image)
                        <img src="{{ asset('storage/' . $tour->image) }}" alt="" class="mt-2 w-32 h-32 object-cover rounded">
                    @endif
                </div>
            </div>
            
            <div class="mt-4 flex gap-4">
                <label class="flex items-center">
                    <input type="checkbox" name="has_guide" value="1" {{ $tour->has_guide ? 'checked' : '' }} class="mr-2">
                    Rehber Dahil
                </label>
                
                <label class="flex items-center">
                    <input type="checkbox" name="has_transfer" value="1" {{ $tour->has_transfer ? 'checked' : '' }} class="mr-2">
                    Transfer Dahil
                </label>
                
                <label class="flex items-center">
                    <input type="checkbox" name="has_meal" value="1" {{ $tour->has_meal ? 'checked' : '' }} class="mr-2">
                    Yemek Dahil
                </label>
                
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" {{ $tour->is_active ? 'checked' : '' }} class="mr-2">
                    Aktif
                </label>
                
                <label class="flex items-center">
                    <input type="checkbox" name="featured" value="1" {{ $tour->featured ? 'checked' : '' }} class="mr-2">
                    Öne Çıkan
                </label>
            </div>
        </div>
        
        <div class="mb-6">
            <h3 class="text-lg font-bold mb-4">Çeviriler</h3>
            
            <div class="border rounded-lg">
                @foreach($locales as $index => $locale)
                    @php
                        $translation = $tour->translations->where('locale', $locale)->first();
                        $slug = $tour->slugs->where('locale', $locale)->first();
                    @endphp
                    
                    <div class="p-4 {{ $index > 0 ? 'border-t' : '' }}">
                        <h4 class="font-bold mb-4 text-blue-600">{{ strtoupper($locale) }}</h4>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block font-semibold mb-2">Tur Adı *</label>
                                <input type="text" name="name_{{ $locale }}" value="{{ $translation->name ?? '' }}" required
                                       class="w-full px-4 py-2 border rounded-lg">
                            </div>
                            
                            <div>
                                <label class="block font-semibold mb-2">Slug</label>
                                <input type="text" name="slug_{{ $locale }}" value="{{ $slug->slug ?? '' }}"
                                       class="w-full px-4 py-2 border rounded-lg">
                            </div>
                            
                            <div>
                                <label class="block font-semibold mb-2">Kısa Açıklama</label>
                                <textarea name="short_description_{{ $locale }}" rows="2"
                                          class="w-full px-4 py-2 border rounded-lg">{{ $translation->short_description ?? '' }}</textarea>
                            </div>
                            
                            <div>
                                <label class="block font-semibold mb-2">Detaylı Açıklama</label>
                                <textarea name="description_{{ $locale }}" rows="4"
                                          class="w-full px-4 py-2 border rounded-lg">{{ $translation->description ?? '' }}</textarea>
                            </div>
                            
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block font-semibold mb-2">Meta Title *</label>
                                    <input type="text" name="meta_title_{{ $locale }}" value="{{ $translation->meta_title ?? '' }}" required
                                           class="w-full px-4 py-2 border rounded-lg">
                                </div>
                                
                                <div>
                                    <label class="block font-semibold mb-2">Meta Description *</label>
                                    <input type="text" name="meta_description_{{ $locale }}" value="{{ $translation->meta_description ?? '' }}" required
                                           class="w-full px-4 py-2 border rounded-lg">
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        
        <div class="flex gap-4">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">
                Güncelle
            </button>
            
            <a href="{{ route('admin.tours.index') }}" 
               class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-3 rounded-lg">
                İptal
            </a>
        </div>
    </form>
</div>
@endsection
