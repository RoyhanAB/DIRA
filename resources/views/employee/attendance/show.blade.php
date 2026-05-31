<x-layouts.employee title="Absensi">
    <x-card>
        <div class="flex items-start justify-between gap-3">
            <div>
                <p class="text-sm font-semibold text-slate-500">{{ now()->translatedFormat('l, d F Y') }}</p>
                <h1 class="mt-1 text-2xl font-black">Absensi Hari Ini</h1>
            </div>
            <x-status-badge :status="$attendance?->status ?? 'absent'" />
        </div>
        <div class="mt-5 grid grid-cols-2 gap-3">
            <div class="rounded-md bg-slate-50 p-3"><p class="text-xs font-semibold text-slate-500">Check-in</p><p class="mt-1 text-xl font-black">{{ $attendance?->check_in_time?->format('H:i') ?? '-' }}</p></div>
            <div class="rounded-md bg-slate-50 p-3"><p class="text-xs font-semibold text-slate-500">Check-out</p><p class="mt-1 text-xl font-black">{{ $attendance?->check_out_time?->format('H:i') ?? '-' }}</p></div>
        </div>
    </x-card>

    <x-card class="mt-4">
        <h2 class="font-bold">{{ $attendance ? ($attendance->check_out_time ? 'Absensi selesai' : 'Check-out') : 'Check-in' }}</h2>
        <p class="mt-1 text-sm text-slate-500">Aktifkan izin lokasi browser dan unggah foto selfie sesuai kebutuhan.</p>
        <form id="attendance-form" method="POST" enctype="multipart/form-data" action="{{ $attendance ? route('employee.attendance.check-out') : route('employee.attendance.check-in') }}" class="mt-4 space-y-4">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <label class="block text-xs font-semibold">Latitude<input id="latitude" name="latitude" readonly required class="mt-1 w-full rounded-md border-slate-300 bg-slate-50 text-sm shadow-sm"></label>
                <label class="block text-xs font-semibold">Longitude<input id="longitude" name="longitude" readonly required class="mt-1 w-full rounded-md border-slate-300 bg-slate-50 text-sm shadow-sm"></label>
            </div>
            <label class="block text-sm font-semibold">Foto selfie {{ $attendance ? '(opsional)' : '(wajib)' }}<input type="file" name="photo" accept="image/*" capture="user" {{ $attendance ? '' : 'required' }} class="mt-1 w-full rounded-md border border-slate-300 bg-white text-sm"></label>
            <div id="map" class="h-64 rounded-lg border border-slate-200"></div>
            <button id="submit-button" disabled class="w-full rounded-md bg-indigo-600 px-4 py-3 text-sm font-bold text-white disabled:cursor-not-allowed disabled:bg-slate-400">{{ $attendance ? 'Check-out Sekarang' : 'Check-in Sekarang' }}</button>
        </form>
    </x-card>

    @php
        $office = $location ? [
            'lat' => (float) $location->latitude,
            'lng' => (float) $location->longitude,
            'radius' => $location->radius,
            'name' => $location->name,
        ] : null;
    @endphp

    @push('scripts')
        <script>
            const latInput = document.getElementById('latitude');
            const lngInput = document.getElementById('longitude');
            const button = document.getElementById('submit-button');
            const office = @json($office);
            const map = L.map('map').setView(office ? [office.lat, office.lng] : [-6.2, 106.816666], 16);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(map);
            if (office) {
                L.marker([office.lat, office.lng]).addTo(map).bindPopup(office.name);
                L.circle([office.lat, office.lng], { radius: office.radius, color: '#4f46e5', fillOpacity: 0.08 }).addTo(map);
            }
            navigator.geolocation.getCurrentPosition((position) => {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                latInput.value = lat.toFixed(7);
                lngInput.value = lng.toFixed(7);
                L.marker([lat, lng]).addTo(map).bindPopup('Lokasi Anda');
                map.setView([lat, lng], 17);
                button.disabled = false;
            }, () => {
                alert('Lokasi tidak bisa diakses. Izinkan akses lokasi di browser.');
            }, { enableHighAccuracy: true, timeout: 15000 });
        </script>
    @endpush
</x-layouts.employee>
