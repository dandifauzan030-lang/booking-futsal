<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <a href="{{ route('dashboard') }}" class="text-blue-700 hover:text-blue-900 me-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Detail Booking
                </h2>
            </div>
            <x-badge :status="$booking->status" />
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Flash Messages --}}
            @if(session('success'))
                <x-alert type="success">{{ session('success') }}</x-alert>
            @endif
            @if(session('error'))
                <x-alert type="error">{{ session('error') }}</x-alert>
            @endif

            {{-- ═══════════════════════════════════════════════ --}}
            {{-- BOOKING CODE + COUNTDOWN                        --}}
            {{-- ═══════════════════════════════════════════════ --}}
            <div class="bg-white rounded-lg shadow-sm p-6 text-center">
                <p class="text-sm text-gray-500 uppercase tracking-wider">Kode Booking</p>
                <p class="text-3xl font-bold text-blue-700 mt-1 tracking-wider">{{ $booking->booking_code }}</p>

                @if($booking->status === \App\Models\Booking::STATUS_PENDING_PAYMENT)
                    @if($booking->isPaymentExpired())
                        {{-- Kadaluarsa --}}
                        <div class="mt-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                            <div class="flex items-center justify-center gap-2 text-red-700">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                                <span class="font-bold">Batas Pembayaran Telah Lewat</span>
                            </div>
                            <p class="text-sm text-red-600 mt-1">Booking ini akan otomatis dibatalkan oleh sistem.</p>
                        </div>
                    @else
                        {{-- Countdown Timer --}}
                        <div class="mt-4 p-4 bg-amber-50 border border-amber-200 rounded-lg"
                             x-data="countdown('{{ $booking->payment_deadline->toIso8601String() }}')"
                             x-init="startTimer()">
                            <p class="text-sm text-amber-700 font-semibold mb-2">⏰ Batas Waktu Pembayaran</p>
                            <div class="flex items-center justify-center gap-3">
                                <div class="text-center">
                                    <span x-text="hours" class="text-2xl font-bold text-amber-800">00</span>
                                    <p class="text-xs text-amber-600">Jam</p>
                                </div>
                                <span class="text-2xl font-bold text-amber-400">:</span>
                                <div class="text-center">
                                    <span x-text="minutes" class="text-2xl font-bold text-amber-800">00</span>
                                    <p class="text-xs text-amber-600">Menit</p>
                                </div>
                                <span class="text-2xl font-bold text-amber-400">:</span>
                                <div class="text-center">
                                    <span x-text="seconds" class="text-2xl font-bold text-amber-800">00</span>
                                    <p class="text-xs text-amber-600">Detik</p>
                                </div>
                            </div>
                            <p class="text-xs text-amber-600 mt-2">
                                Sebelum <strong>{{ $booking->payment_deadline->format('d M Y, H:i') }} WIB</strong>
                            </p>

                            {{-- Expired message (shown when countdown hits 0) --}}
                            <div x-show="expired" x-cloak class="mt-2 text-red-600 text-sm font-semibold">
                                Waktu habis! Halaman akan dimuat ulang...
                            </div>
                        </div>
                    @endif
                @endif
            </div>

            {{-- ═══════════════════════════════════════════════ --}}
            {{-- DETAIL INFO                                     --}}
            {{-- ═══════════════════════════════════════════════ --}}
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900">Informasi Booking</h3>
                </div>
                <div class="divide-y divide-gray-100">
                    <div class="px-6 py-4 flex justify-between">
                        <span class="text-gray-500">Status</span>
                        <x-badge :status="$booking->status" />
                    </div>
                    <div class="px-6 py-4 flex justify-between">
                        <span class="text-gray-500">Lapangan</span>
                        <span class="font-medium text-gray-900">{{ $booking->field->name }} ({{ ucfirst($booking->field->type) }})</span>
                    </div>
                    <div class="px-6 py-4 flex justify-between">
                        <span class="text-gray-500">Tanggal</span>
                        <span class="font-medium text-gray-900">{{ $booking->booking_date->translatedFormat('l, d F Y') }}</span>
                    </div>
                    <div class="px-6 py-4 flex justify-between">
                        <span class="text-gray-500">Jam</span>
                        <span class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }} — {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }} WIB</span>
                    </div>
                    <div class="px-6 py-4 flex justify-between">
                        <span class="text-gray-500">Durasi</span>
                        <span class="font-medium text-gray-900">{{ $booking->duration_hours }} jam</span>
                    </div>
                    <div class="px-6 py-4 flex justify-between">
                        <span class="text-gray-500">Harga / jam</span>
                        <span class="font-medium text-gray-900">Rp {{ number_format($booking->price_per_hour, 0, ',', '.') }}</span>
                    </div>
                    <div class="px-6 py-4 flex justify-between text-lg">
                        <span class="font-bold text-gray-900">Total</span>
                        <span class="font-bold text-blue-700">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                    </div>

                    @if($booking->notes)
                        <div class="px-6 py-4">
                            <span class="text-gray-500 text-sm">Catatan:</span>
                            <p class="mt-1 text-gray-700">{{ $booking->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- ═══════════════════════════════════════════════ --}}
            {{-- ACTION BUTTONS                                  --}}
            {{-- ═══════════════════════════════════════════════ --}}
            @if($booking->status === \App\Models\Booking::STATUS_PENDING_PAYMENT && ! $booking->isPaymentExpired())
                <div class="bg-white rounded-lg shadow-sm p-6 space-y-3">
                    {{-- Upload Bukti Bayar --}}
                    <a href="{{ route('payment.show', $booking) }}"
                       class="block w-full text-center px-6 py-4 bg-blue-700 text-white text-lg font-bold rounded-lg hover:bg-blue-800 transition shadow-lg hover:shadow-xl">
                        💳 Upload Bukti Pembayaran
                    </a>
                    <p class="text-center text-xs text-gray-400">
                        Halaman pembayaran akan tersedia di Sprint berikutnya.
                    </p>

                    {{-- Batalkan Booking --}}
                    <div x-data="{ showCancelModal: false }">
                        <button @click="showCancelModal = true"
                                class="block w-full text-center px-6 py-3 border-2 border-red-200 text-red-600 font-semibold rounded-lg hover:bg-red-50 transition">
                            Batalkan Booking
                        </button>

                        {{-- Cancel Confirmation Modal --}}
                        <div x-show="showCancelModal" x-cloak
                             class="fixed inset-0 z-50 flex items-center justify-center p-4"
                             x-transition>
                            <div class="fixed inset-0 bg-black/50" @click="showCancelModal = false"></div>
                            <div class="relative bg-white rounded-xl shadow-2xl max-w-md w-full p-6 z-10">
                                <h3 class="text-lg font-bold text-gray-900 mb-2">Batalkan Booking?</h3>
                                <p class="text-sm text-gray-500 mb-4">
                                    Booking <strong>{{ $booking->booking_code }}</strong> akan dibatalkan secara permanen. Tindakan ini tidak dapat dikembalikan.
                                </p>

                                <form method="POST" action="{{ route('booking.cancel', $booking) }}">
                                    @csrf
                                    @method('DELETE')

                                    <div class="mb-4">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Alasan pembatalan (opsional)</label>
                                        <textarea name="cancel_reason" rows="2" placeholder="Misal: Jadwal berubah..."
                                                  class="block w-full border-gray-300 focus:border-red-500 focus:ring-red-500 rounded-lg shadow-sm text-sm"></textarea>
                                    </div>

                                    <div class="flex gap-3">
                                        <button type="button" @click="showCancelModal = false"
                                                class="flex-1 px-4 py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition">
                                            Kembali
                                        </button>
                                        <button type="submit"
                                                class="flex-1 px-4 py-2.5 bg-red-600 text-white font-bold rounded-lg hover:bg-red-700 transition">
                                            Ya, Batalkan
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Admin: bisa batalkan booking status apapun (kecuali cancelled/completed) --}}
            @if(auth()->user()->isAdmin() && ! in_array($booking->status, [\App\Models\Booking::STATUS_CANCELLED, \App\Models\Booking::STATUS_COMPLETED, \App\Models\Booking::STATUS_PENDING_PAYMENT]))
                <div class="bg-white rounded-lg shadow-sm p-6" x-data="{ showAdminCancel: false }">
                    <button @click="showAdminCancel = true"
                            class="block w-full text-center px-6 py-3 border-2 border-red-200 text-red-600 font-semibold rounded-lg hover:bg-red-50 transition">
                        🔒 Batalkan Booking (Admin)
                    </button>

                    <div x-show="showAdminCancel" x-cloak
                         class="fixed inset-0 z-50 flex items-center justify-center p-4" x-transition>
                        <div class="fixed inset-0 bg-black/50" @click="showAdminCancel = false"></div>
                        <div class="relative bg-white rounded-xl shadow-2xl max-w-md w-full p-6 z-10">
                            <h3 class="text-lg font-bold text-gray-900 mb-2">Batalkan Booking (Admin)?</h3>
                            <form method="POST" action="{{ route('booking.cancel', $booking) }}">
                                @csrf
                                @method('DELETE')
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Alasan pembatalan</label>
                                    <textarea name="cancel_reason" rows="2" required placeholder="Alasan pembatalan oleh admin..."
                                              class="block w-full border-gray-300 focus:border-red-500 focus:ring-red-500 rounded-lg shadow-sm text-sm"></textarea>
                                </div>
                                <div class="flex gap-3">
                                    <button type="button" @click="showAdminCancel = false"
                                            class="flex-1 px-4 py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition">Kembali</button>
                                    <button type="submit"
                                            class="flex-1 px-4 py-2.5 bg-red-600 text-white font-bold rounded-lg hover:bg-red-700 transition">Ya, Batalkan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endif

            {{-- ═══════════════════════════════════════════════ --}}
            {{-- CANCELLATION INFO                               --}}
            {{-- ═══════════════════════════════════════════════ --}}
            @if($booking->isCancelled())
                <div class="bg-red-50 border border-red-200 rounded-lg p-5">
                    <div class="flex items-center gap-2 text-red-700 mb-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                        <span class="font-bold text-sm">Booking Dibatalkan</span>
                    </div>
                    @if($booking->cancel_reason)
                        <p class="text-sm text-red-600">{{ $booking->cancel_reason }}</p>
                    @endif
                    @if($booking->cancelled_at)
                        <p class="text-xs text-red-400 mt-2">Dibatalkan pada: {{ $booking->cancelled_at->format('d M Y, H:i') }} WIB</p>
                    @endif
                </div>
            @endif

            {{-- Meta --}}
            <div class="text-center text-xs text-gray-400">
                Dibuat: {{ $booking->created_at->format('d M Y, H:i') }} WIB
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    function countdown(deadline) {
        return {
            hours: '00',
            minutes: '00',
            seconds: '00',
            expired: false,
            interval: null,

            startTimer() {
                this.tick();
                this.interval = setInterval(() => this.tick(), 1000);
            },

            tick() {
                const now = new Date().getTime();
                const end = new Date(deadline).getTime();
                const diff = end - now;

                if (diff <= 0) {
                    this.hours = '00';
                    this.minutes = '00';
                    this.seconds = '00';
                    this.expired = true;
                    clearInterval(this.interval);
                    // Auto-reload setelah 3 detik
                    setTimeout(() => window.location.reload(), 3000);
                    return;
                }

                const h = Math.floor(diff / (1000 * 60 * 60));
                const m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                const s = Math.floor((diff % (1000 * 60)) / 1000);

                this.hours = String(h).padStart(2, '0');
                this.minutes = String(m).padStart(2, '0');
                this.seconds = String(s).padStart(2, '0');
            }
        };
    }
    </script>
    @endpush
</x-app-layout>
