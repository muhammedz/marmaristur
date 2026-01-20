<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use App\Models\Booking;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_tours' => Tour::count(),
            'total_bookings' => Booking::count(),
            'pending_bookings' => Booking::where('booking_status', 'pending')->count(),
            'total_revenue' => Booking::where('payment_status', 'paid')->sum('total_price'),
        ];
        
        $recentBookings = Booking::with(['tour.translations', 'language'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        $popularTours = Tour::with('translations')
            ->orderBy('view_count', 'desc')
            ->limit(5)
            ->get();
        
        return view('admin.dashboard.index', compact('stats', 'recentBookings', 'popularTours'));
    }
}
