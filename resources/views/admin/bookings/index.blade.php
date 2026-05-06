<x-admin-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-gray-800">Manajemen Booking</h2>
    </x-slot>

    @if(session('success'))
        <x-alert type="success">{{ session('success') }}</x-alert>
    @endif
    @if(session('error'))
        <x-alert type="error">{{ session('error') }}</x-alert>
    @endif

    {{-- ═══════════════════════════════════════════════════════════ --}}
    {{-- FILTER BAR                                                 --}}
    {{-- ═══════════════════════════════════════════════════════════ --}}
    <div class="bg-white rounded-lg shadow-md p-5 mb-6">
        <form method="GET" action="{{ route('admin.bookings.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4 items-end">

            {{-- Search --}}
            <div class="lg:col-span-2">
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Cari</label>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Kode booking atau nama user..."
                       class="block w-full border-gray-300 rounded-lg shadow-sm text-sm focus:ring-blue-500 focus:border-blue-500">
            </div>

            {{-- Status --}}
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Status</label>
                <select name="status" class="block w-full border-gray-300 rounded-lg shadow-sm text-sm focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Semua Status</option>
                    @foreach(\App\Models\Booking::STATUSES as $status)
                        <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>
                            {{ match($status) {
                                'pending_payment' => 'Menunggu Pembayaran',
                                'pending_confirmation' => 'Menunggu Konfirmasi',
                                'confirmed' => 'Dikonfirmasi',
                                'completed' => 'Selesai',
                                'cancelled' => 'Dibatalkan',
                                default => $status,
                            } }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Lapangan --}}
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Lapangan</label>
                <select name="field_id" class="block w-full border-gray-300 rounded-lg shadow-sm text-sm focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Semua Lapangan</option>
                    @foreach($fields as $field)
                        <option value="{{ $field->id }}" {{ request('field_id') == $field->id ? 'selected' : '' }}>
                            {{ $field->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Date From --}}
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Dari Tanggal</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}"
                       class="block w-full border-gray-300 rounded-lg shadow-sm text-sm focus:ring-blue-500 focus:border-blue-500">
            </div>

            {{-- Date To + Buttons --}}
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Sampai Tanggal</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}"
                       class="block w-full border-gray-300 rounded-lg shadow-sm text-sm focus:ring-blue-500 focus:border-blue-500">
            </div>

            {{-- Action Buttons --}}
            <div class="lg:col-span-6 flex gap-2 pt-1">
                <button type="submit"
                        class="px-5 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 transition shadow-sm">
                    🔍 Filter
                </button>
                <a href="{{ route('admin.bookings.index') }}"
                   class="px-5 py-2 bg-gray-100 text-gray-600 text-sm font-semibold rounded-lg hover:bg-gray-200 transition">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- ═══════════════════════════════════════════════════════════ --}}
    {{-- BOOKINGS TABLE                                             --}}
    {{-- ═══════════════════════════════════════════════════════════ --}}
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kode</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">User</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Lapangan</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Jam</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Durasi</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Total</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($bookings as $booking)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="text-sm font-mono font-semibold text-gray-900">{{ $booking->booking_code }}</span>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $booking->user->name }}</div>
                                <div class="text-xs text-gray-400">{{ $booking->user->phone }}</div>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-700">{{ $booking->field->name }}</td>
                            <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-700">
                                {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-700">
                                {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-700 text-center">
                                {{ $booking->duration_hours }} jam
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-sm font-semibold text-gray-900 text-right">
                                Rp {{ number_format((float)$booking->total_price, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-center">
                                <x-badge :status="$booking->status" />
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-right">
                                <div class="flex items-center justify-end gap-2">
                                    {{-- Quick Confirm / Reject for pending_confirmation --}}
                                    @if($booking->status === \App\Models\Booking::STATUS_PENDING_CONFIRMATION)
                                        <form action="{{ route('admin.bookings.confirm-payment', $booking) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Konfirmasi pembayaran ini?')">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1 bg-green-50 text-green-700 text-xs font-bold rounded-md hover:bg-green-100 border border-green-200 transition" title="Konfirmasi">
                                                ✓
                                            </button>
                                        </form>

                                        <div x-data="{ open: false }" class="inline relative">
                                            <button @click="open = true" class="px-2.5 py-1 bg-red-50 text-red-700 text-xs font-bold rounded-md hover:bg-red-100 border border-red-200 transition" title="Tolak">
                                                ✕
                                            </button>

                                            {{-- Inline Reject Modal --}}
                                            <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" x-transition>
                                                <div class="fixed inset-0 bg-black/50" @click="open = false"></div>
                                                <div class="relative bg-white rounded-xl shadow-2xl max-w-sm w-full p-6 z-10">
                                                    <h4 class="font-bold text-gray-900 mb-3">Tolak Pembayaran</h4>
                                                    <form method="POST" action="{{ route('admin.bookings.reject-payment', $booking) }}">
                                                        @csrf
                                                        <textarea name="rejection_reason" required rows="2" placeholder="Alasan penolakan..."
                                                                  class="w-full border-gray-300 rounded-lg text-sm focus:ring-red-500 focus:border-red-500 mb-3"></textarea>
                                                        <div class="flex gap-2">
                                                            <button type="button" @click="open = false" class="flex-1 py-2 text-sm border rounded-lg hover:bg-gray-50">Batal</button>
                                                            <button type="submit" class="flex-1 py-2 text-sm bg-red-600 text-white rounded-lg hover:bg-red-700 font-bold">Tolak</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    <a href="{{ route('admin.bookings.show', $booking) }}" class="px-3 py-1 bg-blue-50 text-blue-700 text-xs font-bold rounded-md hover:bg-blue-100 border border-blue-200 transition">
                                        Lihat
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-16 text-center text-gray-400">
                                <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <p>Tidak ada booking ditemukan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($bookings->hasPages())
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>

    {{-- Summary --}}
    <p class="text-xs text-gray-400 mt-3">
        Menampilkan {{ $bookings->firstItem() ?? 0 }} - {{ $bookings->lastItem() ?? 0 }} dari {{ $bookings->total() }} booking
    </p>
</x-admin-layout>
