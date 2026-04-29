<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreFieldRequest;
use App\Http\Requests\Admin\UpdateFieldRequest;
use App\Models\Field;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class FieldController extends Controller
{
    /**
     * Daftar semua lapangan.
     */
    public function index(): View
    {
        $fields = Field::with('prices', 'photos')->latest()->get();

        return view('admin.fields.index', compact('fields'));
    }

    /**
     * Form tambah lapangan baru.
     */
    public function create(): View
    {
        return view('admin.fields.create');
    }

    /**
     * Simpan lapangan baru ke database.
     */
    public function store(StoreFieldRequest $request): RedirectResponse
    {
        $field = Field::create($request->only([
            'name', 'type', 'description', 'open_time', 'close_time',
        ]));

        // Simpan harga weekday & weekend
        $field->prices()->createMany([
            ['day_type' => 'weekday', 'price_per_hour' => $request->weekday_price],
            ['day_type' => 'weekend', 'price_per_hour' => $request->weekend_price],
        ]);

        // Upload foto-foto
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $index => $photo) {
                $path = $photo->store("fields/{$field->id}", 'public');
                $field->photos()->create([
                    'photo_path' => $path,
                    'order'      => $index,
                ]);
            }
        }

        return redirect()
            ->route('admin.fields.index')
            ->with('success', 'Lapangan berhasil ditambahkan!');
    }

    /**
     * Form edit lapangan.
     */
    public function edit(Field $field): View
    {
        $field->load('prices', 'photos');

        return view('admin.fields.edit', compact('field'));
    }

    /**
     * Update data lapangan.
     */
    public function update(UpdateFieldRequest $request, Field $field): RedirectResponse
    {
        $field->update($request->only([
            'name', 'type', 'description', 'open_time', 'close_time',
        ]));

        // Update harga
        $field->prices()->where('day_type', 'weekday')->update([
            'price_per_hour' => $request->weekday_price,
        ]);
        $field->prices()->where('day_type', 'weekend')->update([
            'price_per_hour' => $request->weekend_price,
        ]);

        // Upload foto baru (jika ada)
        if ($request->hasFile('photos')) {
            $lastOrder = $field->photos()->max('order') ?? -1;
            foreach ($request->file('photos') as $index => $photo) {
                $path = $photo->store("fields/{$field->id}", 'public');
                $field->photos()->create([
                    'photo_path' => $path,
                    'order'      => $lastOrder + $index + 1,
                ]);
            }
        }

        return redirect()
            ->route('admin.fields.index')
            ->with('success', 'Lapangan berhasil diperbarui!');
    }

    /**
     * Hapus (nonaktifkan) lapangan.
     */
    public function destroy(Field $field): RedirectResponse
    {
        $field->update(['status' => 'inactive']);

        return redirect()
            ->route('admin.fields.index')
            ->with('success', 'Lapangan berhasil dinonaktifkan.');
    }

    /**
     * Toggle status aktif/nonaktif.
     */
    public function toggleStatus(Field $field): RedirectResponse
    {
        $field->update([
            'status' => $field->status === 'active' ? 'inactive' : 'active',
        ]);

        $label = $field->status === 'active' ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->route('admin.fields.index')
            ->with('success', "Lapangan berhasil {$label}.");
    }

    /**
     * Hapus satu foto lapangan.
     */
    public function deletePhoto(Field $field, int $photoId): RedirectResponse
    {
        $photo = $field->photos()->findOrFail($photoId);
        Storage::disk('public')->delete($photo->photo_path);
        $photo->delete();

        return redirect()
            ->route('admin.fields.edit', $field)
            ->with('success', 'Foto berhasil dihapus.');
    }
}
