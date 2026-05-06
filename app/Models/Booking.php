<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    use HasFactory;

    // ── Status Constants ──────────────────────────────────────
    const STATUS_PENDING_PAYMENT      = 'pending_payment';
    const STATUS_PENDING_CONFIRMATION = 'pending_confirmation';
    const STATUS_CONFIRMED            = 'confirmed';
    const STATUS_COMPLETED            = 'completed';
    const STATUS_CANCELLED            = 'cancelled';

    /**
     * Daftar semua status yang tersedia.
     */
    const STATUSES = [
        self::STATUS_PENDING_PAYMENT,
        self::STATUS_PENDING_CONFIRMATION,
        self::STATUS_CONFIRMED,
        self::STATUS_COMPLETED,
        self::STATUS_CANCELLED,
    ];

    // ── Mass Assignment ───────────────────────────────────────
    protected $fillable = [
        'booking_code',
        'user_id',
        'field_id',
        'booking_date',
        'start_time',
        'end_time',
        'duration_hours',
        'price_per_hour',
        'total_price',
        'status',
        'payment_deadline',
        'notes',
        'cancelled_at',
        'cancel_reason',
    ];

    // ── Casting ───────────────────────────────────────────────
    protected function casts(): array
    {
        return [
            'booking_date'     => 'date',
            'payment_deadline' => 'datetime',
            'cancelled_at'     => 'datetime',
            'price_per_hour'   => 'decimal:2',
            'total_price'      => 'decimal:2',
        ];
    }

    // ── Boot: auto-generate booking_code ──────────────────────
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Booking $booking) {
            if (empty($booking->booking_code)) {
                $booking->booking_code = static::generateBookingCode();
            }
            if (empty($booking->payment_deadline)) {
                $booking->payment_deadline = Carbon::now()->addMinutes(10);
            }
        });
    }

    // ══════════════════════════════════════════════════════════
    //  RELATIONSHIPS
    // ══════════════════════════════════════════════════════════

    /**
     * User yang melakukan booking.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Lapangan yang dipesan.
     */
    public function field(): BelongsTo
    {
        return $this->belongsTo(Field::class);
    }

    /**
     * Semua pembayaran terkait booking ini.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Pembayaran terakhir (terbaru).
     */
    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    // ══════════════════════════════════════════════════════════
    //  STATIC HELPERS
    // ══════════════════════════════════════════════════════════

    /**
     * Generate kode booking unik: BK-YYYYMMDD-XXXX
     */
    public static function generateBookingCode(): string
    {
        do {
            $code = 'BK-' . date('Ymd') . '-' . str_pad(random_int(0, 9999), 4, '0', STR_PAD_LEFT);
        } while (static::where('booking_code', $code)->exists());

        return $code;
    }

    // ══════════════════════════════════════════════════════════
    //  STATUS HELPERS
    // ══════════════════════════════════════════════════════════

    public function isPending(): bool
    {
        return in_array($this->status, [
            self::STATUS_PENDING_PAYMENT,
            self::STATUS_PENDING_CONFIRMATION,
        ]);
    }

    public function isConfirmed(): bool
    {
        return $this->status === self::STATUS_CONFIRMED;
    }

    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    public function isCancelled(): bool
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    /**
     * Apakah batas waktu pembayaran sudah lewat?
     */
    public function isPaymentExpired(): bool
    {
        if (! $this->payment_deadline) {
            return false;
        }

        return now()->greaterThan($this->payment_deadline);
    }

    /**
     * Kembalikan class warna Tailwind CSS sesuai status booking.
     */
    public function getStatusColorClass(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING_PAYMENT      => 'bg-amber-100 text-amber-800',
            self::STATUS_PENDING_CONFIRMATION => 'bg-blue-100 text-blue-800',
            self::STATUS_CONFIRMED            => 'bg-green-100 text-green-800',
            self::STATUS_COMPLETED            => 'bg-gray-100 text-gray-800',
            self::STATUS_CANCELLED            => 'bg-red-100 text-red-800',
            default                           => 'bg-gray-100 text-gray-600',
        };
    }

    /**
     * Label status yang readable dalam Bahasa Indonesia.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING_PAYMENT      => 'Menunggu Pembayaran',
            self::STATUS_PENDING_CONFIRMATION => 'Menunggu Konfirmasi',
            self::STATUS_CONFIRMED            => 'Dikonfirmasi',
            self::STATUS_COMPLETED            => 'Selesai',
            self::STATUS_CANCELLED            => 'Dibatalkan',
            default                           => $this->status,
        };
    }
}
