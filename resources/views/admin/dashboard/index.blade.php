@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm">Toplam Tur</p>
                <p class="text-3xl font-bold">{{ $stats['total_tours'] }}</p>
            </div>
            <div class="text-4xl">🎫</div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm">Toplam Rezervasyon</p>
                <p class="text-3xl font-bold">{{ $stats['total_bookings'] }}</p>
            </div>
            <div class="text-4xl">📝</div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm">Bekleyen</p>
                <p class="text-3xl font-bold text-orange-600">{{ $stats['pending_bookings'] }}</p>
            </div>
            <div class="text-4xl">⏳</div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm">Toplam Gelir</p>
                <p class="text-3xl font-bold text-green-600">{{ number_format($stats['total_revenue'], 2) }} ₺</p>
            </div>
            <div class="text-4xl">💰</div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b">
            <h2 class="text-xl font-bold">Son Rezervasyonlar</h2>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                @foreach($recentBookings as $booking)
                    <div class="flex items-center justify-between border-b pb-4">
                        <div>
                            <p class="font-semibold">{{ $booking->customer_name }}</p>
                            <p class="text-sm text-gray-600">{{ $booking->tour->translations->first()->name ?? '' }}</p>
                            <p class="text-xs text-gray-500">{{ $booking->created_at->format('d.m.Y H:i') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold">{{ format_price($booking->total_price) }}</p>
                            <span class="text-xs px-2 py-1 rounded 
                                {{ $booking->booking_status == 'pending' ? 'bg-orange-100 text-orange-800' : '' }}
                                {{ $booking->booking_status == 'confirmed' ? 'bg-green-100 text-green-800' : '' }}">
                                {{ ucfirst($booking->booking_status) }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b">
            <h2 class="text-xl font-bold">Popüler Turlar</h2>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                @foreach($popularTours as $tour)
                    <div class="flex items-center justify-between border-b pb-4">
                        <div>
                            <p class="font-semibold">{{ $tour->translations->first()->name ?? '' }}</p>
                            <p class="text-sm text-gray-600">{{ $tour->view_count }} görüntülenme</p>
                        </div>
                        <div>
                            <a href="{{ route('admin.tours.edit', $tour) }}" 
                               class="text-blue-600 hover:underline text-sm">
                                Düzenle
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
