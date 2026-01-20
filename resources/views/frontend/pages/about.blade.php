@extends('frontend.layouts.app')

@section('title', __('messages.about_us') . ' - Marmaris Tours')
@section('meta_description', __('messages.about_description'))

@section('content')
<div class="hero-pattern py-16">
    <div class="container mx-auto px-4">
        <div class="text-center text-white">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">{{ __('messages.about_us') }}</h1>
            <p class="text-xl opacity-90">{{ __('messages.about_subtitle') }}</p>
        </div>
    </div>
</div>

<div class="container mx-auto px-4 py-16">
    <!-- Company Story -->
    <div class="max-w-4xl mx-auto mb-16">
        <div class="bg-white rounded-2xl shadow-lg p-8 md:p-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-6">{{ __('messages.our_story') }}</h2>
            <div class="prose prose-lg max-w-none text-gray-600 space-y-4">
                <p>{{ __('messages.about_story_1') }}</p>
                <p>{{ __('messages.about_story_2') }}</p>
                <p>{{ __('messages.about_story_3') }}</p>
            </div>
        </div>
    </div>

    <!-- Mission & Vision -->
    <div class="grid md:grid-cols-2 gap-8 mb-16">
        <div class="bg-white rounded-2xl shadow-lg p-8 card-hover">
            <div class="feature-icon">
                <i class="fas fa-bullseye"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-4 text-center">{{ __('messages.our_mission') }}</h3>
            <p class="text-gray-600 text-center">{{ __('messages.mission_text') }}</p>
        </div>
        
        <div class="bg-white rounded-2xl shadow-lg p-8 card-hover">
            <div class="feature-icon">
                <i class="fas fa-eye"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-4 text-center">{{ __('messages.our_vision') }}</h3>
            <p class="text-gray-600 text-center">{{ __('messages.vision_text') }}</p>
        </div>
    </div>

    <!-- Why Choose Us -->
    <div class="max-w-6xl mx-auto mb-16">
        <h2 class="text-3xl font-bold text-gray-900 mb-12 text-center">{{ __('messages.why_choose_us') }}</h2>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="feature-icon">
                    <i class="fas fa-award"></i>
                </div>
                <h4 class="text-xl font-semibold text-gray-900 mb-3">{{ __('messages.professional_service') }}</h4>
                <p class="text-gray-600">{{ __('messages.professional_service_text') }}</p>
            </div>
            
            <div class="text-center">
                <div class="feature-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h4 class="text-xl font-semibold text-gray-900 mb-3">{{ __('messages.experienced_guides') }}</h4>
                <p class="text-gray-600">{{ __('messages.experienced_guides_text') }}</p>
            </div>
            
            <div class="text-center">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h4 class="text-xl font-semibold text-gray-900 mb-3">{{ __('messages.safe_tours') }}</h4>
                <p class="text-gray-600">{{ __('messages.safe_tours_text') }}</p>
            </div>
            
            <div class="text-center">
                <div class="feature-icon">
                    <i class="fas fa-star"></i>
                </div>
                <h4 class="text-xl font-semibold text-gray-900 mb-3">{{ __('messages.best_prices') }}</h4>
                <p class="text-gray-600">{{ __('messages.best_prices_text') }}</p>
            </div>
            
            <div class="text-center">
                <div class="feature-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h4 class="text-xl font-semibold text-gray-900 mb-3">{{ __('messages.24_7_support') }}</h4>
                <p class="text-gray-600">{{ __('messages.24_7_support_text') }}</p>
            </div>
            
            <div class="text-center">
                <div class="feature-icon">
                    <i class="fas fa-heart"></i>
                </div>
                <h4 class="text-xl font-semibold text-gray-900 mb-3">{{ __('messages.customer_satisfaction') }}</h4>
                <p class="text-gray-600">{{ __('messages.customer_satisfaction_text') }}</p>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl shadow-xl p-12 text-white">
        <div class="grid md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-5xl font-bold mb-2">15+</div>
                <div class="text-lg opacity-90">{{ __('messages.years_experience') }}</div>
            </div>
            <div>
                <div class="text-5xl font-bold mb-2">50K+</div>
                <div class="text-lg opacity-90">{{ __('messages.happy_customers') }}</div>
            </div>
            <div>
                <div class="text-5xl font-bold mb-2">100+</div>
                <div class="text-lg opacity-90">{{ __('messages.tours_available') }}</div>
            </div>
            <div>
                <div class="text-5xl font-bold mb-2">4.9/5</div>
                <div class="text-lg opacity-90">{{ __('messages.average_rating') }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
