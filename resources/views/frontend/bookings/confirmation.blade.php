@extends('frontend.layouts.app')

@section('title', 'Rezervasyon Onayı - Marmaris Tours')

@section('content')
<div class="container mx-auto px-4 py-16">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow-lg p-8 text-center">
            <div class="text-6xl mb-4">✓</div>
            <h1 class="text-3xl font-bold mb-4 text-green-600">{{ __('messages.booking_success') }}</h1>
            <p class="text-gray-600 mb-8">Rezervasyon numaranız: <strong>#{{ $booking->id }}</strong></p>
            
            <div class="bg-gray-50 rounded-lg p-6 text-left mb-8">
                <h2 class="text-xl font-bold mb-4">Rezervasyon Detayları</h2>
                
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tur:</span>
                        <span class="font-semibold">{{ $booking->tour->translations->first()->name ?? '' }}</span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tarih:</span>
                        <span class="font-semibold">{{ $booking->booking_date->format('d.m.Y') }}</span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-gray-600">Yetişkin:</span>
                        <span class="font-semibold">{{ $booking->number_of_adults }}</span>
                    </div>
                    
                    @if($booking->number_of_children > 0)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Çocuk:</span>
                            <span class="font-semibold">{{ $booking->number_of_children }}</span>
                        </div>
                    @endif
                    
                    <div class="flex justify-between border-t pt-3">
                        <span class="text-gray-600">Toplam Tutar:</span>
                        <span class="text-2xl font-bold text-blue-600">{{ format_price($booking->total_price, $booking->currency) }}</span>
                    </div>
                </div>
            </div>
            
            <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-8 text-left">
                <p class="text-sm text-gray-700">
                    <strong>Önemli:</strong> Rezervasyon onay mailiniz <strong>{{ $booking->customer_email }}</strong> adresine gönderilmiştir. 
                    Lütfen e-postanızı kontrol edin. Spam klasörünü de kontrol etmeyi unutmayın.
                </p>
            </div>
            
            <div class="space-y-3">
                <a href="{{ route('home', ['locale' => app()->getLocale()]) }}" 
                   class="block bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg font-semibold">
                    Ana Sayfaya Dön
                </a>
                
                <a href="{{ route('tours.index', ['locale' => app()->getLocale()]) }}" 
                   class="block bg-gray-200 hover:bg-gray-300 text-gray-800 py-3 rounded-lg font-semibold">
                    Diğer Turları İncele
                </a>
            </div>
        </div>
        
        <div class="mt-8 text-center text-gray-600">
            <p>Sorularınız için bizimle iletişime geçebilirsiniz:</p>
            <p class="font-semibold mt-2">
                📞 +90 252 XXX XX XX | 
                📧 info@marmaristours.com
            </p>
        </div>
    </div>
</div>
@endsection
