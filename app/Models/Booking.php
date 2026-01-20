<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'tour_id',
        'language_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_country',
        'hotel_name',
        'room_number',
        'booking_date',
        'number_of_adults',
        'number_of_children',
        'total_price',
        'currency',
        'payment_method',
        'payment_status',
        'booking_status',
        'notes',
        'admin_notes'
    ];

    protected $casts = [
        'booking_date' => 'date',
        'total_price' => 'decimal:2',
    ];

    public function tour()
    {
        return $this->belongsTo(Tour::class);
    }

    public function language()
    {
        return $this->belongsTo(Language::class);
    }

    public function scopePending($query)
    {
        return $query->where('booking_status', 'pending');
    }

    public function scopeConfirmed($query)
    {
        return $query->where('booking_status', 'confirmed');
    }
}
