<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\FinanceService;
use App\Models\Field;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function __construct(
        protected FinanceService $financeService
    ) {}

    /**
     * Export laporan keuangan ke CSV.
     */
    public function export(Request $request): StreamedResponse
    {
        $type = $request->input('type', 'daily');
        $bookings = collect();
        $filenameSuffix = '';

        if ($type === 'daily') {
            $date = $request->input('date', now()->toDateString());
            $bookings = $this->financeService->getDailyReport($date);
            $filenameSuffix = 'harian-' . $date;
        }

        if ($type === 'monthly') {
            $year  = $request->input('year', now()->year);
            $month = $request->input('month', now()->month);
            $bookings = $this->financeService->getMonthlyReport((int) $year, (int) $month);
            $filenameSuffix = 'bulanan-' . $year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT);
        }

        if ($type === 'field') {
            $fieldId = $request->input('field_id');
            $from    = $request->input('date_from', now()->startOfMonth()->toDateString());
            $to      = $request->input('date_to', now()->toDateString());

            if ($fieldId) {
                $bookings = $this->financeService->getFieldReport((int) $fieldId, $from, $to);
                $field = Field::find($fieldId);
                $filenameSuffix = 'lapangan-' . str_replace(' ', '-', strtolower($field->name ?? 'all')) . '-' . $from . '-to-' . $to;
            }
        }

        $filename = 'laporan-keuangan-' . $filenameSuffix . '.csv';

        return response()->streamDownload(function () use ($bookings) {
            $handle = fopen('php://output', 'w');

            // BOM for Excel UTF-8 compatibility
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // Header row
            fputcsv($handle, [
                'No',
                'Kode Booking',
                'Tanggal',
                'User',
                'Lapangan',
                'Jam Mulai',
                'Jam Selesai',
                'Durasi (jam)',
                'Total (Rp)',
            ], ';');

            // Data rows
            $no = 1;
            $grandTotal = 0;

            foreach ($bookings as $booking) {
                fputcsv($handle, [
                    $no++,
                    $booking->booking_code,
                    Carbon::parse($booking->booking_date)->format('d/m/Y'),
                    $booking->user->name,
                    $booking->field->name,
                    $booking->start_time,
                    $booking->end_time,
                    $booking->duration_hours,
                    number_format((float) $booking->total_price, 0, ',', '.'),
                ], ';');

                $grandTotal += (float) $booking->total_price;
            }

            // Total row
            fputcsv($handle, [
                '', '', '', '', '', '', '',
                'TOTAL',
                number_format($grandTotal, 0, ',', '.'),
            ], ';');

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
