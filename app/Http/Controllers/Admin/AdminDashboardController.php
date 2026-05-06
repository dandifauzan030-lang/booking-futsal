<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Field;
use Carbon\Carbon;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();
        $startOfMonth = $today->copy()->startOfMonth();
        $endOfMonth   = $today->copy()->endOfMonth();

        // ── KPI Metrics ──────────────────────────────────────
        $bookingsToday = Booking::whereDate('booking_date', $today)->count();

        $revenueToday = Booking::whereDate('booking_date', $today)
            ->whereIn('status', [Booking::STATUS_CONFIRMED, Booking::STATUS_COMPLETED])
            ->sum('total_price');

        $pendingConfirmation = Booking::where('status', Booking::STATUS_PENDING_CONFIRMATION)->count();

        $bookingsThisMonth = Booking::whereBetween('booking_date', [$startOfMonth, $endOfMonth])->count();

        // ── Recent Bookings ──────────────────────────────────
        $recentBookings = Booking::with('user', 'field')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'bookingsToday',
            'revenueToday',
            'pendingConfirmation',
            'bookingsThisMonth',
            'recentBookings',
        ));
    }
}
