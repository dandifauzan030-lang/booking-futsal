<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.bookings.index') }}" class="text-gray-400 hover:text-blue-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                <h2 class="text-xl font-bold text-gray-800">Detail Booking</h2>
            </div>
            <x-badge :status="$booking->status" />
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <x-alert type="success">{{ session('success') }}</x-alert>
            @endif
            @if(session('error'))
                <x-alert type="error">{{ session('error') }}</x-alert>
            @endif
            @if($errors->any())
                <x-alert type="error">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </x-alert>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- ═══════════════════════════════════════════════ --}}
                {{-- DETAIL BOOKING                                  --}}
                {{-- ═══════════════════════════════════════════════ --}}
                <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-gray-900">Informasi Booking</h3>
                        <span class="text-sm font-medium text-gray-500">#{{ $booking->booking_code }}</span>
                    </div>
                    <div class="divide-y divide-gray-100">
                        <div class="px-6 py-3 flex justify-between">
                            <span class="text-gray-500">Pemesan</span>
                            <span class="font-medium text-gray-900">{{ $booking->user->name }}</span>
                        </div>
                        <div class="px-6 py-3 flex justify-between">
                            <span class="text-gray-500">No. WA</span>
                            <span class="font-medium text-gray-900">{{ $booking->user->phone }}</span>
                        </div>
                        <div class="px-6 py-3 flex justify-between">
                            <span class="text-gray-500">Lapangan</span>
                            <span class="font-medium text-gray-900">{{ $booking->field->name }}</span>
                        </div>
                        <div class="px-6 py-3 flex justify-between">
                            <span class="text-gray-500">Tanggal</span>
                            <span class="font-medium text-gray-900">{{ $booking->booking_date->translatedFormat('d M Y') }}</span>
                        </div>
                        <div class="px-6 py-3 flex justify-between">
                            <span class="text-gray-500">Jam</span>
                            <span class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}</span>
                        </div>
                        <div class="px-6 py-3 flex justify-between bg-gray-50">
                            <span class="font-bold text-gray-900">Total Harga</span>
                            <span class="font-bold text-blue-700">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                {{-- ═══════════════════════════════════════════════ --}}
                {{-- BUKTI PEMBAYARAN                                --}}
                {{-- ═══════════════════════════════════════════════ --}}
                <div class="bg-white rounded-lg shadow-sm overflow-hidden flex flex-col">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <h3 class="text-lg font-bold text-gray-900">Bukti Pembayaran</h3>
                    </div>

                    <div class="p-6 flex-1 flex flex-col justify-center items-center">
                        @if($booking->latestPayment)
                            {{-- Ada bukti bayar --}}
                            @if($booking->latestPayment->proof_image === 'CASH')
                                <div class="flex flex-col items-center justify-center p-6 bg-amber-50 border border-amber-200 rounded-lg text-amber-700 w-full">
                                    <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                    <span class="font-bold">Pembayaran di Tempat (Cash)</span>
                                </div>
                            @elseif(str_ends_with($booking->latestPayment->proof_image, '.pdf'))
                                <a href="{{ Storage::url($booking->latestPayment->proof_image) }}" target="_blank"
                                   class="flex flex-col items-center justify-center p-6 bg-red-50 border border-red-200 rounded-lg text-red-600 hover:bg-red-100 transition w-full">
                                    <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                    <span class="font-bold">Lihat PDF Bukti Pembayaran</span>
                                </a>
                            @else
                                <a href="{{ Storage::url($booking->latestPayment->proof_image) }}" target="_blank" class="block w-full">
                                    <img src="{{ Storage::url($booking->latestPayment->proof_image) }}" alt="Bukti Pembayaran"
                                         class="w-full h-auto max-h-64 object-contain rounded border bg-gray-50 hover:opacity-90 transition">
                                </a>
                            @endif

                            <div class="mt-4 text-center text-sm text-gray-500">
                                Diupload pada: {{ $booking->latestPayment->created_at->format('d M Y H:i') }}
                            </div>

                        @else
                            {{-- Belum ada bukti --}}
                            <div class="text-gray-400 flex flex-col items-center">
                                <svg class="w-16 h-16 mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <p>Belum ada bukti pembayaran.</p>
                            </div>
                        @endif
                    </div>
                </div>

            </div>

            {{-- ═══════════════════════════════════════════════ --}}
            {{-- ACTION PANEL: MENUNGGU PEMBAYARAN               --}}
            {{-- ═══════════════════════════════════════════════ --}}
            @if($booking->status === \App\Models\Booking::STATUS_PENDING_PAYMENT)
                <div class="bg-amber-50 border border-amber-200 rounded-lg p-6 flex flex-col sm:flex-row items-center justify-between gap-4" x-data="{ showCancelModal: false }">
                    <div>
                        <h4 class="text-lg font-bold text-amber-900">⏳ Menunggu Pembayaran</h4>
                        <p class="text-sm text-amber-700 mt-1">User belum mengupload bukti pembayaran. Anda bisa membatalkan booking ini jika diperlukan.</p>
                    </div>
                    <div class="flex gap-3 w-full sm:w-auto">
                        <button @click="showCancelModal = true" class="px-6 py-2.5 bg-white border border-red-300 text-red-600 font-bold rounded hover:bg-red-50 transition text-center">
                            Batalkan Booking
                        </button>
                    </div>

                    {{-- Modal Batalkan --}}
                    <div x-show="showCancelModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" x-transition>
                        <div class="fixed inset-0 bg-black/50" @click="showCancelModal = false"></div>
                        <div class="relative bg-white rounded-xl shadow-xl max-w-md w-full p-6 z-10">
                            <h3 class="text-lg font-bold text-gray-900 mb-2">Batalkan Booking</h3>
                            <p class="text-sm text-gray-500 mb-4">Booking akan dibatalkan secara permanen dan slot akan dibebaskan.</p>
                            <form method="POST" action="{{ route('admin.bookings.cancel', $booking) }}">
                                @csrf
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Alasan Pembatalan</label>
                                    <textarea name="cancel_reason" rows="3" required placeholder="Misal: User tidak merespons, atau permintaan user..."
                                              class="block w-full border-gray-300 focus:border-red-500 focus:ring-red-500 rounded-lg shadow-sm text-sm"></textarea>
                                </div>
                                <div class="flex gap-3">
                                    <button type="button" @click="showCancelModal = false" class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50">Batal</button>
                                    <button type="submit" class="flex-1 px-4 py-2 bg-red-600 text-white font-bold rounded-lg hover:bg-red-700">Ya, Batalkan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endif

            {{-- ═══════════════════════════════════════════════ --}}
            {{-- ACTION PANEL: MENUNGGU KONFIRMASI               --}}
            {{-- ═══════════════════════════════════════════════ --}}
            @if($booking->status === \App\Models\Booking::STATUS_PENDING_CONFIRMATION)
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div>
                        <h4 class="text-lg font-bold text-blue-900">📋 Menunggu Konfirmasi</h4>
                        <p class="text-sm text-blue-700 mt-1">User telah mengupload bukti pembayaran. Silakan cek mutasi rekening Anda.</p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto" x-data="{ showRejectModal: false }">

                        {{-- Tombol Tolak --}}
                        <button @click="showRejectModal = true" class="px-6 py-2.5 bg-white border border-red-300 text-red-600 font-bold rounded hover:bg-red-50 transition text-center">
                            Tolak Pembayaran
                        </button>

                        {{-- Form Approve --}}
                        <form action="{{ route('admin.bookings.confirm-payment', $booking) }}" method="POST" class="inline-block">
                            @csrf
                            <button type="submit" class="w-full px-6 py-2.5 bg-green-600 text-white font-bold rounded hover:bg-green-700 transition shadow-lg text-center"
                                    onclick="return confirm('Apakah Anda yakin dana sudah masuk dan ingin mengkonfirmasi booking ini?')">
                                Ya, Konfirmasi
                            </button>
                        </form>

                        {{-- Modal Tolak --}}
                        <div x-show="showRejectModal" x-cloak
                             class="fixed inset-0 z-50 flex items-center justify-center p-4" x-transition>
                            <div class="fixed inset-0 bg-black/50" @click="showRejectModal = false"></div>
                            <div class="relative bg-white rounded-xl shadow-xl max-w-md w-full p-6 z-10">
                                <h3 class="text-lg font-bold text-gray-900 mb-2">Tolak Pembayaran</h3>
                                <p class="text-sm text-gray-500 mb-4">
                                    Status booking akan dikembalikan ke "Menunggu Pembayaran". User akan diminta mengupload ulang bukti.
                                </p>

                                <form method="POST" action="{{ route('admin.bookings.reject-payment', $booking) }}">
                                    @csrf
                                    <div class="mb-4">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Alasan Penolakan</label>
                                        <textarea name="rejection_reason" rows="3" required
                                                  placeholder="Misal: Bukti transfer buram, atau nominal tidak sesuai..."
                                                  class="block w-full border-gray-300 focus:border-red-500 focus:ring-red-500 rounded-lg shadow-sm text-sm"></textarea>
                                    </div>
                                    <div class="flex gap-3">
                                        <button type="button" @click="showRejectModal = false"
                                                class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50">Batal</button>
                                        <button type="submit"
                                                class="flex-1 px-4 py-2 bg-red-600 text-white font-bold rounded-lg hover:bg-red-700">Kirim Penolakan</button>
                                    </div>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>
            @endif

            {{-- ═══════════════════════════════════════════════ --}}
            {{-- ACTION PANEL: SUDAH DIKONFIRMASI                --}}
            {{-- ═══════════════════════════════════════════════ --}}
            @if($booking->status === \App\Models\Booking::STATUS_CONFIRMED)
                <div class="bg-green-50 border border-green-200 rounded-lg p-6 flex flex-col sm:flex-row items-center justify-between gap-4" x-data="{ showCancelModal: false }">
                    <div>
                        <h4 class="text-lg font-bold text-green-900">✅ Booking Dikonfirmasi</h4>
                        <p class="text-sm text-green-700 mt-1">Pembayaran sudah diverifikasi. Jika ada masalah, Anda masih bisa membatalkan booking ini.</p>
                    </div>
                    <div class="flex gap-3 w-full sm:w-auto">
                        <button @click="showCancelModal = true" class="px-6 py-2.5 bg-white border border-red-300 text-red-600 font-bold rounded hover:bg-red-50 transition text-center">
                            Batalkan Booking
                        </button>
                    </div>

                    {{-- Modal Batalkan --}}
                    <div x-show="showCancelModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" x-transition>
                        <div class="fixed inset-0 bg-black/50" @click="showCancelModal = false"></div>
                        <div class="relative bg-white rounded-xl shadow-xl max-w-md w-full p-6 z-10">
                            <h3 class="text-lg font-bold text-gray-900 mb-2">Batalkan Booking</h3>
                            <p class="text-sm text-gray-500 mb-4">Booking akan dibatalkan. Pastikan Anda sudah berkomunikasi dengan user terkait refund.</p>
                            <form method="POST" action="{{ route('admin.bookings.cancel', $booking) }}">
                                @csrf
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Alasan Pembatalan</label>
                                    <textarea name="cancel_reason" rows="3" required placeholder="Misal: Lapangan rusak, jadwal bentrok, permintaan refund..."
                                              class="block w-full border-gray-300 focus:border-red-500 focus:ring-red-500 rounded-lg shadow-sm text-sm"></textarea>
                                </div>
                                <div class="flex gap-3">
                                    <button type="button" @click="showCancelModal = false" class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50">Batal</button>
                                    <button type="submit" class="flex-1 px-4 py-2 bg-red-600 text-white font-bold rounded-lg hover:bg-red-700">Ya, Batalkan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endif

            {{-- ═══════════════════════════════════════════════ --}}
            {{-- HISTORY LOGS (OPSIONAL)                         --}}
            {{-- ═══════════════════════════════════════════════ --}}
            @if($booking->payments->count() > 1 || $booking->payments->contains('status', 'rejected'))
                <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <h3 class="text-lg font-bold text-gray-900">Riwayat Pembayaran</h3>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @foreach($booking->payments()->latest()->get() as $payment)
                            <div class="p-6 flex flex-col sm:flex-row justify-between gap-4">
                                <div>
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="px-2 py-0.5 rounded text-xs font-semibold
                                            {{ $payment->status === 'approved' ? 'bg-green-100 text-green-800' :
                                              ($payment->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800') }}">
                                            {{ strtoupper($payment->status) }}
                                        </span>
                                        <span class="text-sm text-gray-500">{{ $payment->created_at->format('d M Y, H:i') }}</span>
                                    </div>

                                    @if($payment->status === 'rejected' && $payment->rejection_reason)
                                        <p class="text-sm text-gray-700 mt-2"><span class="font-semibold">Alasan penolakan:</span> {{ $payment->rejection_reason }}</p>
                                    @endif
                                </div>
                                <div class="shrink-0">
                                    @if($payment->proof_image === 'CASH')
                                        <span class="text-sm font-semibold text-gray-700 bg-gray-100 px-2 py-1 rounded">CASH</span>
                                    @else
                                        <a href="{{ Storage::url($payment->proof_image) }}" target="_blank" class="text-sm text-blue-600 hover:text-blue-800 hover:underline">Lihat Bukti</a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-admin-layout>
