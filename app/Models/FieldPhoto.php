<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FieldPhoto extends Model
{
    use HasFactory;

    protected $fillable = [
        'field_id',
        'photo_path',
        'order',
    ];

    /**
     * Relasi: lapangan pemilik foto ini.
     */
    public function field(): BelongsTo
    {
        return $this->belongsTo(Field::class);
    }
}
