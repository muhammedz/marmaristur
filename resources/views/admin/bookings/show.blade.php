@extends('admin.layouts.app')

@section('title', 'Rezervasyon Detayı')
@section('page-title', 'Rezervasyon #' . $booking->id)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h3 class="text-xl font-bold mb-4">Müşteri Bilgileri</h3>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600">Ad Soyad</p>
                    <p class="font-semibold">{{ $booking->customer_name }}</p>
                </div>
                
                <div>
                    <p class="text-sm text-gray-600">E-posta</p>
                    <p class="font-semibold">{{ $booking->customer_email }}</p>
                </div>
                
                <div>
                    <p class="text-sm text-gray-600">Telefon</p>
                    <p class="font-semibold">{{ $booking->customer_phone }}</p>
                </div>
                
                @if($booking->customer_country)
                    <div>
                        <p class="text-sm text-gray-600">Ülke</p>
                        <p class="font-semibold">{{ $booking->customer_country }}</p>
                    </div>
                @endif
                
                @if($booking->hotel_name)
                    <div>
                        <p class="text-sm text-gray-600">Otel</p>
                        <p class="font-semibold">{{ $booking->hotel_name }}</p>
                    </div>
                @endif
                
                @if($booking->room_number)
                    <div>
                        <p class="text-sm text-gray-600">Oda No</p>
                        <p class="font-semibold">{{ $booking->room_number }}</p>
                    </div>
                @endif
            </div>
            
            @if($booking->notes)
                <div class="mt-4 p-4 bg-gray-50 rounded">
                    <p class="text-sm text-gray-600 mb-1">Müşteri Notları</p>
                    <p>{{ $booking->notes }}</p>
                </div>
            @endif
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-xl font-bold mb-4">Tur Bilgileri</h3>
            
            <div class="space-y-3">
                <div>
                    <p class="text-sm text-gray-600">Tur Adı</p>
                    <p class="font-semibold">{{ $booking->tour->translations->first()->name ?? '' }}</p>
                </div>
                
                <div>
                    <p class="text-sm text-gray-600">Tur Tarihi</p>
                    <p class="font-semibold">{{ $booking->booking_date->format('d.m.Y') }}</p>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Yetişkin</p>
                        <p class="font-semibold">{{ $booking->number_of_adults }}</p>
                    </div>
                    
                    <div>
                        <p class="text-sm text-gray-600">Çocuk</p>
                        <p class="font-semibold">{{ $booking->number_of_children }}</p>
                    </div>
                </div>
                
                <div>
                    <p class="text-sm text-gray-600">Toplam Tutar</p>
                    <p class="text-2xl font-bold text-blue-600">{{ format_price($booking->total_price, $booking->currency) }}</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="lg:col-span-1">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-xl font-bold mb-4">Durum Güncelle</h3>
            
            <form action="{{ route('admin.bookings.update', $booking) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-4">
                    <label class="block font-semibold mb-2">Rezervasyon Durumu</label>
                    <select name="booking_status" class="w-full px-4 py-2 border rounded-lg">
                        <option value="pending" {{ $booking->booking_status == 'pending' ? 'selected' : '' }}>Bekleyen</option>
                        <option value="confirmed" {{ $booking->booking_status == 'confirmed' ? 'selected' : '' }}>Onaylı</option>
                        <option value="completed" {{ $booking->booking_status == 'completed' ? 'selected' : '' }}>Tamamlandı</option>
                        <option value="cancelled" {{ $booking->booking_status == 'cancelled' ? 'selected' : '' }}>İptal</option>
                    </select>
                </div>
                
                <div class="mb-4">
                    <label class="block font-semibold mb-2">Ödeme Durumu</label>
                    <select name="payment_status" class="w-full px-4 py-2 border rounded-lg">
                        <option value="pending" {{ $booking->payment_status == 'pending' ? 'selected' : '' }}>Bekleyen</option>
                        <option value="paid" {{ $booking->payment_status == 'paid' ? 'selected' : '' }}>Ödendi</option>
                        <option value="cancelled" {{ $booking->payment_status == 'cancelled' ? 'selected' : '' }}>İptal</option>
                    </select>
                </div>
                
                <div class="mb-4">
                    <label class="block font-semibold mb-2">Admin Notları</label>
                    <textarea name="admin_notes" rows="4" class="w-full px-4 py-2 border rounded-lg">{{ $booking->admin_notes }}</textarea>
                </div>
                
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg">
                    Güncelle
                </button>
            </form>
        </div>
        
        <div class="bg-gray-50 rounded-lg p-4 mt-4">
            <p class="text-sm text-gray-600">Oluşturulma: {{ $booking->created_at->format('d.m.Y H:i') }}</p>
            <p class="text-sm text-gray-600">Güncelleme: {{ $booking->updated_at->format('d.m.Y H:i') }}</p>
        </div>
    </div>
</div>
@endsection
