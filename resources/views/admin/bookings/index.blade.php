@extends('admin.layouts.app')

@section('title', 'Rezervasyonlar')
@section('page-title', 'Rezervasyonlar')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <form method="GET" class="flex gap-4">
        <select name="status" class="px-4 py-2 border rounded-lg">
            <option value="">Tüm Durumlar</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Bekleyen</option>
            <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Onaylı</option>
            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Tamamlandı</option>
            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>İptal</option>
        </select>
        
        <input type="date" name="date_from" value="{{ request('date_from') }}" 
               placeholder="Başlangıç" class="px-4 py-2 border rounded-lg">
        
        <input type="date" name="date_to" value="{{ request('date_to') }}" 
               placeholder="Bitiş" class="px-4 py-2 border rounded-lg">
        
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
            Filtrele
        </button>
        
        @if(request()->hasAny(['status', 'date_from', 'date_to']))
            <a href="{{ route('admin.bookings.index') }}" 
               class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-2 rounded-lg">
                Temizle
            </a>
        @endif
    </form>
    
    <a href="{{ route('admin.bookings.export', request()->all()) }}" 
       class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg inline-flex items-center">
        <i class="fas fa-file-excel mr-2"></i>
        Excel'e Aktar
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Müşteri</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tur</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tarih</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tutar</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Durum</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">İşlemler</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @foreach($bookings as $booking)
                <tr>
                    <td class="px-6 py-4">#{{ $booking->id }}</td>
                    <td class="px-6 py-4">
                        <div class="font-semibold">{{ $booking->customer_name }}</div>
                        <div class="text-sm text-gray-600">{{ $booking->customer_email }}</div>
                        <div class="text-sm text-gray-600">{{ $booking->customer_phone }}</div>
                    </td>
                    <td class="px-6 py-4">
                        {{ $booking->tour->translations->first()->name ?? '' }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $booking->booking_date->format('d.m.Y') }}
                    </td>
                    <td class="px-6 py-4 font-semibold">
                        {{ format_price($booking->total_price, $booking->currency) }}
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded 
                            {{ $booking->booking_status == 'pending' ? 'bg-orange-100 text-orange-800' : '' }}
                            {{ $booking->booking_status == 'confirmed' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $booking->booking_status == 'completed' ? 'bg-blue-100 text-blue-800' : '' }}
                            {{ $booking->booking_status == 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                            {{ ucfirst($booking->booking_status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <a href="{{ route('admin.bookings.show', $booking) }}" 
                           class="text-blue-600 hover:underline">Detay</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $bookings->links() }}
</div>
@endsection
