<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\TourPackage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!auth()->user()->isAdmin()) {
                abort(403);
            }
            return $next($request);
        });
    }

    public function index()
    {
        $stats = [
            'total_bookings' => Booking::count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'total_revenue' => Booking::where('status', 'approved')->sum('total_amount'),
            'total_users' => User::where('is_admin', false)->count(),
            'total_packages' => TourPackage::count(),
            'active_packages' => TourPackage::where('is_active', true)->count(),
        ];

        // Recent bookings
        $recentBookings = Booking::with(['user', 'tourPackage'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // Monthly revenue data for chart
        $monthlyRevenue = Booking::where('status', 'approved')
            ->select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('YEAR(created_at) as year'),
                DB::raw('SUM(total_amount) as revenue')
            )
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->take(12)
            ->get();

        // Popular packages
        $popularPackages = TourPackage::withCount('bookings')
            ->orderBy('bookings_count', 'desc')
            ->take(5)
            ->get();

        // Booking status distribution
        $bookingStatus = Booking::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        return view('admin.dashboard', compact('stats', 'recentBookings', 'monthlyRevenue', 'popularPackages', 'bookingStatus'));
    }
}
