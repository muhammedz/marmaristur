<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\CategoryTranslation;
use App\Models\ActivityLog;
use App\Services\SlugService;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    protected $slugService;

    public function __construct(SlugService $slugService)
    {
        $this->slugService = $slugService;
    }

    public function index()
    {
        $categories = Category::with('translations')
            ->orderBy('sort_order')
            ->get();
        
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        $locales = config('app.locales');
        
        return view('admin.categories.create', compact('locales'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'icon' => 'nullable|string',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ]);
        
        $category = Category::create($validated);
        
        foreach (config('app.locales') as $locale) {
            $translation = CategoryTranslation::create([
                'category_id' => $category->id,
                'locale' => $locale,
                'name' => $request->input("name_{$locale}"),
                'description' => $request->input("description_{$locale}"),
                'meta_title' => $request->input("meta_title_{$locale}"),
                'meta_description' => $request->input("meta_description_{$locale}"),
            ]);
            
            $slug = $request->input("slug_{$locale}") 
                ?? $this->slugService->generate($category, $translation->name, $locale);
            
            $this->slugService->update($category, $slug, $locale);
        }
        
        ActivityLog::log('create', $category);
        
        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori başarıyla oluşturuldu.');
    }

    public function edit(Category $category)
    {
        $category->load(['translations', 'slugs']);
        $locales = config('app.locales');
        
        return view('admin.categories.edit', compact('category', 'locales'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'icon' => 'nullable|string',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ]);
        
        $oldValues = $category->toArray();
        $category->update($validated);
        
        foreach (config('app.locales') as $locale) {
            $translation = $category->translations()->where('locale', $locale)->first();
            
            if ($translation) {
                $translation->update([
                    'name' => $request->input("name_{$locale}"),
                    'description' => $request->input("description_{$locale}"),
                    'meta_title' => $request->input("meta_title_{$locale}"),
                    'meta_description' => $request->input("meta_description_{$locale}"),
                ]);
            }
            
            if ($request->has("slug_{$locale}")) {
                $slug = $request->input("slug_{$locale}");
                $this->slugService->update($category, $slug, $locale);
            }
        }
        
        ActivityLog::log('update', $category, $oldValues, $category->toArray());
        
        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori başarıyla güncellendi.');
    }

    public function destroy(Category $category)
    {
        ActivityLog::log('delete', $category);
        $category->delete();
        
        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori başarıyla silindi.');
    }
}
