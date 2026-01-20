<?php

namespace App\Models;

use App\Traits\HasSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tour extends Model
{
    use HasSlug, SoftDeletes;

    protected $fillable = [
        'price',
        'duration',
        'start_time',
        'end_time',
        'has_guide',
        'has_transfer',
        'has_meal',
        'transfer_note',
        'image',
        'gallery',
        'category_id',
        'is_active',
        'featured',
        'view_count',
        'sort_order'
    ];

    protected $casts = [
        'has_guide' => 'boolean',
        'has_transfer' => 'boolean',
        'has_meal' => 'boolean',
        'is_active' => 'boolean',
        'featured' => 'boolean',
        'gallery' => 'array',
        'price' => 'decimal:2',
    ];

    public function translations()
    {
        return $this->hasMany(TourTranslation::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function prices()
    {
        return $this->hasMany(TourPrice::class);
    }

    public function days()
    {
        return $this->hasMany(TourDay::class);
    }

    public function reviews()
    {
        return $this->hasMany(TourReview::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    public function incrementViewCount()
    {
        $this->increment('view_count');
    }
}
