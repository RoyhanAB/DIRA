<x-layouts.admin title="Detail Absensi" heading="Detail Absensi">
    <div class="grid gap-6 lg:grid-cols-3">
        <x-card class="lg:col-span-2">
            <div class="flex items-start justify-between gap-4"><div><h2 class="text-2xl font-black">{{ $attendance->user->name }}</h2><p class="text-sm text-slate-500">{{ $attendance->attendance_date->format('d M Y') }} · {{ $attendance->shift?->name ?? '-' }}</p></div><x-status-badge :status="$attendance->status" /></div>
            <dl class="mt-6 grid gap-4 sm:grid-cols-2">
                @foreach(['Check-in' => $attendance->check_in_time?->format('H:i') ?? '-', 'Check-out' => $attendance->check_out_time?->format('H:i') ?? '-', 'Jarak masuk' => $attendance->check_in_distance ? $attendance->check_in_distance.' m' : '-', 'Status lokasi' => str($attendance->location_status)->replace('_',' ')->title(), 'Latitude masuk' => $attendance->check_in_latitude ?? '-', 'Longitude masuk' => $attendance->check_in_longitude ?? '-', 'Latitude keluar' => $attendance->check_out_latitude ?? '-', 'Longitude keluar' => $attendance->check_out_longitude ?? '-'] as $label => $value)
                    <div class="rounded-md bg-slate-50 p-3"><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $label }}</dt><dd class="mt-1 text-sm font-semibold">{{ $value }}</dd></div>
                @endforeach
            </dl>
        </x-card>
        <x-card>
            <h3 class="font-bold">Foto Selfie</h3>
            <div class="mt-4 space-y-4">
                @if($attendance->check_in_photo)<img src="{{ Storage::url($attendance->check_in_photo) }}" class="w-full rounded-lg border border-slate-200" alt="Foto check-in">@endif
                @if($attendance->check_out_photo)<img src="{{ Storage::url($attendance->check_out_photo) }}" class="w-full rounded-lg border border-slate-200" alt="Foto check-out">@endif
                @unless($attendance->check_in_photo || $attendance->check_out_photo)<x-empty-state title="Tidak ada foto" />@endunless
            </div>
        </x-card>
    </div>
    <x-card class="mt-6"><h3 class="mb-3 font-bold">Preview Map Lokasi Absen</h3><div id="map" class="h-96 rounded-lg border border-slate-200"></div></x-card>
    @push('scripts')
        <script>
            const points = [
                @if($attendance->check_in_latitude && $attendance->check_in_longitude) { label: 'Check-in', lat: {{ $attendance->check_in_latitude }}, lng: {{ $attendance->check_in_longitude }} }, @endif
                @if($attendance->check_out_latitude && $attendance->check_out_longitude) { label: 'Check-out', lat: {{ $attendance->check_out_latitude }}, lng: {{ $attendance->check_out_longitude }} }, @endif
            ];
            const fallback = points[0] || { lat: -6.2, lng: 106.816666 };
            const map = L.map('map').setView([fallback.lat, fallback.lng], 16);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(map);
            points.forEach(point => L.marker([point.lat, point.lng]).addTo(map).bindPopup(point.label));
        </script>
    @endpush
</x-layouts.admin>
