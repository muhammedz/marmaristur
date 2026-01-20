<?php

namespace App\Services;

use App\Models\Slug;
use App\Models\SlugRedirect;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;

class SlugService
{
    public function generate($model, $title, $locale)
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $counter = 1;
        
        while ($this->slugExists($slug, $locale, $model)) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }
        
        return $slug;
    }
    
    public function slugExists($slug, $locale, $excludeModel = null)
    {
        $query = Slug::where('locale', $locale)->where('slug', $slug);
        
        if ($excludeModel) {
            $query->where(function($q) use ($excludeModel) {
                $q->where('sluggable_type', '!=', get_class($excludeModel))
                  ->orWhere('sluggable_id', '!=', $excludeModel->id);
            });
        }
        
        return $query->exists();
    }
    
    public function update($model, $newSlug, $locale)
    {
        $oldSlugRecord = $model->slugs()->where('locale', $locale)->first();
        
        if ($oldSlugRecord && $oldSlugRecord->slug !== $newSlug) {
            SlugRedirect::create([
                'old_slug' => $oldSlugRecord->slug,
                'new_slug' => $newSlug,
                'locale' => $locale,
                'sluggable_type' => get_class($model),
                'sluggable_id' => $model->id,
                'redirect_type' => 301
            ]);
            
            $oldSlugRecord->update(['is_active' => 0]);
            $this->clearCache($oldSlugRecord->slug, $locale);
        }
        
        $slugRecord = $model->slugs()->updateOrCreate(
            ['locale' => $locale, 'is_active' => 1],
            ['slug' => $newSlug]
        );
        
        $this->cacheSlug($slugRecord);
        
        return $slugRecord;
    }
    
    public function findBySlug($modelClass, $slug, $locale)
    {
        $cacheKey = "slug:{$locale}:{$slug}";
        
        return Cache::remember($cacheKey, 3600, function() use ($modelClass, $slug, $locale) {
            $slugRecord = Slug::where('sluggable_type', $modelClass)
                ->where('locale', $locale)
                ->where('slug', $slug)
                ->where('is_active', 1)
                ->first();
            
            return $slugRecord ? $slugRecord->sluggable : null;
        });
    }
    
    public function cacheSlug($slugRecord)
    {
        $cacheKey = "slug:{$slugRecord->locale}:{$slugRecord->slug}";
        Cache::put($cacheKey, $slugRecord->sluggable, 3600);
    }
    
    public function clearCache($slug, $locale)
    {
        $cacheKey = "slug:{$locale}:{$slug}";
        Cache::forget($cacheKey);
    }
}
