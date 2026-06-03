<x-layouts.employee title="Absensi DIRA">
    @php
        $office = $location ? [
            'lat' => (float) $location->latitude,
            'lng' => (float) $location->longitude,
            'radius' => $location->radius,
            'name' => $location->name,
        ] : null;
        $isCheckout = (bool) $attendance && ! $attendance->check_out_time;
        $isDone = (bool) $attendance?->check_out_time;
    @endphp

    <section class="pt-2 text-white">
        <p class="text-sm font-semibold text-indigo-100">{{ now()->translatedFormat('l, d F Y') }}</p>
        <h1 class="mt-1 text-3xl font-black tracking-tight">Absensi Hari Ini</h1>
        <p class="mt-2 text-sm text-slate-300">{{ $isCheckout ? 'Selesaikan check-out dengan lokasi terbaru.' : 'Ambil lokasi, upload selfie, lalu kirim absensi.' }}</p>
    </section>

    <section class="mt-6 overflow-hidden rounded-[2rem] bg-white shadow-2xl shadow-slate-900/10">
        <div class="bg-slate-950 p-5 text-white">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-indigo-200">Status hari ini</p>
                    <h2 class="mt-2 text-2xl font-black">{{ $isDone ? 'Absensi selesai' : ($attendance ? 'Siap check-out' : 'Siap check-in') }}</h2>
                    <p class="mt-1 text-sm text-slate-300">Data tersimpan otomatis setelah tombol kirim ditekan.</p>
                </div>
                <x-status-badge :status="$attendance?->status ?? 'absent'" />
            </div>
        </div>
        <div class="grid grid-cols-2 gap-3 p-5">
            <div class="rounded-3xl bg-slate-50 p-4">
                <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Check-in</p>
                <p class="mt-2 text-3xl font-black">{{ $attendance?->check_in_time?->format('H:i') ?? '--:--' }}</p>
            </div>
            <div class="rounded-3xl bg-slate-50 p-4">
                <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Check-out</p>
                <p class="mt-2 text-3xl font-black">{{ $attendance?->check_out_time?->format('H:i') ?? '--:--' }}</p>
            </div>
        </div>
    </section>

    @if ($isDone)
        <x-empty-state class="mt-5" title="Absensi hari ini sudah lengkap." description="Check-in dan check-out Anda sudah tersimpan di DIRA." />
    @else
        <x-card class="mt-5" x-data="attendanceCapture({ office: @js($office), requirePhoto: @js(! $attendance) })">
            <div class="mb-5">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-600">Alur cepat</p>
                <h2 class="mt-1 text-xl font-black">{{ $isCheckout ? 'Check-out dari lokasi Anda' : 'Check-in dari lokasi Anda' }}</h2>
                <p class="mt-2 text-sm leading-6 text-slate-500">DIRA memakai GPS untuk menghitung jarak dari lokasi kantor yang aktif.</p>
            </div>

            <div class="grid grid-cols-3 gap-2">
                @foreach ([['Lokasi', 'hasLocation'], ['Selfie', 'photoStepDone'], ['Kirim', 'canSubmit']] as [$label, $state])
                    <div class="rounded-2xl border p-3 text-center" x-bind:class="{{ $state }} ? 'border-emerald-100 bg-emerald-50 text-emerald-700' : 'border-slate-100 bg-slate-50 text-slate-500'">
                        <div class="mx-auto grid h-8 w-8 place-items-center rounded-xl bg-white shadow-sm">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path x-bind:d="{{ $state }} ? 'M9 12l2 2 4-5' : 'M12 6v6l4 2'"/></svg>
                        </div>
                        <p class="mt-2 text-xs font-black">{{ $label }}</p>
                    </div>
                @endforeach
            </div>

            <form id="attendance-form" method="POST" enctype="multipart/form-data" action="{{ $attendance ? route('employee.attendance.check-out') : route('employee.attendance.check-in') }}" class="mt-5 space-y-5">
                @csrf
                <input id="latitude" name="latitude" type="hidden" x-model="lat" required>
                <input id="longitude" name="longitude" type="hidden" x-model="lng" required>

                <section class="rounded-3xl border border-slate-100 bg-slate-50 p-4">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 class="font-black">Lokasi GPS</h3>
                            <p class="mt-1 text-sm text-slate-500" x-text="statusText"></p>
                        </div>
                        <x-button type="button" variant="secondary" x-on:click="captureLocation()" x-bind:disabled="loading">
                            <svg x-show="!loading" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s7-4.5 7-11a7 7 0 1 0-14 0c0 6.5 7 11 7 11Z"/><path d="M12 13a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/></svg>
                            <svg x-show="loading" class="h-5 w-5 animate-spin" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4Z"></path></svg>
                            Ambil Lokasi
                        </x-button>
                    </div>

                    <div x-show="loading" x-transition class="mt-4 rounded-3xl border border-indigo-100 bg-white p-4">
                        <div class="flex items-center gap-3 text-sm font-semibold text-indigo-700">
                            <span class="h-3 w-3 animate-pulse rounded-full bg-indigo-600"></span>
                            Mengambil lokasi Anda...
                        </div>
                    </div>

                    <div x-show="error" x-transition class="mt-4 rounded-3xl border border-rose-200 bg-rose-50 p-4 text-sm font-semibold text-rose-700" x-text="error"></div>

                    <div x-show="hasLocation" x-transition class="mt-4 grid gap-3 sm:grid-cols-3">
                        <div class="rounded-3xl bg-white p-4 shadow-sm">
                            <p class="text-xs font-bold uppercase text-slate-500">Latitude</p>
                            <p class="mt-1 truncate text-sm font-black" x-text="lat"></p>
                        </div>
                        <div class="rounded-3xl bg-white p-4 shadow-sm">
                            <p class="text-xs font-bold uppercase text-slate-500">Longitude</p>
                            <p class="mt-1 truncate text-sm font-black" x-text="lng"></p>
                        </div>
                        <div class="rounded-3xl bg-white p-4 shadow-sm">
                            <p class="text-xs font-bold uppercase text-slate-500">Akurasi / Jarak</p>
                            <p class="mt-1 text-sm font-black"><span x-text="accuracyText"></span> / <span x-text="distanceText"></span></p>
                        </div>
                    </div>

                    <div class="mt-4 h-72 overflow-hidden rounded-3xl border border-slate-200 bg-white">
                        <div id="map" class="h-full w-full"></div>
                    </div>
                </section>

                <section class="rounded-3xl border border-slate-100 bg-slate-50 p-4">
                    <h3 class="font-black">Foto selfie {{ $attendance ? '(opsional)' : '(wajib)' }}</h3>
                    <p class="mt-1 text-sm text-slate-500">Gunakan kamera depan agar bukti absensi mudah diverifikasi admin.</p>
                    <label class="mt-4 flex cursor-pointer flex-col items-center justify-center rounded-3xl border-2 border-dashed border-indigo-200 bg-white p-6 text-center transition hover:border-indigo-400 hover:bg-indigo-50/40">
                        <input type="file" name="photo" accept="image/*" capture="user" {{ $attendance ? '' : 'required' }} class="sr-only" x-on:change="previewPhoto($event)">
                        <img x-show="photoPreview" x-bind:src="photoPreview" class="mb-4 h-52 w-full rounded-3xl object-cover" alt="Preview selfie">
                        <span class="grid h-12 w-12 place-items-center rounded-2xl bg-indigo-50 text-indigo-700">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 8h4l2-3h4l2 3h4v12H4z"/><path d="M12 17a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z"/></svg>
                        </span>
                        <span class="mt-3 text-sm font-black text-slate-900" x-text="photoName || 'Klik untuk upload selfie'"></span>
                        <span class="mt-1 text-xs font-semibold text-slate-500">JPG/PNG maksimal 4MB</span>
                    </label>
                </section>

                <div class="sticky bottom-24 z-20 rounded-3xl border border-white/80 bg-white/95 p-3 shadow-2xl shadow-slate-900/10 backdrop-blur">
                    <x-button id="submit-button" class="w-full py-4 text-base" x-bind:disabled="!canSubmit">
                        {{ $isCheckout ? 'Kirim Check-out' : 'Kirim Check-in' }}
                    </x-button>
                    <p class="mt-2 text-center text-xs font-semibold text-slate-500" x-text="submitHint"></p>
                </div>
            </form>
        </x-card>
    @endif

    @push('scripts')
        <script>
            function attendanceCapture({ office, requirePhoto }) {
                return {
                    office,
                    requirePhoto,
                    loading: false,
                    error: '',
                    lat: '',
                    lng: '',
                    accuracy: null,
                    distance: null,
                    map: null,
                    userMarker: null,
                    photoPreview: '',
                    photoName: '',
                    get hasLocation() { return Boolean(this.lat && this.lng); },
                    get hasPhoto() { return Boolean(this.photoName); },
                    get photoStepDone() { return !this.requirePhoto || this.hasPhoto; },
                    get canSubmit() { return this.hasLocation && this.photoStepDone; },
                    get statusText() {
                        if (this.loading) return 'Mengambil lokasi Anda...';
                        if (this.error) return 'GPS tidak diizinkan. Aktifkan izin lokasi di browser untuk melanjutkan.';
                        if (!this.hasLocation) return 'Lokasi belum diambil.';
                        if (!this.office) return 'Lokasi kantor belum diatur oleh admin.';
                        return this.distance <= this.office.radius
                            ? 'Lokasi valid dalam radius kantor.'
                            : 'Anda berada di luar radius kantor. Absensi akan dikirim untuk ditinjau admin.';
                    },
                    get accuracyText() { return this.accuracy ? `${Math.round(this.accuracy)} m` : '-'; },
                    get distanceText() { return this.distance ? `${Math.round(this.distance)} m` : '-'; },
                    get submitHint() {
                        if (!this.hasLocation) return 'Ambil lokasi terlebih dahulu untuk melanjutkan.';
                        if (this.requirePhoto && !this.hasPhoto) return 'Upload selfie untuk menyelesaikan check-in.';
                        return 'Data absensi siap dikirim ke DIRA.';
                    },
                    init() {
                        const start = this.office ? [this.office.lat, this.office.lng] : [-6.2, 106.816666];
                        this.map = L.map('map').setView(start, 16);
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(this.map);
                        if (this.office) {
                            L.marker([this.office.lat, this.office.lng]).addTo(this.map).bindPopup(this.office.name);
                            L.circle([this.office.lat, this.office.lng], { radius: this.office.radius, color: '#4f46e5', fillOpacity: 0.08 }).addTo(this.map);
                        }
                        setTimeout(() => this.map.invalidateSize(), 250);
                    },
                    captureLocation() {
                        this.loading = true;
                        this.error = '';
                        navigator.geolocation.getCurrentPosition((position) => {
                            this.lat = position.coords.latitude.toFixed(7);
                            this.lng = position.coords.longitude.toFixed(7);
                            this.accuracy = position.coords.accuracy;
                            this.distance = this.office ? this.haversine(Number(this.lat), Number(this.lng), this.office.lat, this.office.lng) : null;
                            if (this.userMarker) this.userMarker.remove();
                            this.userMarker = L.marker([Number(this.lat), Number(this.lng)]).addTo(this.map).bindPopup('Lokasi Anda');
                            this.map.setView([Number(this.lat), Number(this.lng)], 17);
                            this.loading = false;
                        }, () => {
                            this.error = 'GPS tidak diizinkan. Aktifkan izin lokasi di browser untuk melanjutkan.';
                            this.loading = false;
                        }, { enableHighAccuracy: true, timeout: 15000 });
                    },
                    previewPhoto(event) {
                        const file = event.target.files[0];
                        this.photoName = file ? file.name : '';
                        this.photoPreview = file ? URL.createObjectURL(file) : '';
                    },
                    haversine(lat1, lon1, lat2, lon2) {
                        const radius = 6371000;
                        const toRad = value => value * Math.PI / 180;
                        const dLat = toRad(lat2 - lat1);
                        const dLon = toRad(lon2 - lon1);
                        const a = Math.sin(dLat / 2) ** 2 + Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLon / 2) ** 2;
                        return radius * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
                    },
                };
            }
        </script>
    @endpush
</x-layouts.employee>
