<?php

namespace App\Http\Controllers;

use App\Models\Tour;
use App\Models\Category;
use App\Models\Page;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index()
    {
        $locales = config('app.locales');
        
        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">';
        
        // Ana sayfa
        foreach ($locales as $locale) {
            $xml .= '<url>';
            $xml .= '<loc>' . url("/{$locale}") . '</loc>';
            $xml .= '<changefreq>daily</changefreq>';
            $xml .= '<priority>1.0</priority>';
            
            foreach ($locales as $altLocale) {
                $xml .= '<xhtml:link rel="alternate" hreflang="' . $altLocale . '" href="' . url("/{$altLocale}") . '" />';
            }
            
            $xml .= '</url>';
        }
        
        // Turlar
        $tours = Tour::with('slugs')->active()->get();
        foreach ($tours as $tour) {
            foreach ($locales as $locale) {
                $slug = $tour->slugs->where('locale', $locale)->where('is_active', 1)->first();
                if ($slug) {
                    $xml .= '<url>';
                    $xml .= '<loc>' . url("/{$locale}/tur/{$slug->slug}") . '</loc>';
                    $xml .= '<lastmod>' . $tour->updated_at->toAtomString() . '</lastmod>';
                    $xml .= '<changefreq>weekly</changefreq>';
                    $xml .= '<priority>0.8</priority>';
                    
                    foreach ($locales as $altLocale) {
                        $altSlug = $tour->slugs->where('locale', $altLocale)->where('is_active', 1)->first();
                        if ($altSlug) {
                            $xml .= '<xhtml:link rel="alternate" hreflang="' . $altLocale . '" href="' . url("/{$altLocale}/tur/{$altSlug->slug}") . '" />';
                        }
                    }
                    
                    $xml .= '</url>';
                }
            }
        }
        
        // Kategoriler
        foreach ($locales as $locale) {
            $xml .= '<url>';
            $xml .= '<loc>' . url("/{$locale}/turlar") . '</loc>';
            $xml .= '<changefreq>daily</changefreq>';
            $xml .= '<priority>0.9</priority>';
            $xml .= '</url>';
        }
        
        $xml .= '</urlset>';
        
        return response($xml, 200)->header('Content-Type', 'application/xml');
    }
}
