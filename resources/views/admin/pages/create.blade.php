@extends('admin.layouts.app')

@section('title', 'Yeni Sayfa Ekle')
@section('page-title', 'Yeni Sayfa Ekle')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <form action="{{ route('admin.pages.store') }}" method="POST">
        @csrf
        
        <div class="mb-6">
            <label class="flex items-center">
                <input type="checkbox" name="is_active" value="1" checked class="mr-2">
                <span class="font-semibold">Aktif</span>
            </label>
        </div>
        
        <div class="mb-6">
            <h3 class="text-lg font-bold mb-4">Çeviriler</h3>
            
            <div class="border rounded-lg">
                @foreach($locales as $index => $locale)
                    <div class="p-4 {{ $index > 0 ? 'border-t' : '' }}">
                        <h4 class="font-bold mb-4 text-blue-600">{{ strtoupper($locale) }}</h4>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block font-semibold mb-2">Başlık *</label>
                                <input type="text" name="title_{{ $locale }}" required
                                       class="w-full px-4 py-2 border rounded-lg">
                            </div>
                            
                            <div>
                                <label class="block font-semibold mb-2">Slug</label>
                                <input type="text" name="slug_{{ $locale }}"
                                       class="w-full px-4 py-2 border rounded-lg">
                                <p class="text-xs text-gray-500 mt-1">Boş bırakılırsa otomatik oluşturulur</p>
                            </div>
                            
                            <div>
                                <label class="block font-semibold mb-2">İçerik</label>
                                <textarea name="content_{{ $locale }}" rows="10"
                                          class="w-full px-4 py-2 border rounded-lg"></textarea>
                            </div>
                            
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block font-semibold mb-2">Meta Title</label>
                                    <input type="text" name="meta_title_{{ $locale }}"
                                           class="w-full px-4 py-2 border rounded-lg">
                                </div>
                                
                                <div>
                                    <label class="block font-semibold mb-2">Meta Description</label>
                                    <input type="text" name="meta_description_{{ $locale }}"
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
                Kaydet
            </button>
            
            <a href="{{ route('admin.pages.index') }}" 
               class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-3 rounded-lg">
                İptal
            </a>
        </div>
    </form>
</div>
@endsection
