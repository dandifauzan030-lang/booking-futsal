<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center">
            <a href="{{ route('fields.show', $field) }}" class="text-blue-700 hover:text-blue-900 me-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Booking: {{ $field->name }}
            </h2>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8"
             x-data="bookingForm({
                 slots: {{ Js::from($slots) }},
                 pricePerHour: {{ $pricePerHour ?? 0 }},
                 fieldName: {{ Js::from($field->name) }},
                 currentDate: {{ Js::from($date) }},
             })">

            {{-- Flash / Errors --}}
            @if(session('error'))
                <x-alert type="error" class="mb-4">{{ session('error') }}</x-alert>
            @endif
            @if($errors->any())
                <x-alert type="error" class="mb-4">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </x-alert>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- ═══════════════════════════════════════════ --}}
                {{-- LEFT: Slot picker                           --}}
                {{-- ═══════════════════════════════════════════ --}}
                <div class="lg:col-span-2 space-y-6">

                    {{-- Pilih Tanggal --}}
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">1. Pilih Tanggal</h3>
                        <form method="GET" action="{{ route('booking.create', $field) }}" class="flex items-end gap-4">
                            <div class="flex-1">
                                <x-input-label for="date" value="Tanggal Booking" />
                                <x-text-input id="date" name="date" type="date" class="mt-1 block w-full"
                                              :value="$date" :min="$minDate" :max="$maxDate" required
                                              x-on:change="$el.form.submit()" />
                            </div>
                            <div class="text-sm text-gray-500 pb-2">
                                <span x-text="dayLabel" class="font-semibold"></span>
                                — <span class="text-blue-700 font-bold">Rp <span x-text="formatPrice(pricePerHour)"></span>/jam</span>
                            </div>
                        </form>
                    </div>

                    {{-- Grid Slot Waktu --}}
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-2">2. Pilih Slot Waktu</h3>
                        <p class="text-sm text-gray-500 mb-4">Klik slot untuk memilih. Maksimal 4 jam per booking. Slot harus berurutan.</p>

                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                            <template x-for="slot in slots" :key="slot.hour">
                                <button type="button"
                                        :disabled="slot.is_booked"
                                        @click="toggleSlot(slot.hour)"
                                        :class="{
                                            'bg-gray-200 text-gray-400 cursor-not-allowed':  slot.is_booked,
                                            'bg-green-100 text-green-800 hover:bg-green-200 border-green-300': !slot.is_booked && !isSelected(slot.hour),
                                            'bg-blue-700 text-white border-blue-800 shadow-md ring-2 ring-blue-400': isSelected(slot.hour),
                                        }"
                                        class="px-3 py-3 rounded-lg border text-sm font-medium transition-all duration-150 focus:outline-none">
                                    <span x-text="slot.label" class="block text-center"></span>
                                    <span x-show="slot.is_booked" class="block text-xs mt-0.5 opacity-70">Terpesan</span>
                                </button>
                            </template>
                        </div>

                        {{-- Legend --}}
                        <div class="flex items-center gap-6 mt-4 text-xs text-gray-500">
                            <div class="flex items-center gap-1.5">
                                <span class="w-4 h-4 rounded bg-green-100 border border-green-300"></span> Tersedia
                            </div>
                            <div class="flex items-center gap-1.5">
                                <span class="w-4 h-4 rounded bg-blue-700"></span> Dipilih
                            </div>
                            <div class="flex items-center gap-1.5">
                                <span class="w-4 h-4 rounded bg-gray-200"></span> Terpesan
                            </div>
                        </div>
                    </div>

                    {{-- Catatan --}}
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">3. Catatan (Opsional)</h3>
                        <textarea x-model="notes" rows="3" maxlength="500" placeholder="Tulis catatan tambahan untuk admin..."
                                  class="block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-lg shadow-sm"></textarea>
                    </div>
                </div>

                {{-- ═══════════════════════════════════════════ --}}
                {{-- RIGHT: Ringkasan harga (sticky)             --}}
                {{-- ═══════════════════════════════════════════ --}}
                <div>
                    <div class="bg-white rounded-lg shadow-sm p-6 sticky top-24">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Ringkasan</h3>

                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-500">Lapangan</span>
                                <span class="font-medium text-gray-900" x-text="fieldName"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Tanggal</span>
                                <span class="font-medium text-gray-900" x-text="formattedDate"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Jam</span>
                                <span class="font-medium text-gray-900" x-text="timeRange || '-'"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Durasi</span>
                                <span class="font-medium text-gray-900" x-text="selectedSlots.length + ' jam'"></span>
                            </div>

                            <hr class="border-gray-200">

                            <div class="flex justify-between">
                                <span class="text-gray-500">Harga / jam</span>
                                <span class="font-medium">Rp <span x-text="formatPrice(pricePerHour)"></span></span>
                            </div>
                            <div class="flex justify-between text-lg font-bold">
                                <span class="text-gray-900">Total</span>
                                <span class="text-blue-700">Rp <span x-text="formatPrice(totalPrice)"></span></span>
                            </div>
                        </div>

                        {{-- Tombol Review --}}
                        <button @click="openReviewModal()"
                                :disabled="selectedSlots.length === 0"
                                :class="selectedSlots.length === 0 ? 'bg-gray-300 cursor-not-allowed' : 'bg-blue-700 hover:bg-blue-800 shadow-lg hover:shadow-xl'"
                                class="mt-6 w-full px-6 py-4 text-white text-lg font-bold rounded-lg transition-all duration-200">
                            Review Booking
                        </button>

                        <p class="mt-3 text-xs text-center text-gray-400">
                            Pembayaran harus dilakukan dalam 2 jam setelah booking.
                        </p>
                    </div>
                </div>
            </div>

            {{-- ═══════════════════════════════════════════════ --}}
            {{-- MODAL REVIEW BOOKING                            --}}
            {{-- ═══════════════════════════════════════════════ --}}
            <div x-show="showModal" x-cloak
                 class="fixed inset-0 z-50 flex items-center justify-center p-4"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0">

                {{-- Overlay --}}
                <div class="fixed inset-0 bg-black/50" @click="showModal = false"></div>

                {{-- Modal Content --}}
                <div class="relative bg-white rounded-xl shadow-2xl max-w-lg w-full p-6 z-10"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100">

                    <div class="flex items-center justify-between mb-5">
                        <h3 class="text-xl font-bold text-gray-900">⚽ Konfirmasi Booking</h3>
                        <button @click="showModal = false" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div class="space-y-3 text-sm border rounded-lg p-4 bg-gray-50">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Lapangan</span>
                            <span class="font-semibold text-gray-900" x-text="fieldName"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Tanggal</span>
                            <span class="font-semibold text-gray-900" x-text="formattedDate"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Jam</span>
                            <span class="font-semibold text-gray-900" x-text="timeRange"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Durasi</span>
                            <span class="font-semibold text-gray-900" x-text="selectedSlots.length + ' jam'"></span>
                        </div>
                        <hr>
                        <div class="flex justify-between">
                            <span class="text-gray-500"><span x-text="selectedSlots.length"></span> jam × Rp <span x-text="formatPrice(pricePerHour)"></span></span>
                            <span class="font-bold text-lg text-blue-700">Rp <span x-text="formatPrice(totalPrice)"></span></span>
                        </div>
                    </div>

                    <div x-show="notes" class="mt-3 p-3 bg-amber-50 border border-amber-200 rounded-lg text-sm text-amber-700">
                        <span class="font-semibold">Catatan:</span> <span x-text="notes"></span>
                    </div>

                    <div class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded-lg text-xs text-blue-700">
                        Setelah booking dikonfirmasi, Anda memiliki <strong>2 jam</strong> untuk melakukan pembayaran.
                    </div>

                    {{-- Submit Form --}}
                    <form method="POST" action="{{ route('booking.store') }}" class="mt-5">
                        @csrf
                        <input type="hidden" name="field_id" :value="{{ $field->id }}">
                        <input type="hidden" name="date" :value="currentDate">
                        <template x-for="slot in selectedSlots" :key="slot">
                            <input type="hidden" name="slots[]" :value="slot">
                        </template>
                        <input type="hidden" name="notes" :value="notes">

                        <div class="flex gap-3">
                            <button type="button" @click="showModal = false"
                                    class="flex-1 px-4 py-3 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition">
                                Batal
                            </button>
                            <button type="submit"
                                    class="flex-1 px-4 py-3 bg-blue-700 text-white font-bold rounded-lg hover:bg-blue-800 transition shadow-lg"
                                    :disabled="submitting"
                                    @click="submitting = true">
                                <span x-show="!submitting">Konfirmasi & Pesan</span>
                                <span x-show="submitting" class="flex items-center justify-center">
                                    <svg class="animate-spin h-5 w-5 mr-2" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                                    Memproses...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    function bookingForm(config) {
        return {
            slots: config.slots,
            pricePerHour: config.pricePerHour,
            fieldName: config.fieldName,
            currentDate: config.currentDate,
            selectedSlots: [],
            notes: '',
            showModal: false,
            submitting: false,

            get dayLabel() {
                const d = new Date(this.currentDate + 'T00:00:00');
                const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                const day = days[d.getDay()];
                const isWeekend = d.getDay() === 0 || d.getDay() === 6;
                return day + (isWeekend ? ' (Weekend)' : ' (Weekday)');
            },

            get formattedDate() {
                const d = new Date(this.currentDate + 'T00:00:00');
                return d.toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
            },

            get timeRange() {
                if (this.selectedSlots.length === 0) return '';
                const sorted = [...this.selectedSlots].sort((a, b) => a - b);
                const start = String(sorted[0]).padStart(2, '0') + ':00';
                const end = String(sorted[sorted.length - 1] + 1).padStart(2, '0') + ':00';
                return start + ' - ' + end;
            },

            get totalPrice() {
                return this.selectedSlots.length * this.pricePerHour;
            },

            isSelected(hour) {
                return this.selectedSlots.includes(hour);
            },

            toggleSlot(hour) {
                const idx = this.selectedSlots.indexOf(hour);
                if (idx > -1) {
                    this.selectedSlots.splice(idx, 1);
                } else {
                    if (this.selectedSlots.length >= 4) return;

                    // Cek apakah tetap contiguous setelah ditambahkan
                    const test = [...this.selectedSlots, hour].sort((a, b) => a - b);
                    let contiguous = true;
                    for (let i = 1; i < test.length; i++) {
                        if (test[i] - test[i - 1] !== 1) {
                            contiguous = false;
                            break;
                        }
                    }
                    if (!contiguous) return; // Abaikan jika tidak berurutan

                    this.selectedSlots.push(hour);
                }
            },

            formatPrice(amount) {
                return new Intl.NumberFormat('id-ID').format(amount);
            },

            openReviewModal() {
                if (this.selectedSlots.length === 0) return;
                this.showModal = true;
            },
        };
    }
    </script>
    @endpush
</x-app-layout>
