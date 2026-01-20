<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $locale = app()->getLocale();
        
        $featuredTours = Tour::with(['translations' => function($q) use ($locale) {
            $q->where('locale', $locale);
        }, 'category.translations', 'slugs'])
            ->active()
            ->featured()
            ->limit(6)
            ->get();
        
        $popularTours = Tour::with(['translations' => function($q) use ($locale) {
            $q->where('locale', $locale);
        }, 'category.translations', 'slugs'])
            ->active()
            ->orderBy('view_count', 'desc')
            ->limit(8)
            ->get();
        
        $categories = Category::with(['translations' => function($q) use ($locale) {
            $q->where('locale', $locale);
        }, 'slugs'])
            ->active()
            ->ordered()
            ->get();
        
        return view('frontend.home.index', compact('featuredTours', 'popularTours', 'categories'));
    }
}
