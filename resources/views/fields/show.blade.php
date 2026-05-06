<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $field->name }} — {{ ucfirst($field->type) }} futsal field di Futsal Arena. Lihat jadwal, harga, dan pesan sekarang.">

    <title>{{ $field->name }} — {{ config('app.name', 'Futsal Arena') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-50 text-gray-800">

    {{-- NAVBAR --}}
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <a href="/" class="text-2xl font-bold text-blue-700">⚽ Windu Pratama Abadi Futsal</a>
                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-4 py-2 text-sm font-medium text-blue-700 hover:text-blue-900 transition">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-900 transition">Login</a>
                        <a href="{{ route('register') }}" class="px-4 py-2 bg-blue-700 text-white text-sm font-semibold rounded-lg hover:bg-blue-800 transition">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- Breadcrumb --}}
        <nav class="mb-6 text-sm text-gray-500">
            <a href="/" class="hover:text-blue-700 transition">Beranda</a>
            <span class="mx-2">/</span>
            <a href="/#lapangan" class="hover:text-blue-700 transition">Lapangan</a>
            <span class="mx-2">/</span>
            <span class="text-gray-900 font-medium">{{ $field->name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- ══════════════════════════════════════════════ --}}
            {{-- LEFT COLUMN: Gallery + Info                     --}}
            {{-- ══════════════════════════════════════════════ --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Photo Gallery with Alpine.js --}}
                @if($field->photos->isNotEmpty())
                    <div x-data="{ active: 0 }" class="space-y-3">
                        {{-- Main Photo --}}
                        <div class="relative rounded-lg overflow-hidden shadow-md bg-gray-100" style="height: 400px;">
                            @foreach($field->photos as $index => $photo)
                                <img x-show="active === {{ $index }}"
                                     x-transition:enter="transition ease-out duration-300"
                                     x-transition:enter-start="opacity-0"
                                     x-transition:enter-end="opacity-100"
                                     src="{{ Storage::url($photo->photo_path) }}"
                                     alt="{{ $field->name }}"
                                     class="absolute inset-0 w-full h-full object-cover"
                                     @if($index > 0) style="display:none;" @endif>
                            @endforeach
                        </div>

                        {{-- Thumbnail Strip --}}
                        @if($field->photos->count() > 1)
                            <div class="flex gap-2 overflow-x-auto pb-1">
                                @foreach($field->photos as $index => $photo)
                                    <button @click="active = {{ $index }}"
                                            :class="active === {{ $index }} ? 'ring-2 ring-blue-700 ring-offset-2' : 'opacity-60 hover:opacity-100'"
                                            class="shrink-0 w-20 h-16 rounded-lg overflow-hidden transition-all duration-200 focus:outline-none">
                                        <img src="{{ Storage::url($photo->photo_path) }}"
                                             alt="{{ $field->name }} foto {{ $index + 1 }}"
                                             class="w-full h-full object-cover">
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @else
                    <div class="rounded-lg bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center" style="height: 400px;">
                        <svg class="w-24 h-24 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                @endif

                {{-- Info Lapangan --}}
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-start justify-between">
                        <div>
                            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">{{ $field->name }}</h1>
                            <span class="inline-flex items-center mt-2 px-3 py-1 rounded-full text-xs font-semibold {{ $field->type === 'indoor' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
                                {{ ucfirst($field->type) }}
                            </span>

                            @php
                                $openHour = (int) \Carbon\Carbon::parse($field->open_time)->format('H');
                                $sessionLabel = $openHour < 12 ? 'Sesi Pagi' : ($openHour < 17 ? 'Sesi Siang' : 'Sesi Malam');
                                $sessionColor = $openHour < 12 ? 'bg-amber-100 text-amber-800' : ($openHour < 17 ? 'bg-orange-100 text-orange-800' : 'bg-indigo-100 text-indigo-800');
                            @endphp
                            <span class="inline-flex items-center mt-2 px-3 py-1 rounded-full text-xs font-semibold {{ $sessionColor }}">
                                🕐 {{ $sessionLabel }}
                            </span>
                        </div>
                    </div>

                    @if($field->description)
                        <div class="mt-5 prose prose-sm text-gray-600 max-w-none">
                            <p>{{ $field->description }}</p>
                        </div>
                    @endif

                    {{-- Jam Operasional --}}
                    <div class="mt-6 flex items-center gap-2 text-sm text-gray-600">
                        <svg class="w-5 h-5 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>
                            <strong>Jam Operasional:</strong>
                            {{ \Carbon\Carbon::parse($field->open_time)->format('H:i') }} —
                            {{ \Carbon\Carbon::parse($field->close_time)->format('H:i') }} WIB
                        </span>
                    </div>
                </div>

                {{-- Ketersediaan Jadwal --}}
                @auth
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl font-bold text-gray-900">Ketersediaan Hari Ini ({{ now()->translatedFormat('d M Y') }})</h2>
                    </div>
                    <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-2">
                        @foreach($slots as $slot)
                            <div class="px-2 py-2 rounded border text-center text-xs font-medium {{ $slot['is_booked'] ? 'bg-gray-100 text-gray-400 border-gray-200 cursor-not-allowed' : 'bg-green-50 text-green-700 border-green-200' }}">
                                <span class="block">{{ $slot['label'] }}</span>
                                <span class="block mt-0.5 text-[10px] {{ $slot['is_booked'] ? 'text-gray-400' : 'text-green-600' }}">
                                    {{ $slot['is_booked'] ? 'Terisi' : 'Kosong' }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-4 flex justify-end">
                        <a href="{{ route('booking.create', $field) }}" class="text-sm text-blue-600 font-medium hover:underline">Lihat tanggal lain & pesan &rarr;</a>
                    </div>
                </div>
                @else
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Ketersediaan Jadwal</h2>
                    <div class="border-2 border-dashed border-gray-200 rounded-lg p-10 text-center text-gray-400">
                        <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="font-medium text-gray-500">Kalender ketersediaan jadwal</p>
                        <p class="text-sm text-gray-400 mt-1">Fitur ini akan tersedia setelah login. Silakan pesan untuk melihat slot jam yang tersedia.</p>
                    </div>
                </div>
                @endauth
            </div>

            {{-- ══════════════════════════════════════════════ --}}
            {{-- RIGHT COLUMN: Pricing + CTA                    --}}
            {{-- ══════════════════════════════════════════════ --}}
            <div class="space-y-6">

                {{-- Kartu Harga --}}
                <div class="bg-white rounded-lg shadow-md p-6 sticky top-24">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Harga Sewa</h2>

                    <div class="space-y-3">
                        {{-- Weekday --}}
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Senin — Jumat</p>
                                <p class="text-xs text-gray-400">Weekday</p>
                            </div>
                            <p class="text-xl font-bold text-gray-900">
                                Rp {{ number_format($field->prices->where('day_type', 'weekday')->first()?->price_per_hour ?? 0, 0, ',', '.') }}
                                <span class="text-xs font-normal text-gray-400">/jam</span>
                            </p>
                        </div>

                        {{-- Weekend --}}
                        <div class="flex items-center justify-between p-4 bg-blue-50 rounded-lg border border-blue-100">
                            <div>
                                <p class="text-sm font-medium text-blue-700">Sabtu — Minggu</p>
                                <p class="text-xs text-blue-400">Weekend & Libur</p>
                            </div>
                            <p class="text-xl font-bold text-blue-700">
                                Rp {{ number_format($field->prices->where('day_type', 'weekend')->first()?->price_per_hour ?? 0, 0, ',', '.') }}
                                <span class="text-xs font-normal text-blue-400">/jam</span>
                            </p>
                        </div>
                    </div>

                    {{-- Tombol Pesan --}}
                    @auth
                        <a href="{{ route('booking.create', $field) }}"
                           class="mt-6 block w-full text-center px-6 py-4 bg-blue-700 text-white text-lg font-bold rounded-lg hover:bg-blue-800 transition-colors duration-200 shadow-lg hover:shadow-xl">
                            ⚽ Pesan Sekarang
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="mt-6 block w-full text-center px-6 py-4 bg-blue-700 text-white text-lg font-bold rounded-lg hover:bg-blue-800 transition-colors duration-200 shadow-lg hover:shadow-xl">
                            Login untuk Memesan
                        </a>
                        <p class="mt-2 text-center text-xs text-gray-400">
                            Belum punya akun?
                            <a href="{{ route('register') }}" class="text-blue-600 hover:underline">Daftar di sini</a>
                        </p>
                    @endauth

                    {{-- Catatan --}}
                    <div class="mt-6 p-4 bg-amber-50 border border-amber-200 rounded-lg text-sm text-amber-700">
                        <p class="font-semibold">📋 Catatan:</p>
                        <ul class="mt-1 list-disc list-inside space-y-1 text-xs">
                            <li>Durasi minimum booking: 1 jam</li>
                            <li>Durasi maksimum per transaksi: 4 jam</li>
                            <li>Batas waktu pembayaran: 10 menit setelah booking</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- FOOTER --}}
    <footer class="bg-gray-900 text-gray-400 py-8 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-sm">
            <p>&copy; {{ date('Y') }} Windu Pratama Abadi Futsal. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>
