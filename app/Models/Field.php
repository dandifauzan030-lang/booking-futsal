<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Field extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'description',
        'open_time',
        'close_time',
        'status',
    ];

    /**
     * Scope: hanya lapangan yang aktif.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Relasi: harga-harga lapangan.
     */
    public function prices(): HasMany
    {
        return $this->hasMany(FieldPrice::class);
    }

    /**
     * Relasi: foto-foto lapangan (diurutkan).
     */
    public function photos(): HasMany
    {
        return $this->hasMany(FieldPhoto::class)->orderBy('order');
    }

    /**
     * Ambil harga per jam berdasarkan tanggal.
     * Weekend = Sabtu & Minggu, sisanya Weekday.
     */
    public function getPriceForDate(string $date): ?float
    {
        $carbon = Carbon::parse($date);
        $dayType = $carbon->isWeekend() ? 'weekend' : 'weekday';

        $price = $this->prices()->where('day_type', $dayType)->first();

        return $price?->price_per_hour;
    }

    /**
     * Relasi: booking-booking untuk lapangan ini.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
