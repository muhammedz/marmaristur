<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TourTranslation extends Model
{
    protected $fillable = [
        'tour_id',
        'locale',
        'name',
        'short_description',
        'description',
        'included_services',
        'excluded_services',
        'important_notes',
        'meta_title',
        'meta_description',
        'meta_keywords'
    ];

    public function tour()
    {
        return $this->belongsTo(Tour::class);
    }
}
