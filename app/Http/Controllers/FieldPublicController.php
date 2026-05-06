<?php

namespace App\Http\Controllers;

use App\Models\Field;
use Illuminate\View\View;

class FieldPublicController extends Controller
{
    /**
     * Tampilkan detail lapangan beserta galeri foto.
     */
    public function show(Field $field, \App\Services\BookingService $bookingService): View
    {
        $field->load('prices', 'photos');

        $slots = [];
        if (auth()->check()) {
            $slots = $bookingService->getAvailableSlots($field, now()->toDateString())['all'];
        }

        return view('fields.show', compact('field', 'slots'));
    }
}
