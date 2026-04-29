<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Field;
use Carbon\Carbon;

class BookingService
{
    /**
     * Ambil slot yang tersedia dan yang sudah dipesan untuk lapangan pada tanggal tertentu.
     *
     * @return array{available: array, booked: array, all: array}
     */
    public function getAvailableSlots(Field $field, string $date): array
    {
        $openHour  = (int) Carbon::parse($field->open_time)->format('H');
        $closeHour = (int) Carbon::parse($field->close_time)->format('H');

        // Jika close_time = 00:00 (tengah malam), artikan sebagai 24
        if ($closeHour === 0) {
            $closeHour = 24;
        }

        // Ambil semua booking aktif (bukan cancelled) pada tanggal tersebut
        $existingBookings = Booking::where('field_id', $field->id)
            ->where('booking_date', $date)
            ->whereNotIn('status', [Booking::STATUS_CANCELLED])
            ->get(['start_time', 'end_time']);

        // Kumpulkan jam-jam yang sudah dipesan
        $bookedHours = [];
        foreach ($existingBookings as $booking) {
            $start = (int) Carbon::parse($booking->start_time)->format('H');
            $end   = (int) Carbon::parse($booking->end_time)->format('H');
            if ($end === 0) {
                $end = 24;
            }
            for ($h = $start; $h < $end; $h++) {
                $bookedHours[] = $h;
            }
        }
        $bookedHours = array_unique($bookedHours);

        // Bangun array slot lengkap
        $available = [];
        $booked    = [];
        $all       = [];

        for ($hour = $openHour; $hour < $closeHour; $hour++) {
            $slot = [
                'hour'       => $hour,
                'label'      => sprintf('%02d:00 - %02d:00', $hour, $hour + 1),
                'start_time' => sprintf('%02d:00', $hour),
                'end_time'   => sprintf('%02d:00', $hour + 1),
                'is_booked'  => in_array($hour, $bookedHours),
            ];

            $all[] = $slot;

            if ($slot['is_booked']) {
                $booked[] = $slot;
            } else {
                $available[] = $slot;
            }
        }

        return [
            'available' => $available,
            'booked'    => $booked,
            'all'       => $all,
        ];
    }

    /**
     * Cek apakah slot yang diminta bentrok dengan booking yang sudah ada.
     * Menggunakan lockForUpdate untuk mencegah race condition.
     */
    public function hasConflict(Field $field, string $date, string $startTime, string $endTime): bool
    {
        return Booking::where('field_id', $field->id)
            ->where('booking_date', $date)
            ->whereNotIn('status', [Booking::STATUS_CANCELLED])
            ->where(function ($query) use ($startTime, $endTime) {
                $query->where(function ($q) use ($startTime, $endTime) {
                    $q->where('start_time', '<', $endTime)
                      ->where('end_time', '>', $startTime);
                });
            })
            ->lockForUpdate()
            ->exists();
    }
}
