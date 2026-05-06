<?php

namespace App\Services;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;

class FinanceService
{
    /**
     * Laporan harian — booking confirmed pada tanggal tertentu.
     */
    public function getDailyReport(string $date): Collection
    {
        return Booking::with('user', 'field')
            ->whereIn('status', [Booking::STATUS_CONFIRMED, Booking::STATUS_COMPLETED])
            ->whereDate('booking_date', $date)
            ->orderBy('start_time')
            ->get();
    }

    /**
     * Laporan bulanan — booking confirmed dalam satu bulan.
     */
    public function getMonthlyReport(int $year, int $month): Collection
    {
        return Booking::with('user', 'field')
            ->whereIn('status', [Booking::STATUS_CONFIRMED, Booking::STATUS_COMPLETED])
            ->whereYear('booking_date', $year)
            ->whereMonth('booking_date', $month)
            ->orderBy('booking_date')
            ->orderBy('start_time')
            ->get();
    }

    /**
     * Laporan per lapangan — booking confirmed dalam rentang tanggal.
     */
    public function getFieldReport(int $fieldId, string $from, string $to): Collection
    {
        return Booking::with('user', 'field')
            ->whereIn('status', [Booking::STATUS_CONFIRMED, Booking::STATUS_COMPLETED])
            ->where('field_id', $fieldId)
            ->whereDate('booking_date', '>=', $from)
            ->whereDate('booking_date', '<=', $to)
            ->orderBy('booking_date')
            ->orderBy('start_time')
            ->get();
    }

    /**
     * Pendapatan hari ini (untuk dashboard).
     */
    public function getTodayRevenue(): float
    {
        return (float) Booking::whereIn('status', [Booking::STATUS_CONFIRMED, Booking::STATUS_COMPLETED])
            ->whereDate('booking_date', Carbon::today())
            ->sum('total_price');
    }

    /**
     * Pendapatan bulan ini (untuk dashboard).
     */
    public function getMonthRevenue(): float
    {
        return (float) Booking::whereIn('status', [Booking::STATUS_CONFIRMED, Booking::STATUS_COMPLETED])
            ->whereYear('booking_date', now()->year)
            ->whereMonth('booking_date', now()->month)
            ->sum('total_price');
    }
}
