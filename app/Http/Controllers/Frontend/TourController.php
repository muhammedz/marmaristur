<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use App\Models\Category;
use App\Services\SlugService;
use Illuminate\Http\Request;

class TourController extends Controller
{
    protected $slugService;

    public function __construct(SlugService $slugService)
    {
        $this->slugService = $slugService;
    }

    public function index(Request $request)
    {
        $locale = app()->getLocale();
        
        $query = Tour::with(['translations' => function($q) use ($locale) {
            $q->where('locale', $locale);
        }, 'category.translations', 'slugs'])
            ->active();
        
        if ($request->has('category')) {
            $query->where('category_id', $request->category);
        }
        
        if ($request->has('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        
        if ($request->has('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }
        
        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'price_asc':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('price', 'desc');
                    break;
                case 'popular':
                    $query->orderBy('view_count', 'desc');
                    break;
                default:
                    $query->orderBy('sort_order');
            }
        } else {
            $query->orderBy('sort_order');
        }
        
        $tours = $query->paginate(12);
        
        $categories = Category::with(['translations' => function($q) use ($locale) {
            $q->where('locale', $locale);
        }])->active()->ordered()->get();
        
        return view('frontend.tours.index', compact('tours', 'categories'));
    }

    public function show($locale, $slug)
    {
        $tour = $this->slugService->findBySlug(Tour::class, $slug, $locale);
        
        if (!$tour) {
            abort(404);
        }
        
        $tour->load([
            'translations' => function($q) use ($locale) {
                $q->where('locale', $locale);
            },
            'category.translations',
            'prices' => function($q) {
                $q->active()->valid();
            },
            'days',
            'reviews' => function($q) use ($locale) {
                $q->where('locale', $locale)->approved();
            },
            'slugs'
        ]);
        
        $tour->incrementViewCount();
        
        $similarTours = Tour::with(['translations' => function($q) use ($locale) {
            $q->where('locale', $locale);
        }, 'slugs'])
            ->where('category_id', $tour->category_id)
            ->where('id', '!=', $tour->id)
            ->active()
            ->limit(4)
            ->get();
        
        return view('frontend.tours.show', compact('tour', 'similarTours'));
    }
}
