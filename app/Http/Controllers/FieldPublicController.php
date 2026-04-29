<?php

namespace App\Http\Controllers;

use App\Models\Field;
use Illuminate\View\View;

class FieldPublicController extends Controller
{
    /**
     * Tampilkan detail lapangan beserta galeri foto.
     */
    public function show(Field $field): View
    {
        $field->load('prices', 'photos');

        return view('fields.show', compact('field'));
    }
}
