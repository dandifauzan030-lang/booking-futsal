<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Field;
use App\Services\FinanceService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FinanceController extends Controller
{
    public function __construct(
        protected FinanceService $financeService
    ) {}

    /**
     * Halaman utama keuangan dengan filter dinamis.
     */
    public function index(Request $request): View
    {
        $type     = $request->input('type', 'daily');
        $bookings = collect();
        $total    = 0;
        $filterLabel = '';

        // ── Harian ───────────────────────────────────────────
        if ($type === 'daily') {
            $date = $request->input('date', now()->toDateString());
            $bookings = $this->financeService->getDailyReport($date);
            $total = (float) $bookings->sum('total_price');
            $filterLabel = 'Harian: ' . Carbon::parse($date)->translatedFormat('l, d F Y');
        }

        // ── Bulanan ──────────────────────────────────────────
        if ($type === 'monthly') {
            $year  = $request->input('year', now()->year);
            $month = $request->input('month', now()->month);
            $bookings = $this->financeService->getMonthlyReport((int) $year, (int) $month);
            $total = (float) $bookings->sum('total_price');
            $filterLabel = 'Bulanan: ' . Carbon::create($year, $month)->translatedFormat('F Y');
        }

        // ── Per Lapangan ─────────────────────────────────────
        if ($type === 'field') {
            $fieldId = $request->input('field_id');
            $from    = $request->input('date_from', now()->startOfMonth()->toDateString());
            $to      = $request->input('date_to', now()->toDateString());

            if ($fieldId) {
                $bookings = $this->financeService->getFieldReport((int) $fieldId, $from, $to);
                $total = (float) $bookings->sum('total_price');
                $field = Field::find($fieldId);
                $filterLabel = 'Lapangan: ' . ($field->name ?? '-') . ' (' . Carbon::parse($from)->format('d M Y') . ' — ' . Carbon::parse($to)->format('d M Y') . ')';
            }
        }

        $fields = Field::where('status', 'active')->orderBy('name')->get();

        return view('admin.finance.index', compact('bookings', 'total', 'type', 'fields', 'filterLabel'));
    }
}
