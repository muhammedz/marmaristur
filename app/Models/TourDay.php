<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TourDay extends Model
{
    protected $fillable = [
        'tour_id',
        'day_code',
        'is_available'
    ];

    protected $casts = [
        'is_available' => 'boolean',
    ];

    public function tour()
    {
        return $this->belongsTo(Tour::class);
    }
}
