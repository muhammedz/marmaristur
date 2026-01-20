@extends('admin.layouts.app')

@section('title', 'Kategori Düzenle')
@section('page-title', 'Kategori Düzenle')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <form action="{{ route('admin.categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-6">
            <h3 class="text-lg font-bold mb-4">Genel Bilgiler</h3>
            
            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="block font-semibold mb-2">İkon (Emoji)</label>
                    <input type="text" name="icon" value="{{ $category->icon }}" placeholder="🎫"
                           class="w-full px-4 py-2 border rounded-lg">
                </div>
                
                <div>
                    <label class="block font-semibold mb-2">Sıra</label>
                    <input type="number" name="sort_order" value="{{ $category->sort_order }}"
                           class="w-full px-4 py-2 border rounded-lg">
                </div>
                
                <div class="flex items-center">
                    <label class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" {{ $category->is_active ? 'checked' : '' }} class="mr-2">
                        Aktif
                    </label>
                </div>
            </div>
        </div>
        
        <div class="mb-6">
            <h3 class="text-lg font-bold mb-4">Çeviriler</h3>
            
            <div class="border rounded-lg">
                @foreach($locales as $index => $locale)
                    @php
                        $translation = $category->translations->where('locale', $locale)->first();
                        $slug = $category->slugs->where('locale', $locale)->first();
                    @endphp
                    
                    <div class="p-4 {{ $index > 0 ? 'border-t' : '' }}">
                        <h4 class="font-bold mb-4 text-blue-600">{{ strtoupper($locale) }}</h4>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block font-semibold mb-2">Kategori Adı *</label>
                                <input type="text" name="name_{{ $locale }}" value="{{ $translation->name ?? '' }}" required
                                       class="w-full px-4 py-2 border rounded-lg">
                            </div>
                            
                            <div>
                                <label class="block font-semibold mb-2">Slug</label>
                                <input type="text" name="slug_{{ $locale }}" value="{{ $slug->slug ?? '' }}"
                                       class="w-full px-4 py-2 border rounded-lg">
                                <p class="text-xs text-gray-500 mt-1">Boş bırakılırsa otomatik oluşturulur</p>
                            </div>
                            
                            <div>
                                <label class="block font-semibold mb-2">Açıklama</label>
                                <textarea name="description_{{ $locale }}" rows="2"
                                          class="w-full px-4 py-2 border rounded-lg">{{ $translation->description ?? '' }}</textarea>
                            </div>
                            
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block font-semibold mb-2">Meta Title</label>
                                    <input type="text" name="meta_title_{{ $locale }}" value="{{ $translation->meta_title ?? '' }}"
                                           class="w-full px-4 py-2 border rounded-lg">
                                </div>
                                
                                <div>
                                    <label class="block font-semibold mb-2">Meta Description</label>
                                    <input type="text" name="meta_description_{{ $locale }}" value="{{ $translation->meta_description ?? '' }}"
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
            
            <a href="{{ route('admin.categories.index') }}" 
               class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-3 rounded-lg">
                İptal
            </a>
        </div>
    </form>
</div>
@endsection
