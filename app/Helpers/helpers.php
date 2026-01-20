<?php

use App\Models\Slug;
use App\Services\SlugService;

if (!function_exists('current_locale')) {
    function current_locale() {
        return app()->getLocale();
    }
}

if (!function_exists('get_slug')) {
    function get_slug($model, $locale = null) {
        $locale = $locale ?? current_locale();
        return $model->slugs()->where('locale', $locale)->where('is_active', 1)->first()?->slug;
    }
}

if (!function_exists('find_by_slug')) {
    function find_by_slug($modelClass, $slug, $locale = null) {
        $locale = $locale ?? current_locale();
        $slugRecord = Slug::where('sluggable_type', $modelClass)
            ->where('locale', $locale)
            ->where('slug', $slug)
            ->where('is_active', 1)
            ->firstOrFail();
        
        return $slugRecord->sluggable;
    }
}

if (!function_exists('translate')) {
    function translate($model, $field, $locale = null) {
        $locale = $locale ?? current_locale();
        return $model->translations->where('locale', $locale)->first()?->$field ?? '';
    }
}

if (!function_exists('locale_route')) {
    function locale_route($locale, $model = null) {
        if ($model && method_exists($model, 'slugs')) {
            $slug = get_slug($model, $locale);
            if ($slug) {
                $type = class_basename($model);
                $routeName = strtolower($type) . '.show';
                return route($routeName, ['locale' => $locale, 'slug' => $slug]);
            }
        }
        return url("/{$locale}");
    }
}

if (!function_exists('hreflang_tags')) {
    function hreflang_tags($model) {
        $tags = [];
        foreach (config('app.locales') as $locale) {
            $slug = get_slug($model, $locale);
            if ($slug) {
                $type = strtolower(class_basename($model));
                $tags[] = [
                    'locale' => $locale,
                    'url' => url("/{$locale}/{$type}/{$slug}")
                ];
            }
        }
        return $tags;
    }
}

if (!function_exists('format_price')) {
    function format_price($price, $currency = 'TRY') {
        return number_format($price, 2) . ' ' . $currency;
    }
}
