<?php

namespace App\Traits;

use App\Models\Slug;
use App\Services\SlugService;

trait HasSlug
{
    public function slugs()
    {
        return $this->morphMany(Slug::class, 'sluggable');
    }
    
    public function getSlugAttribute($locale = null)
    {
        $locale = $locale ?? app()->getLocale();
        return $this->slugs()->where('locale', $locale)->where('is_active', 1)->first()?->slug;
    }
    
    public function getUrlAttribute($locale = null)
    {
        $locale = $locale ?? app()->getLocale();
        $slug = $this->getSlugAttribute($locale);
        $type = strtolower(class_basename($this));
        return url("/{$locale}/{$type}/{$slug}");
    }
    
    protected static function bootHasSlug()
    {
        static::saved(function ($model) {
            if ($model->slugs) {
                $model->slugs->each(function ($slugRecord) {
                    app(SlugService::class)->clearCache($slugRecord->slug, $slugRecord->locale);
                });
            }
        });
        
        static::deleted(function ($model) {
            if ($model->slugs) {
                $model->slugs->each(function ($slugRecord) {
                    app(SlugService::class)->clearCache($slugRecord->slug, $slugRecord->locale);
                });
            }
        });
    }
}
