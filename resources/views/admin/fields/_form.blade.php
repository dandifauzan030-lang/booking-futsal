{{-- Shared form partial for create & edit field --}}
@props(['field' => null])

@php
    $weekdayPrice = old('weekday_price', $field?->prices->where('day_type', 'weekday')->first()?->price_per_hour ?? '');
    $weekendPrice = old('weekend_price', $field?->prices->where('day_type', 'weekend')->first()?->price_per_hour ?? '');
@endphp

<div class="space-y-6">
    {{-- Nama Lapangan --}}
    <div>
        <x-input-label for="name" value="Nama Lapangan" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                      :value="old('name', $field?->name)" required placeholder="Misal: Lapangan A" />
        <x-input-error class="mt-2" :messages="$errors->get('name')" />
    </div>

    {{-- Tipe Lapangan --}}
    <div>
        <x-input-label for="type" value="Tipe Lapangan" />
        <select id="type" name="type" required
                class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-lg shadow-sm">
            <option value="">-- Pilih Tipe --</option>
            <option value="indoor" @selected(old('type', $field?->type) === 'indoor')>Indoor</option>
            <option value="outdoor" @selected(old('type', $field?->type) === 'outdoor')>Outdoor</option>
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('type')" />
    </div>

    {{-- Deskripsi --}}
    <div>
        <x-input-label for="description" value="Deskripsi (opsional)" />
        <textarea id="description" name="description" rows="3"
                  class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-lg shadow-sm"
                  placeholder="Deskripsi singkat tentang lapangan...">{{ old('description', $field?->description) }}</textarea>
        <x-input-error class="mt-2" :messages="$errors->get('description')" />
    </div>

    {{-- Jam Operasional --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <x-input-label for="open_time" value="Jam Buka" />
            <x-text-input id="open_time" name="open_time" type="time" class="mt-1 block w-full"
                          :value="old('open_time', $field ? \Carbon\Carbon::parse($field->open_time)->format('H:i') : '')" required />
            <x-input-error class="mt-2" :messages="$errors->get('open_time')" />
        </div>
        <div>
            <x-input-label for="close_time" value="Jam Tutup" />
            <x-text-input id="close_time" name="close_time" type="time" class="mt-1 block w-full"
                          :value="old('close_time', $field ? \Carbon\Carbon::parse($field->close_time)->format('H:i') : '')" required />
            <x-input-error class="mt-2" :messages="$errors->get('close_time')" />
        </div>
    </div>

    {{-- Harga --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <x-input-label for="weekday_price" value="Harga Weekday (Rp/jam)" />
            <x-text-input id="weekday_price" name="weekday_price" type="number" class="mt-1 block w-full"
                          :value="$weekdayPrice" required min="0" step="1000" placeholder="80000" />
            <x-input-error class="mt-2" :messages="$errors->get('weekday_price')" />
        </div>
        <div>
            <x-input-label for="weekend_price" value="Harga Weekend (Rp/jam)" />
            <x-text-input id="weekend_price" name="weekend_price" type="number" class="mt-1 block w-full"
                          :value="$weekendPrice" required min="0" step="1000" placeholder="100000" />
            <x-input-error class="mt-2" :messages="$errors->get('weekend_price')" />
        </div>
    </div>

    {{-- Foto yang sudah ada (hanya di mode edit) --}}
    @if($field && $field->photos->isNotEmpty())
        <div>
            <x-input-label value="Foto Saat Ini" />
            <div class="mt-2 grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach($field->photos as $photo)
                    <div class="relative group">
                        <img src="{{ Storage::url($photo->photo_path) }}" alt="Foto {{ $field->name }}"
                             class="h-32 w-full object-cover rounded-lg border border-gray-200">
                        <form action="{{ route('admin.fields.delete-photo', [$field, $photo->id]) }}" method="POST"
                              class="absolute top-1 right-1"
                              onsubmit="return confirm('Hapus foto ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="bg-red-600 text-white rounded-full p-1 opacity-0 group-hover:opacity-100 transition-opacity shadow-md hover:bg-red-700">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Upload Foto Baru --}}
    <div x-data="{ previews: [] }">
        <x-input-label value="Upload Foto Lapangan (JPG/PNG, maks 2MB per file)" />
        <div class="mt-2">
            <label class="flex justify-center w-full h-32 px-4 transition bg-white border-2 border-gray-300 border-dashed rounded-lg appearance-none cursor-pointer hover:border-blue-400 focus:outline-none">
                <span class="flex items-center space-x-2">
                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                    <span class="font-medium text-gray-600">Klik untuk memilih foto atau <span class="text-blue-600 underline">browse</span></span>
                </span>
                <input type="file" name="photos[]" multiple accept="image/jpeg,image/png" class="hidden"
                       x-on:change="
                           previews = [];
                           for (const file of $event.target.files) {
                               const reader = new FileReader();
                               reader.onload = (e) => previews.push(e.target.result);
                               reader.readAsDataURL(file);
                           }
                       " />
            </label>
        </div>
        <x-input-error class="mt-2" :messages="$errors->get('photos')" />
        <x-input-error class="mt-2" :messages="$errors->get('photos.*')" />

        {{-- Preview foto baru --}}
        <div class="mt-3 grid grid-cols-2 sm:grid-cols-4 gap-4" x-show="previews.length > 0">
            <template x-for="(src, i) in previews" :key="i">
                <img :src="src" class="h-32 w-full object-cover rounded-lg border border-blue-200" />
            </template>
        </div>
    </div>
</div>
