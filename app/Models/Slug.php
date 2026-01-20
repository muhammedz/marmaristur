<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slug extends Model
{
    protected $fillable = [
        'sluggable_type',
        'sluggable_id',
        'locale',
        'slug',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function sluggable()
    {
        return $this->morphTo();
    }
}
