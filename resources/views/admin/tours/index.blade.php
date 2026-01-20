@extends('admin.layouts.app')

@section('title', 'Turlar')
@section('page-title', 'Turlar')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.tours.create') }}" 
       class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg inline-block">
        + Yeni Tur Ekle
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Görsel</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tur Adı</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kategori</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fiyat</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Durum</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">İşlemler</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @foreach($tours as $tour)
                <tr>
                    <td class="px-6 py-4">
                        @if($tour->image)
                            <img src="{{ asset('storage/' . $tour->image) }}" alt="" class="w-16 h-16 object-cover rounded">
                        @else
                            <div class="w-16 h-16 bg-gray-200 rounded"></div>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-semibold">{{ $tour->translations->first()->name ?? '' }}</div>
                        <div class="text-sm text-gray-600">{{ $tour->view_count }} görüntülenme</div>
                    </td>
                    <td class="px-6 py-4">
                        {{ $tour->category->translations->first()->name ?? '' }}
                    </td>
                    <td class="px-6 py-4 font-semibold">
                        {{ format_price($tour->price) }}
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded {{ $tour->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $tour->is_active ? 'Aktif' : 'Pasif' }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex space-x-2">
                            <a href="{{ route('admin.tours.edit', $tour) }}" 
                               class="text-blue-600 hover:underline">Düzenle</a>
                            
                            <form action="{{ route('admin.tours.destroy', $tour) }}" method="POST" 
                                  onsubmit="return confirm('Silmek istediğinize emin misiniz?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Sil</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $tours->links() }}
</div>
@endsection
