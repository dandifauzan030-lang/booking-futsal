<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Futsal Arena — Booking lapangan futsal online. Lihat jadwal, pilih lapangan, dan pesan langsung dari HP.">

    <title>{{ config('app.name', 'Futsal Arena') }} — Booking Lapangan Futsal Online</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-50 text-gray-800">

    {{-- ═══════════════════════════════════════════════════════════ --}}
    {{-- NAVBAR                                                      --}}
    {{-- ═══════════════════════════════════════════════════════════ --}}
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <a href="/" class="text-2xl font-bold text-blue-700">⚽ Windu Pratama Abadi Futsal</a>
                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ url('/dashboard') }}"
                           class="px-4 py-2 text-sm font-medium text-blue-700 hover:text-blue-900 transition">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}"
                           class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-900 transition">Login</a>
                        <a href="{{ route('register') }}"
                           class="px-4 py-2 bg-blue-700 text-white text-sm font-semibold rounded-lg hover:bg-blue-800 transition">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- ═══════════════════════════════════════════════════════════ --}}
    {{-- HERO SECTION                                                --}}
    {{-- ═══════════════════════════════════════════════════════════ --}}
    <section class="relative text-white overflow-hidden min-h-[480px] sm:min-h-[540px] lg:min-h-[600px]">
        {{-- Background Image --}}
        <div class="absolute inset-0">
            <img src="{{ asset('IMAGES/HERO SECTION.jpeg') }}" alt="Windu Pratama Abadi Futsal" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/50 to-black/70"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-6 sm:px-8 lg:px-10 py-28 sm:py-36 lg:py-44">
            <div class="text-center max-w-3xl mx-auto">
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight drop-shadow-lg">
                    Booking Lapangan Futsal
                    <span class="block mt-2 text-blue-300">Online &amp; Mudah</span>
                </h1>
                <p class="mt-8 text-lg sm:text-xl text-gray-200 max-w-2xl mx-auto drop-shadow leading-relaxed">
                    Pilih lapangan, pilih jadwal, bayar — semuanya dari HP. Tidak perlu telepon, tidak perlu antri.
                </p>
                <div class="mt-12 flex flex-col sm:flex-row items-center justify-center gap-5">
                    <a href="#lapangan"
                       class="w-full sm:w-auto px-10 py-4 bg-white text-blue-700 font-bold rounded-xl text-lg shadow-lg hover:bg-blue-50 transition-all duration-200 hover:shadow-xl">
                        Lihat Lapangan
                    </a>
                    <a href="#cara-pesan"
                       class="w-full sm:w-auto px-10 py-4 border-2 border-white/30 text-white font-semibold rounded-xl text-lg hover:bg-white/10 transition-all duration-200">
                        Cara Pesan
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════ --}}
    {{-- DAFTAR LAPANGAN                                             --}}
    {{-- ═══════════════════════════════════════════════════════════ --}}
    <section id="lapangan" class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-10 py-20 sm:py-28">
        <div class="text-center mb-14">
            <h2 class="text-3xl sm:text-4xl font-bold text-gray-900">JADWAL LAPANGAN</h2>
            <p class="mt-4 text-lg text-gray-500">Pilih jadwal yang sesuai untuk permainan terbaikmu.</p>
        </div>

        @if($fields->isEmpty())
            <div class="text-center py-16 text-gray-400">
                <p class="text-lg">Belum ada lapangan tersedia saat ini.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                @foreach($fields as $field)
                    <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300 group">
                        {{-- Thumbnail --}}
                        <div class="relative h-56 overflow-hidden">
                            @if($field->photos->isNotEmpty())
                                <img src="{{ Storage::url($field->photos->first()->photo_path) }}"
                                     alt="{{ $field->name }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center">
                                    <svg class="w-16 h-16 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                </div>
                            @endif
                            {{-- Badge tipe --}}
                            <span class="absolute top-3 left-3 inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $field->type === 'indoor' ? 'bg-blue-600 text-white' : 'bg-green-600 text-white' }}">
                                {{ ucfirst($field->type) }}
                            </span>
                            {{-- Badge sesi --}}
                            @php
                                $openH = (int) \Carbon\Carbon::parse($field->open_time)->format('H');
                                $sesiBadge = $openH < 12 ? ['Pagi', 'bg-amber-500'] : ($openH < 17 ? ['Siang', 'bg-orange-500'] : ['Malam', 'bg-indigo-600']);
                            @endphp
                            <span class="absolute top-3 right-3 inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $sesiBadge[1] }} text-white">
                                🕐 {{ $sesiBadge[0] }}
                            </span>
                        </div>

                        {{-- Info --}}
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-900">{{ $field->name }}</h3>

                            {{-- Session Time Label --}}
                            <div class="mt-1.5 flex items-center gap-2 text-sm text-gray-500">
                                <svg class="w-4 h-4 text-blue-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ \Carbon\Carbon::parse($field->open_time)->format('H:i') }} — {{ \Carbon\Carbon::parse($field->close_time)->format('H:i') }} WIB
                            </div>

                            <p class="mt-2 text-sm text-gray-500 line-clamp-2">{{ $field->description ?? 'Lapangan futsal berkualitas untuk permainan terbaikmu.' }}</p>

                            {{-- Harga --}}
                            <div class="mt-4 flex items-center justify-between">
                                <div>
                                    <span class="text-xs text-gray-400 uppercase tracking-wider">Weekday</span>
                                    <p class="text-lg font-bold text-gray-900">
                                        Rp {{ number_format($field->prices->where('day_type', 'weekday')->first()?->price_per_hour ?? 0, 0, ',', '.') }}
                                        <span class="text-xs font-normal text-gray-400">/jam</span>
                                    </p>
                                </div>
                                <div class="text-right">
                                    <span class="text-xs text-gray-400 uppercase tracking-wider">Weekend</span>
                                    <p class="text-lg font-bold text-blue-700">
                                        Rp {{ number_format($field->prices->where('day_type', 'weekend')->first()?->price_per_hour ?? 0, 0, ',', '.') }}
                                        <span class="text-xs font-normal text-gray-400">/jam</span>
                                    </p>
                                </div>
                            </div>

                            {{-- Tombol --}}
                            <a href="{{ route('fields.show', $field) }}"
                               class="mt-6 block w-full text-center px-4 py-3.5 bg-blue-700 text-white font-semibold rounded-xl hover:bg-blue-800 transition-colors duration-200">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- ═══════════════════════════════════════════════════════════ --}}
    {{-- CARA PESAN — 3 LANGKAH                                      --}}
    {{-- ═══════════════════════════════════════════════════════════ --}}
    <section id="cara-pesan" class="bg-white py-20 sm:py-28">
        <div class="max-w-5xl mx-auto px-6 sm:px-8 lg:px-10">
            <div class="text-center mb-16">
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900">Cara Pesan</h2>
                <p class="mt-4 text-lg text-gray-500">3 langkah mudah untuk booking lapangan favoritmu.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-12">
                {{-- Step 1 --}}
                <div class="text-center group">
                    <div class="w-20 h-20 mx-auto rounded-full bg-blue-100 text-blue-700 flex items-center justify-center text-3xl font-bold group-hover:bg-blue-700 group-hover:text-white transition-colors duration-300 shadow-sm">
                        1
                    </div>
                    <h3 class="mt-6 text-lg font-bold text-gray-900">Pilih Jadwal</h3>
                    <p class="mt-3 text-sm text-gray-500 leading-relaxed">Pilih lapangan, tanggal, dan slot jam yang tersedia.</p>
                </div>

                {{-- Step 2 --}}
                <div class="text-center group">
                    <div class="w-20 h-20 mx-auto rounded-full bg-blue-100 text-blue-700 flex items-center justify-center text-3xl font-bold group-hover:bg-blue-700 group-hover:text-white transition-colors duration-300 shadow-sm">
                        2
                    </div>
                    <h3 class="mt-6 text-lg font-bold text-gray-900">Konfirmasi</h3>
                    <p class="mt-3 text-sm text-gray-500 leading-relaxed">Review ringkasan pesananmu lalu klik "Pesan Sekarang" untuk konfirmasi.</p>
                </div>

                {{-- Step 3 --}}
                <div class="text-center group">
                    <div class="w-20 h-20 mx-auto rounded-full bg-blue-100 text-blue-700 flex items-center justify-center text-3xl font-bold group-hover:bg-blue-700 group-hover:text-white transition-colors duration-300 shadow-sm">
                        3
                    </div>
                    <h3 class="mt-6 text-lg font-bold text-gray-900">Bayar</h3>
                    <p class="mt-3 text-sm text-gray-500 leading-relaxed">Transfer ke rekening kami lalu upload bukti bayar. Selesai!</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════ --}}
    {{-- FOOTER                                                      --}}
    {{-- ═══════════════════════════════════════════════════════════ --}}
    <footer class="bg-gray-900 text-gray-400 py-16">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-10">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div>
                    <h3 class="text-lg font-bold text-white mb-4">⚽ Windu Pratama Abadi Futsal</h3>
                    <p class="text-sm leading-relaxed">Sistem booking lapangan futsal online yang mudah dan cepat. Tidak perlu telepon, tidak perlu antri.</p>
                </div>
                <div>
                    <h4 class="text-sm font-semibold text-white uppercase tracking-wider mb-3">Kontak</h4>
                    <ul class="space-y-2 text-sm">
                        <li>📍 Blok 01 Sumur Buah, Desa. Sedong Kidul, Kec. Sedong. Kab, Cirebon.</li>
                        <li>📞 085860798633</li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-sm font-semibold text-white uppercase tracking-wider mb-3">Jam Operasional</h4>
                    <ul class="space-y-2 text-sm">
                        <li>Senin – Jumat: 08.00 – 24.00</li>
                        <li>Sabtu – Minggu: 08.00 – 24.00</li>
                    </ul>
                </div>
            </div>
            <div class="mt-12 pt-10 border-t border-gray-800 text-center text-sm">
                <p>&copy; {{ date('Y') }} Windu Pratama Abadi Futsal. All rights reserved.</p>
            </div>
        </div>
    </footer>

</body>
</html>
