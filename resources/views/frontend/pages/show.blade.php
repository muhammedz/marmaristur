@extends('frontend.layouts.app')

@php
    $translation = $page->translations->first();
@endphp

@section('title', $translation->meta_title ?? $translation->title)
@section('meta_description', $translation->meta_description ?? '')

@section('content')
<div class="bg-gray-100 py-8">
    <div class="container mx-auto px-4">
        <nav class="text-sm text-gray-600">
            <a href="{{ route('home', ['locale' => app()->getLocale()]) }}" class="hover:text-blue-600">{{ __('messages.home') }}</a>
            <span class="mx-2">/</span>
            <span>{{ $translation->title ?? '' }}</span>
        </nav>
    </div>
</div>

<div class="container mx-auto px-4 py-12">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-4xl font-bold mb-8">{{ $translation->title ?? '' }}</h1>
        
        <div class="bg-white rounded-lg shadow-md p-8 prose max-w-none">
            {!! $translation->content ?? '' !!}
        </div>
    </div>
</div>
@endsection
