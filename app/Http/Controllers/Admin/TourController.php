<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use App\Models\TourTranslation;
use App\Models\Category;
use App\Models\ActivityLog;
use App\Services\SlugService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TourController extends Controller
{
    protected $slugService;

    public function __construct(SlugService $slugService)
    {
        $this->slugService = $slugService;
    }

    public function index()
    {
        $tours = Tour::with(['translations', 'category.translations'])
            ->orderBy('sort_order')
            ->paginate(20);
        
        return view('admin.tours.index', compact('tours'));
    }

    public function create()
    {
        $categories = Category::with('translations')->active()->get();
        $locales = config('app.locales');
        
        return view('admin.tours.create', compact('categories', 'locales'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'price' => 'required|numeric',
            'duration' => 'required|integer',
            'category_id' => 'required|exists:categories,id',
            'has_guide' => 'boolean',
            'has_transfer' => 'boolean',
            'has_meal' => 'boolean',
            'image' => 'nullable|image|max:2048',
        ]);
        
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('tours', 'public');
        }
        
        $tour = Tour::create($validated);
        
        foreach (config('app.locales') as $locale) {
            $translation = TourTranslation::create([
                'tour_id' => $tour->id,
                'locale' => $locale,
                'name' => $request->input("name_{$locale}"),
                'short_description' => $request->input("short_description_{$locale}"),
                'description' => $request->input("description_{$locale}"),
                'included_services' => $request->input("included_services_{$locale}"),
                'excluded_services' => $request->input("excluded_services_{$locale}"),
                'important_notes' => $request->input("important_notes_{$locale}"),
                'meta_title' => $request->input("meta_title_{$locale}"),
                'meta_description' => $request->input("meta_description_{$locale}"),
            ]);
            
            $slug = $request->input("slug_{$locale}") 
                ?? $this->slugService->generate($tour, $translation->name, $locale);
            
            $this->slugService->update($tour, $slug, $locale);
        }
        
        ActivityLog::log('create', $tour);
        
        return redirect()->route('admin.tours.index')
            ->with('success', 'Tur başarıyla oluşturuldu.');
    }

    public function edit(Tour $tour)
    {
        $tour->load(['translations', 'slugs']);
        $categories = Category::with('translations')->active()->get();
        $locales = config('app.locales');
        
        return view('admin.tours.edit', compact('tour', 'categories', 'locales'));
    }

    public function update(Request $request, Tour $tour)
    {
        $validated = $request->validate([
            'price' => 'required|numeric',
            'duration' => 'required|integer',
            'category_id' => 'required|exists:categories,id',
            'has_guide' => 'boolean',
            'has_transfer' => 'boolean',
            'has_meal' => 'boolean',
            'image' => 'nullable|image|max:2048',
        ]);
        
        if ($request->hasFile('image')) {
            if ($tour->image) {
                Storage::disk('public')->delete($tour->image);
            }
            $validated['image'] = $request->file('image')->store('tours', 'public');
        }
        
        $oldValues = $tour->toArray();
        $tour->update($validated);
        
        foreach (config('app.locales') as $locale) {
            $translation = $tour->translations()->where('locale', $locale)->first();
            
            if ($translation) {
                $translation->update([
                    'name' => $request->input("name_{$locale}"),
                    'short_description' => $request->input("short_description_{$locale}"),
                    'description' => $request->input("description_{$locale}"),
                    'included_services' => $request->input("included_services_{$locale}"),
                    'excluded_services' => $request->input("excluded_services_{$locale}"),
                    'important_notes' => $request->input("important_notes_{$locale}"),
                    'meta_title' => $request->input("meta_title_{$locale}"),
                    'meta_description' => $request->input("meta_description_{$locale}"),
                ]);
            }
            
            if ($request->has("slug_{$locale}")) {
                $slug = $request->input("slug_{$locale}");
                $this->slugService->update($tour, $slug, $locale);
            }
        }
        
        ActivityLog::log('update', $tour, $oldValues, $tour->toArray());
        
        return redirect()->route('admin.tours.index')
            ->with('success', 'Tur başarıyla güncellendi.');
    }

    public function destroy(Tour $tour)
    {
        if ($tour->image) {
            Storage::disk('public')->delete($tour->image);
        }
        
        ActivityLog::log('delete', $tour);
        $tour->delete();
        
        return redirect()->route('admin.tours.index')
            ->with('success', 'Tur başarıyla silindi.');
    }
}
