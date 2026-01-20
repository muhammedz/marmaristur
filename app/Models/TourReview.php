<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TourReview extends Model
{
    protected $fillable = [
        'tour_id',
        'customer_name',
        'customer_email',
        'rating',
        'comment',
        'is_approved',
        'locale'
    ];

    protected $casts = [
        'is_approved' => 'boolean',
    ];

    public function tour()
    {
        return $this->belongsTo(Tour::class);
    }

    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }
}
