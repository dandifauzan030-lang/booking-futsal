<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Field;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    protected $model = Booking::class;

    public function definition(): array
    {
        $bookingDate = fake()->dateTimeBetween('now', '+14 days');
        $startHour   = fake()->numberBetween(8, 22);
        $duration    = fake()->numberBetween(1, 3);
        $endHour     = min($startHour + $duration, 24);
        $pricePerHour = fake()->randomElement([80000, 100000, 120000]);

        return [
            'user_id'          => User::factory(),
            'field_id'         => Field::factory(),
            'booking_date'     => $bookingDate,
            'start_time'       => sprintf('%02d:00', $startHour),
            'end_time'         => sprintf('%02d:00', $endHour),
            'duration_hours'   => $endHour - $startHour,
            'price_per_hour'   => $pricePerHour,
            'total_price'      => $pricePerHour * ($endHour - $startHour),
            'status'           => Booking::STATUS_PENDING_PAYMENT,
            'payment_deadline' => Carbon::now()->addMinutes(10),
            'notes'            => fake()->optional(0.3)->sentence(),
        ];
    }

    // ── State Modifiers ──────────────────────────────────────

    /**
     * Booking sudah menunggu konfirmasi admin.
     */
    public function pendingConfirmation(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Booking::STATUS_PENDING_CONFIRMATION,
        ]);
    }

    /**
     * Booking sudah dikonfirmasi.
     */
    public function confirmed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Booking::STATUS_CONFIRMED,
        ]);
    }

    /**
     * Booking sudah selesai.
     */
    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Booking::STATUS_COMPLETED,
        ]);
    }

    /**
     * Booking dibatalkan.
     */
    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status'        => Booking::STATUS_CANCELLED,
            'cancelled_at'  => now(),
            'cancel_reason' => fake()->sentence(),
        ]);
    }

    /**
     * Booking dengan payment deadline yang sudah lewat.
     */
    public function expired(): static
    {
        return $this->state(fn (array $attributes) => [
            'status'           => Booking::STATUS_PENDING_PAYMENT,
            'payment_deadline' => Carbon::now()->subHour(),
        ]);
    }
}
