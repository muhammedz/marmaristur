@extends('frontend.layouts.app')

@section('title', __('messages.privacy_policy') . ' - Marmaris Tours')

@section('content')
<div class="hero-pattern py-16">
    <div class="container mx-auto px-4">
        <div class="text-center text-white">
            <h1 class="text-4xl md:text-5xl font-bold">{{ __('messages.privacy_policy') }}</h1>
        </div>
    </div>
</div>

<div class="container mx-auto px-4 py-16">
    <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-lg p-8 md:p-12">
        <div class="prose prose-lg max-w-none">
            <h2>{{ __('messages.privacy_intro_title') }}</h2>
            <p>{{ __('messages.privacy_intro_text') }}</p>

            <h3>{{ __('messages.privacy_collection_title') }}</h3>
            <p>{{ __('messages.privacy_collection_text') }}</p>
            <ul>
                <li>{{ __('messages.privacy_collection_1') }}</li>
                <li>{{ __('messages.privacy_collection_2') }}</li>
                <li>{{ __('messages.privacy_collection_3') }}</li>
                <li>{{ __('messages.privacy_collection_4') }}</li>
            </ul>

            <h3>{{ __('messages.privacy_usage_title') }}</h3>
            <p>{{ __('messages.privacy_usage_text') }}</p>
            <ul>
                <li>{{ __('messages.privacy_usage_1') }}</li>
                <li>{{ __('messages.privacy_usage_2') }}</li>
                <li>{{ __('messages.privacy_usage_3') }}</li>
                <li>{{ __('messages.privacy_usage_4') }}</li>
            </ul>

            <h3>{{ __('messages.privacy_protection_title') }}</h3>
            <p>{{ __('messages.privacy_protection_text') }}</p>

            <h3>{{ __('messages.privacy_cookies_title') }}</h3>
            <p>{{ __('messages.privacy_cookies_text') }}</p>

            <h3>{{ __('messages.privacy_rights_title') }}</h3>
            <p>{{ __('messages.privacy_rights_text') }}</p>
            <ul>
                <li>{{ __('messages.privacy_rights_1') }}</li>
                <li>{{ __('messages.privacy_rights_2') }}</li>
                <li>{{ __('messages.privacy_rights_3') }}</li>
                <li>{{ __('messages.privacy_rights_4') }}</li>
            </ul>

            <h3>{{ __('messages.privacy_contact_title') }}</h3>
            <p>{{ __('messages.privacy_contact_text') }}</p>
            <p>
                <strong>Email:</strong> info@marmaristours.com<br>
                <strong>{{ __('messages.phone') }}:</strong> +90 252 XXX XX XX
            </p>

            <p class="text-sm text-gray-500 mt-8">{{ __('messages.last_updated') }}: {{ date('d.m.Y') }}</p>
        </div>
    </div>
</div>
@endsection
