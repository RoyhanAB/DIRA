<x-layouts.admin title="Detail Absensi" heading="Detail Absensi">
    <x-page-header title="Detail Absensi" subtitle="Tinjau waktu, lokasi, jarak, dan bukti foto absensi karyawan.">
        <x-slot:action>
            <x-button :href="route('admin.attendances.today', ['date' => $attendance->attendance_date->format('Y-m-d')])" variant="secondary">Kembali</x-button>
        </x-slot:action>
    </x-page-header>

    <div class="grid gap-6 lg:grid-cols-3">
        <x-card class="lg:col-span-2">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h2 class="text-2xl font-black">{{ $attendance->user->name }}</h2>
                    <p class="mt-1 text-sm font-semibold text-slate-500">
                        {{ $attendance->attendance_date->format('d M Y') }} / {{ $attendance->shift?->name ?? 'Tanpa shift' }}
                    </p>
                    <p class="mt-1 text-sm text-slate-500">{{ $attendance->user->employee?->department?->name ?? 'Tanpa divisi' }}</p>
                </div>
                <div class="flex flex-wrap gap-2 sm:justify-end">
                    <x-status-badge :status="$attendance->status" />
                    <x-status-badge :status="$attendance->location_status" />
                </div>
            </div>

            <dl class="mt-6 grid gap-4 sm:grid-cols-2">
                @foreach([
                    'Check-in' => $attendance->check_in_time?->format('H:i') ?? '-',
                    'Check-out' => $attendance->check_out_time?->format('H:i') ?? '-',
                    'Jarak masuk' => $attendance->check_in_distance !== null ? $attendance->check_in_distance.' m' : '-',
                    'Jarak pulang' => $attendance->check_out_distance !== null ? $attendance->check_out_distance.' m' : '-',
                    'Latitude masuk' => $attendance->check_in_latitude ?? '-',
                    'Longitude masuk' => $attendance->check_in_longitude ?? '-',
                    'Latitude pulang' => $attendance->check_out_latitude ?? '-',
                    'Longitude pulang' => $attendance->check_out_longitude ?? '-',
                ] as $label => $value)
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <dt class="text-xs font-bold uppercase tracking-wide text-slate-500">{{ $label }}</dt>
                        <dd class="mt-1 break-words text-sm font-black text-slate-900">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>

            @if($attendance->admin_note)
                <div class="mt-5 rounded-3xl border border-slate-100 bg-slate-50 p-4">
                    <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Catatan admin</p>
                    <p class="mt-2 text-sm leading-6 text-slate-700">{{ $attendance->admin_note }}</p>
                </div>
            @endif
        </x-card>

        <div class="space-y-6">
            @if($attendance->status === 'pending_review' || $attendance->location_status === 'outside_radius')
                <x-card>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-amber-600">Review lokasi</p>
                    <h3 class="mt-1 text-lg font-black">Absensi butuh keputusan admin</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-500">Setujui jika bukti dan konteks karyawan valid, atau tolak dengan alasan yang jelas.</p>

                    <form method="POST" action="{{ route('admin.attendances.approve-location', $attendance) }}" class="mt-5 space-y-3">
                        @csrf
                        <textarea name="admin_note" rows="3" placeholder="Catatan validasi (opsional)" class="dira-field"></textarea>
                        <x-button variant="success" class="w-full">Setujui Absensi</x-button>
                    </form>

                    <form method="POST" action="{{ route('admin.attendances.reject-location', $attendance) }}" class="mt-4 space-y-3">
                        @csrf
                        <textarea name="admin_note" rows="3" required placeholder="Alasan penolakan" class="dira-field"></textarea>
                        <x-button variant="danger" class="w-full">Tolak Absensi</x-button>
                    </form>
                </x-card>
            @endif

            <x-card>
                <h3 class="text-lg font-black">Foto Selfie</h3>
                <div class="mt-4 space-y-4">
                    @if($attendance->check_in_photo)
                        <figure>
                            <img src="{{ Storage::url($attendance->check_in_photo) }}" class="w-full rounded-2xl border border-slate-200 object-cover" alt="Foto check-in">
                            <figcaption class="mt-2 text-xs font-bold uppercase tracking-wide text-slate-500">Check-in</figcaption>
                        </figure>
                    @endif
                    @if($attendance->check_out_photo)
                        <figure>
                            <img src="{{ Storage::url($attendance->check_out_photo) }}" class="w-full rounded-2xl border border-slate-200 object-cover" alt="Foto check-out">
                            <figcaption class="mt-2 text-xs font-bold uppercase tracking-wide text-slate-500">Check-out</figcaption>
                        </figure>
                    @endif
                    @unless($attendance->check_in_photo || $attendance->check_out_photo)
                        <x-empty-state title="Tidak ada foto" description="Bukti foto belum tersedia untuk absensi ini." />
                    @endunless
                </div>
            </x-card>
        </div>
    </div>

    <x-card class="mt-6">
        <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-600">Peta lokasi</p>
                <h3 class="text-lg font-black">Preview titik absensi</h3>
            </div>
            <span class="text-sm font-semibold text-slate-500">{{ $attendance->workLocation?->name ?? 'Lokasi kantor tidak tersedia' }}</span>
        </div>
        <div id="map" class="h-96 overflow-hidden rounded-3xl border border-slate-200"></div>
    </x-card>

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
