<?php

namespace App\Http\Controllers;

use App\Models\Field;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman beranda dengan daftar lapangan aktif.
     */
    public function index(): View
    {
        $fields = Field::active()
            ->with('prices', 'photos')
            ->get();

        return view('home.index', compact('fields'));
    }
}
