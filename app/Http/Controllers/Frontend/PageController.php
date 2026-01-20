<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Services\SlugService;

class PageController extends Controller
{
    protected $slugService;

    public function __construct(SlugService $slugService)
    {
        $this->slugService = $slugService;
    }

    public function show($locale, $slug)
    {
        $page = $this->slugService->findBySlug(Page::class, $slug, $locale);
        
        if (!$page) {
            abort(404);
        }
        
        $page->load([
            'translations' => function($q) use ($locale) {
                $q->where('locale', $locale);
            },
            'slugs'
        ]);
        
        return view('frontend.pages.show', compact('page'));
    }
    
    public function about()
    {
        return view('frontend.pages.about');
    }
    
    public function privacy()
    {
        return view('frontend.pages.privacy');
    }
    
    public function terms()
    {
        return view('frontend.pages.terms');
    }
}
