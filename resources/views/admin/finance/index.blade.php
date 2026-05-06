<x-admin-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-gray-800">Laporan Keuangan</h2>
    </x-slot>

    {{-- ═══════════════════════════════════════════════════════════ --}}
    {{-- FILTER TABS + FORM                                         --}}
    {{-- ═══════════════════════════════════════════════════════════ --}}
    <div class="bg-white rounded-lg shadow-md p-6 mb-6" x-data="{ type: '{{ request('type', 'daily') }}' }">

        {{-- Tab Buttons --}}
        <div class="flex flex-wrap gap-2 mb-6 border-b border-gray-200 pb-4">
            <button @click="type = 'daily'" :class="type === 'daily' ? 'bg-blue-600 text-white shadow-lg' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                    class="px-5 py-2 rounded-lg text-sm font-semibold transition">
                📅 Harian
            </button>
            <button @click="type = 'monthly'" :class="type === 'monthly' ? 'bg-blue-600 text-white shadow-lg' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                    class="px-5 py-2 rounded-lg text-sm font-semibold transition">
                📊 Bulanan
            </button>
            <button @click="type = 'field'" :class="type === 'field' ? 'bg-blue-600 text-white shadow-lg' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                    class="px-5 py-2 rounded-lg text-sm font-semibold transition">
                🏟️ Per Lapangan
            </button>
        </div>

        {{-- ── Form: Harian ─────────────────────────────────── --}}
        <form x-show="type === 'daily'" method="GET" action="{{ route('admin.finance.index') }}" class="flex flex-wrap items-end gap-4">
            <input type="hidden" name="type" value="daily">
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Pilih Tanggal</label>
                <input type="date" name="date" value="{{ request('date', now()->toDateString()) }}"
                       class="border-gray-300 rounded-lg shadow-sm text-sm focus:ring-blue-500 focus:border-blue-500">
            </div>
            <button type="submit" class="px-5 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 transition shadow-sm">
                Tampilkan
            </button>
        </form>

        {{-- ── Form: Bulanan ────────────────────────────────── --}}
        <form x-show="type === 'monthly'" x-cloak method="GET" action="{{ route('admin.finance.index') }}" class="flex flex-wrap items-end gap-4">
            <input type="hidden" name="type" value="monthly">
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Bulan</label>
                <select name="month" class="border-gray-300 rounded-lg shadow-sm text-sm focus:ring-blue-500 focus:border-blue-500">
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ (int) request('month', now()->month) === $m ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create(null, $m)->translatedFormat('F') }}
                        </option>
                    @endfor
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Tahun</label>
                <select name="year" class="border-gray-300 rounded-lg shadow-sm text-sm focus:ring-blue-500 focus:border-blue-500">
                    @for($y = now()->year; $y >= now()->year - 3; $y--)
                        <option value="{{ $y }}" {{ (int) request('year', now()->year) === $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <button type="submit" class="px-5 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 transition shadow-sm">
                Tampilkan
            </button>
        </form>

        {{-- ── Form: Per Lapangan ───────────────────────────── --}}
        <form x-show="type === 'field'" x-cloak method="GET" action="{{ route('admin.finance.index') }}" class="flex flex-wrap items-end gap-4">
            <input type="hidden" name="type" value="field">
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Lapangan</label>
                <select name="field_id" required class="border-gray-300 rounded-lg shadow-sm text-sm focus:ring-blue-500 focus:border-blue-500">
                    <option value="">-- Pilih --</option>
                    @foreach($fields as $field)
                        <option value="{{ $field->id }}" {{ request('field_id') == $field->id ? 'selected' : '' }}>{{ $field->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Dari</label>
                <input type="date" name="date_from" value="{{ request('date_from', now()->startOfMonth()->toDateString()) }}"
                       class="border-gray-300 rounded-lg shadow-sm text-sm focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Sampai</label>
                <input type="date" name="date_to" value="{{ request('date_to', now()->toDateString()) }}"
                       class="border-gray-300 rounded-lg shadow-sm text-sm focus:ring-blue-500 focus:border-blue-500">
            </div>
            <button type="submit" class="px-5 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 transition shadow-sm">
                Tampilkan
            </button>
        </form>
    </div>

    {{-- ═══════════════════════════════════════════════════════════ --}}
    {{-- RESULTS                                                    --}}
    {{-- ═══════════════════════════════════════════════════════════ --}}
    @if($bookings->count() > 0 || request()->has('type'))
        <div class="bg-white rounded-lg shadow-md overflow-hidden">

            {{-- Header Bar --}}
            <div class="px-6 py-4 border-b border-gray-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Hasil Laporan</h3>
                    @if($filterLabel)
                        <p class="text-sm text-gray-500 mt-0.5">{{ $filterLabel }}</p>
                    @endif
                </div>
                <div class="flex items-center gap-4">
                    {{-- Total Revenue --}}
                    <div class="text-right">
                        <p class="text-xs text-gray-400 uppercase">Total Pemasukan</p>
                        <p class="text-xl font-bold text-green-600">Rp {{ number_format($total, 0, ',', '.') }}</p>
                    </div>
                    {{-- Export CSV --}}
                    @if($bookings->count() > 0)
                        <a href="{{ route('admin.finance.export', request()->all()) }}"
                           class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 text-white text-sm font-semibold rounded-lg hover:bg-green-700 transition shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            Export CSV
                        </a>
                    @endif
                </div>
            </div>

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">No</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kode Booking</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">User</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Lapangan</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Jam</th>
                            <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Durasi</th>
                            <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Total</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($bookings as $i => $booking)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-5 py-3 text-sm text-gray-500">{{ $i + 1 }}</td>
                                <td class="px-5 py-3 whitespace-nowrap">
                                    <a href="{{ route('admin.bookings.show', $booking) }}" class="text-sm font-mono font-semibold text-blue-600 hover:text-blue-800">
                                        {{ $booking->booking_code }}
                                    </a>
                                </td>
                                <td class="px-5 py-3 whitespace-nowrap text-sm text-gray-700">
                                    {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}
                                </td>
                                <td class="px-5 py-3 whitespace-nowrap text-sm text-gray-700">{{ $booking->user->name }}</td>
                                <td class="px-5 py-3 whitespace-nowrap text-sm text-gray-700">{{ $booking->field->name }}</td>
                                <td class="px-5 py-3 whitespace-nowrap text-sm text-gray-700">
                                    {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}
                                </td>
                                <td class="px-5 py-3 whitespace-nowrap text-sm text-gray-700 text-center">{{ $booking->duration_hours }} jam</td>
                                <td class="px-5 py-3 whitespace-nowrap text-sm font-semibold text-gray-900 text-right">
                                    Rp {{ number_format((float) $booking->total_price, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-16 text-center text-gray-400">
                                    <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <p>Tidak ada data pemasukan untuk filter yang dipilih.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                    {{-- Total Footer --}}
                    @if($bookings->count() > 0)
                        <tfoot class="bg-gray-50">
                            <tr>
                                <td colspan="6" class="px-5 py-4 text-right text-sm font-bold text-gray-700 uppercase">Total Pemasukan</td>
                                <td class="px-5 py-4 text-center text-sm font-bold text-gray-700">{{ $bookings->sum('duration_hours') }} jam</td>
                                <td class="px-5 py-4 text-right text-lg font-bold text-green-600">Rp {{ number_format($total, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>

        <p class="text-xs text-gray-400 mt-3">
            Total {{ $bookings->count() }} transaksi ditemukan.
        </p>
    @endif
</x-admin-layout>
