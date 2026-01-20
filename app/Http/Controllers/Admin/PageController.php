<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageTranslation;
use App\Models\ActivityLog;
use App\Services\SlugService;
use Illuminate\Http\Request;

class PageController extends Controller
{
    protected $slugService;

    public function __construct(SlugService $slugService)
    {
        $this->slugService = $slugService;
    }

    public function index()
    {
        $pages = Page::with('translations')->get();
        
        return view('admin.pages.index', compact('pages'));
    }

    public function create()
    {
        $locales = config('app.locales');
        
        return view('admin.pages.create', compact('locales'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'is_active' => 'boolean',
        ]);
        
        $page = Page::create($validated);
        
        foreach (config('app.locales') as $locale) {
            $translation = PageTranslation::create([
                'page_id' => $page->id,
                'locale' => $locale,
                'title' => $request->input("title_{$locale}"),
                'content' => $request->input("content_{$locale}"),
                'meta_title' => $request->input("meta_title_{$locale}"),
                'meta_description' => $request->input("meta_description_{$locale}"),
            ]);
            
            $slug = $request->input("slug_{$locale}") 
                ?? $this->slugService->generate($page, $translation->title, $locale);
            
            $this->slugService->update($page, $slug, $locale);
        }
        
        ActivityLog::log('create', $page);
        
        return redirect()->route('admin.pages.index')
            ->with('success', 'Sayfa başarıyla oluşturuldu.');
    }

    public function edit(Page $page)
    {
        $page->load(['translations', 'slugs']);
        $locales = config('app.locales');
        
        return view('admin.pages.edit', compact('page', 'locales'));
    }

    public function update(Request $request, Page $page)
    {
        $validated = $request->validate([
            'is_active' => 'boolean',
        ]);
        
        $oldValues = $page->toArray();
        $page->update($validated);
        
        foreach (config('app.locales') as $locale) {
            $translation = $page->translations()->where('locale', $locale)->first();
            
            if ($translation) {
                $translation->update([
                    'title' => $request->input("title_{$locale}"),
                    'content' => $request->input("content_{$locale}"),
                    'meta_title' => $request->input("meta_title_{$locale}"),
                    'meta_description' => $request->input("meta_description_{$locale}"),
                ]);
            }
            
            if ($request->has("slug_{$locale}")) {
                $slug = $request->input("slug_{$locale}");
                $this->slugService->update($page, $slug, $locale);
            }
        }
        
        ActivityLog::log('update', $page, $oldValues, $page->toArray());
        
        return redirect()->route('admin.pages.index')
            ->with('success', 'Sayfa başarıyla güncellendi.');
    }

    public function destroy(Page $page)
    {
        ActivityLog::log('delete', $page);
        $page->delete();
        
        return redirect()->route('admin.pages.index')
            ->with('success', 'Sayfa başarıyla silindi.');
    }
}
