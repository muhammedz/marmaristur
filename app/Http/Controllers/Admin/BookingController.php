<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Exports\BookingsExport;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['tour.translations', 'language']);
        
        if ($request->has('status')) {
            $query->where('booking_status', $request->status);
        }
        
        if ($request->has('date_from')) {
            $query->whereDate('booking_date', '>=', $request->date_from);
        }
        
        if ($request->has('date_to')) {
            $query->whereDate('booking_date', '<=', $request->date_to);
        }
        
        $bookings = $query->orderBy('created_at', 'desc')->paginate(20);
        
        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['tour.translations', 'language']);
        
        return view('admin.bookings.show', compact('booking'));
    }

    public function update(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'booking_status' => 'required|in:pending,confirmed,completed,cancelled',
            'payment_status' => 'required|in:pending,paid,cancelled',
            'admin_notes' => 'nullable|string',
        ]);
        
        $booking->update($validated);
        
        return redirect()->route('admin.bookings.show', $booking)
            ->with('success', 'Rezervasyon güncellendi.');
    }
    
    public function export(Request $request)
    {
        $query = Booking::with(['tour.translations', 'language']);
        
        if ($request->has('status')) {
            $query->where('booking_status', $request->status);
        }
        
        if ($request->has('date_from')) {
            $query->whereDate('booking_date', '>=', $request->date_from);
        }
        
        if ($request->has('date_to')) {
            $query->whereDate('booking_date', '<=', $request->date_to);
        }
        
        $bookings = $query->orderBy('created_at', 'desc')->get();
        
        $export = new BookingsExport($bookings);
        return $export->export();
    }
}
