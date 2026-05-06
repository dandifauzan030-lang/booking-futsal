<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <a href="{{ route('booking.show', $booking) }}" class="text-blue-700 hover:text-blue-900 me-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Upload Bukti Pembayaran
                </h2>
            </div>
            <x-badge :status="$booking->status" />
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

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

            {{-- ═══════════════════════════════════════════════ --}}
            {{-- COUNTDOWN TIMER & PAYMENT AMOUNT --}}
            {{-- ═══════════════════════════════════════════════ --}}
            <div class="bg-white rounded-lg shadow-sm p-6 text-center">
                <p class="text-sm text-gray-500 uppercase tracking-wider">Total yang Harus Dibayar</p>
                <p class="text-4xl font-bold text-blue-700 mt-2">Rp
                    {{ number_format($booking->total_price, 0, ',', '.') }}</p>

                <div class="mt-6 p-4 bg-amber-50 border border-amber-200 rounded-lg max-w-md mx-auto"
                    x-data="countdown('{{ $booking->payment_deadline->toIso8601String() }}')" x-init="startTimer()">
                    <p class="text-sm text-amber-700 font-semibold mb-2">⏰ Sisa Waktu Pembayaran</p>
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
                    <div x-show="expired" x-cloak class="mt-2 text-red-600 text-sm font-semibold">
                        Waktu habis!
                    </div>
                </div>
            </div>

            <div x-data="fileUpload()">
                {{-- ═══════════════════════════════════════════════ --}}
                {{-- PAYMENT METHOD SELECTION --}}
                {{-- ═══════════════════════════════════════════════ --}}
                <div class="bg-white rounded-lg shadow-sm overflow-hidden mb-6">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <h3 class="text-lg font-bold text-gray-900">Metode Pembayaran</h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <label class="relative cursor-pointer">
                                <input type="radio" name="payment_method_selector" value="transfer" x-model="method" class="peer sr-only">
                                <div class="p-4 border-2 rounded-lg peer-checked:border-blue-600 peer-checked:bg-blue-50 hover:bg-gray-50 transition-all">
                                    <div class="font-bold text-gray-900">Transfer Bank</div>
                                    <div class="text-sm text-gray-500">Bayar via transfer DANA atau SEABANK</div>
                                </div>
                            </label>
                            <label class="relative cursor-pointer">
                                <input type="radio" name="payment_method_selector" value="cash" x-model="method" class="peer sr-only">
                                <div class="p-4 border-2 rounded-lg peer-checked:border-blue-600 peer-checked:bg-blue-50 hover:bg-gray-50 transition-all">
                                    <div class="font-bold text-gray-900">Bayar di Tempat</div>
                                    <div class="text-sm text-gray-500">Bayar tunai langsung di kasir</div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                {{-- ═══════════════════════════════════════════════ --}}
                {{-- BANK ACCOUNT INFO (ONLY FOR TRANSFER) --}}
                {{-- ═══════════════════════════════════════════════ --}}
                <div x-show="method === 'transfer'" x-cloak class="bg-white rounded-lg shadow-sm overflow-hidden mb-6">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <h3 class="text-lg font-bold text-gray-900">Rekening Tujuan</h3>
                    </div>
                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="flex items-center gap-4 p-4 border border-gray-200 rounded-lg">
                            <div
                                class="w-16 h-12 bg-blue-100 flex items-center justify-center rounded text-blue-700 font-bold">
                                DANA
                            </div>
                            <div>
                                <p class="text-lg font-bold text-gray-900 tracking-wider">085860798633</p>
                                <p class="text-sm text-gray-500">Yogi Prakasiwi</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 p-4 border border-gray-200 rounded-lg">
                            <div
                                class="w-16 h-12 bg-orange-100 flex items-center justify-center rounded text-orange-700 font-bold">
                                SEABANK
                            </div>
                            <div>
                                <p class="text-lg font-bold text-gray-900 tracking-wider">29873542208</p>
                                <p class="text-sm text-gray-500">Yogi Prakasiwi</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ═══════════════════════════════════════════════ --}}
                {{-- UPLOAD FORM OR CASH CONFIRMATION --}}
                {{-- ═══════════════════════════════════════════════ --}}
                <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <h3 class="text-lg font-bold text-gray-900" x-text="method === 'transfer' ? 'Upload Bukti Transfer' : 'Konfirmasi Bayar di Tempat'"></h3>
                    </div>
                    <div class="p-6">
                        <form action="{{ route('payment.store', $booking) }}" method="POST" enctype="multipart/form-data"
                            id="payment-form">
                            @csrf
                            <input type="hidden" name="payment_method" x-model="method">

                            {{-- Form Khusus Transfer --}}
                            <div x-show="method === 'transfer'" x-cloak>
                                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md relative"
                                    :class="{'bg-blue-50 border-blue-400': isDragging}" @dragover.prevent="isDragging = true"
                                    @dragleave.prevent="isDragging = false" @drop.prevent="handleDrop($event)">

                                    <div class="space-y-1 text-center" x-show="!previewUrl">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none"
                                            viewBox="0 0 48 48">
                                            <path
                                                d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <div class="flex justify-center text-sm text-gray-600">
                                            <label for="proof_image"
                                                class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                                <span>Upload file</span>
                                                <input id="proof_image" name="proof_image" type="file" class="sr-only"
                                                    accept=".jpg,.jpeg,.png,.pdf" @change="handleFileChange">
                                            </label>
                                            <p class="pl-1">atau drag and drop</p>
                                        </div>
                                        <p class="text-xs text-gray-500">
                                            PNG, JPG, PDF up to 5MB
                                        </p>
                                    </div>

                                    {{-- Preview Area --}}
                                    <div x-show="previewUrl" class="text-center w-full" x-cloak>
                                        <template x-if="isImage">
                                            <img :src="previewUrl" class="mx-auto max-h-64 rounded shadow-sm mb-4">
                                        </template>
                                        <template x-if="!isImage">
                                            <div
                                                class="p-4 bg-gray-100 rounded text-gray-700 mb-4 flex items-center justify-center gap-2">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                                </svg>
                                                <span x-text="fileName" class="font-medium"></span>
                                            </div>
                                        </template>

                                        <button type="button" @click="clearPreview"
                                            class="text-sm text-red-600 hover:text-red-800 font-medium">
                                            Hapus & Pilih Ulang
                                        </button>
                                    </div>
                                </div>
                            </div>

                            {{-- Info Khusus Cash --}}
                            <div x-show="method === 'cash'" x-cloak class="bg-amber-50 border border-amber-200 text-amber-800 p-4 rounded-lg mb-6 text-sm">
                                <strong>Penting:</strong> Dengan memilih <span class="font-bold">Bayar di Tempat</span>, Anda menyetujui untuk datang ke Futsal Arena selambatnya <span class="font-bold">10 menit</span> sebelum jadwal bermain untuk melunasi pembayaran.
                            </div>

                            <div class="mt-6 flex gap-4">
                                <a href="{{ route('booking.show', $booking) }}"
                                    class="flex-1 text-center px-4 py-3 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                    Batal
                                </a>
                                <button type="submit" :disabled="(method === 'transfer' && !fileSelected) || submitting"
                                    class="flex-1 flex justify-center py-3 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed"
                                    @click="submitting = true; $el.form.submit()">
                                    <span x-show="!submitting" x-text="method === 'transfer' ? 'Kirim Bukti Pembayaran' : 'Pilih Bayar di Tempat'"></span>
                                    <span x-show="submitting">Memproses...</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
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
                            setTimeout(() => window.location.href = "{{ route('booking.show', $booking) }}", 2000);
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

            function fileUpload() {
                return {
                    method: 'transfer',
                    isDragging: false,
                    fileSelected: false,
                    previewUrl: null,
                    isImage: false,
                    fileName: '',
                    submitting: false,

                    handleFileChange(event) {
                        const file = event.target.files[0];
                        this.processFile(file);
                    },

                    handleDrop(event) {
                        this.isDragging = false;
                        const file = event.dataTransfer.files[0];
                        const input = document.getElementById('proof_image');
                        input.files = event.dataTransfer.files;
                        this.processFile(file);
                    },

                    processFile(file) {
                        if (!file) return;

                        const validTypes = ['image/jpeg', 'image/png', 'application/pdf'];
                        if (!validTypes.includes(file.type)) {
                            alert('Hanya format JPG, PNG, dan PDF yang didukung.');
                            this.clearPreview();
                            return;
                        }

                        if (file.size > 5 * 1024 * 1024) {
                            alert('Ukuran file maksimal 5MB.');
                            this.clearPreview();
                            return;
                        }

                        this.fileSelected = true;
                        this.fileName = file.name;
                        this.isImage = file.type.startsWith('image/');

                        if (this.isImage) {
                            const reader = new FileReader();
                            reader.onload = (e) => {
                                this.previewUrl = e.target.result;
                            };
                            reader.readAsDataURL(file);
                        } else {
                            this.previewUrl = 'pdf-icon'; // Placeholder value to show preview div
                        }
                    },

                    clearPreview() {
                        this.previewUrl = null;
                        this.fileSelected = false;
                        this.fileName = '';
                        this.isImage = false;
                        document.getElementById('proof_image').value = '';
                    }
                };
            }
        </script>
    @endpush
</x-app-layout>