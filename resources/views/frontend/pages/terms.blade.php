@extends('frontend.layouts.app')

@section('title', __('messages.terms_conditions') . ' - Marmaris Tours')

@section('content')
<div class="hero-pattern py-16">
    <div class="container mx-auto px-4">
        <div class="text-center text-white">
            <h1 class="text-4xl md:text-5xl font-bold">{{ __('messages.terms_conditions') }}</h1>
        </div>
    </div>
</div>

<div class="container mx-auto px-4 py-16">
    <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-lg p-8 md:p-12">
        <div class="prose prose-lg max-w-none">
            <h2>{{ __('messages.terms_intro_title') }}</h2>
            <p>{{ __('messages.terms_intro_text') }}</p>

            <h3>{{ __('messages.terms_booking_title') }}</h3>
            <p>{{ __('messages.terms_booking_text') }}</p>
            <ul>
                <li>{{ __('messages.terms_booking_1') }}</li>
                <li>{{ __('messages.terms_booking_2') }}</li>
                <li>{{ __('messages.terms_booking_3') }}</li>
                <li>{{ __('messages.terms_booking_4') }}</li>
            </ul>

            <h3>{{ __('messages.terms_payment_title') }}</h3>
            <p>{{ __('messages.terms_payment_text') }}</p>

            <h3>{{ __('messages.terms_cancellation_title') }}</h3>
            <p>{{ __('messages.terms_cancellation_text') }}</p>
            <ul>
                <li>{{ __('messages.terms_cancellation_1') }}</li>
                <li>{{ __('messages.terms_cancellation_2') }}</li>
                <li>{{ __('messages.terms_cancellation_3') }}</li>
            </ul>

            <h3>{{ __('messages.terms_changes_title') }}</h3>
            <p>{{ __('messages.terms_changes_text') }}</p>

            <h3>{{ __('messages.terms_liability_title') }}</h3>
            <p>{{ __('messages.terms_liability_text') }}</p>

            <h3>{{ __('messages.terms_conduct_title') }}</h3>
            <p>{{ __('messages.terms_conduct_text') }}</p>
            <ul>
                <li>{{ __('messages.terms_conduct_1') }}</li>
                <li>{{ __('messages.terms_conduct_2') }}</li>
                <li>{{ __('messages.terms_conduct_3') }}</li>
                <li>{{ __('messages.terms_conduct_4') }}</li>
            </ul>

            <h3>{{ __('messages.terms_force_majeure_title') }}</h3>
            <p>{{ __('messages.terms_force_majeure_text') }}</p>

            <h3>{{ __('messages.terms_disputes_title') }}</h3>
            <p>{{ __('messages.terms_disputes_text') }}</p>

            <p class="text-sm text-gray-500 mt-8">{{ __('messages.last_updated') }}: {{ date('d.m.Y') }}</p>
        </div>
    </div>
</div>
@endsection
