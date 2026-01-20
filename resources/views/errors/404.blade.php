@extends('frontend.layouts.app')

@section('title', '404 - Sayfa Bulunamadı')

@section('content')
<div class="container mx-auto px-4 py-20 text-center">
    <div class="max-w-2xl mx-auto">
        <h1 class="text-9xl font-bold text-gray-300">404</h1>
        <h2 class="text-3xl font-bold mb-4">Sayfa Bulunamadı</h2>
        <p class="text-gray-600 mb-8">
            Aradığınız sayfa mevcut değil veya taşınmış olabilir.
        </p>
        
        <div class="flex justify-center gap-4">
            <a href="{{ route('home', ['locale' => app()->getLocale()]) }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">
                Ana Sayfaya Dön
            </a>
            
            <a href="{{ route('tours.index', ['locale' => app()->getLocale()]) }}" 
               class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-3 rounded-lg">
                Turları İncele
            </a>
        </div>
    </div>
</div>
@endsection
