<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Tour;
use App\Models\Language;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tour_id' => 'required|exists:tours,id',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email',
            'customer_phone' => 'required|string',
            'customer_country' => 'nullable|string',
            'hotel_name' => 'nullable|string',
            'room_number' => 'nullable|string',
            'booking_date' => 'required|date|after:today',
            'number_of_adults' => 'required|integer|min:1',
            'number_of_children' => 'nullable|integer|min:0',
            'total_price' => 'required|numeric',
            'notes' => 'nullable|string',
        ]);
        
        $locale = app()->getLocale();
        $language = Language::where('code', $locale)->first();
        
        $validated['language_id'] = $language->id;
        $validated['currency'] = 'TRY';
        $validated['payment_method'] = 'cash';
        $validated['payment_status'] = 'pending';
        $validated['booking_status'] = 'pending';
        
        $booking = Booking::create($validated);
        
        return redirect()->route('booking.confirmation', ['locale' => $locale, 'id' => $booking->id])
            ->with('success', __('messages.booking_success'));
    }

    public function confirmation($locale, $id)
    {
        $booking = Booking::with(['tour.translations' => function($q) use ($locale) {
            $q->where('locale', $locale);
        }])->findOrFail($id);
        
        return view('frontend.bookings.confirmation', compact('booking'));
    }
}
