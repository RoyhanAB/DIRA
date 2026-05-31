<x-layouts.admin title="Form Lokasi" heading="{{ $location ? 'Edit Lokasi Kantor' : 'Tambah Lokasi Kantor' }}">
    <x-page-header title="{{ $location ? 'Edit Lokasi Kantor' : 'Tambah Lokasi Kantor' }}" subtitle="Koordinat dan radius lokasi dipakai DIRA untuk menentukan valid atau tidaknya absensi karyawan." />

    <form method="POST" action="{{ $location ? route('admin.work-locations.update', $location) : route('admin.work-locations.store') }}" class="grid gap-6 lg:grid-cols-[0.95fr_1.05fr]">
        @csrf @if($location) @method('PUT') @endif
        <x-card>
            <div class="space-y-5">
                <label class="dira-label">Nama lokasi<input name="name" value="{{ old('name', $location?->name) }}" required class="dira-field mt-2" placeholder="Kantor Utama DIRA"></label>
                <label class="dira-label">Alamat<textarea name="address" rows="4" class="dira-field mt-2" placeholder="Alamat lengkap lokasi kerja">{{ old('address', $location?->address) }}</textarea></label>
                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="dira-label">Latitude<input id="latitude" name="latitude" value="{{ old('latitude', $location?->latitude ?? '-6.2000000') }}" required class="dira-field mt-2"></label>
                    <label class="dira-label">Longitude<input id="longitude" name="longitude" value="{{ old('longitude', $location?->longitude ?? '106.8166660') }}" required class="dira-field mt-2"></label>
                </div>
                <label class="dira-label">Radius validasi (meter)<input type="number" min="10" name="radius" value="{{ old('radius', $location?->radius ?? 100) }}" required class="dira-field mt-2"><span class="mt-2 block text-xs font-medium text-slate-500">Radius menentukan apakah lokasi karyawan dianggap valid atau perlu review admin.</span></label>
                <label class="flex items-center gap-3 rounded-2xl bg-slate-50 p-4 text-sm font-bold"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $location?->is_active ?? true)) class="rounded border-slate-300 text-indigo-600"> Aktifkan lokasi ini</label>
                <div class="flex justify-end gap-3"><x-button :href="route('admin.work-locations.index')" variant="secondary">Batal</x-button><x-button>Simpan Lokasi</x-button></div>
            </div>
        </x-card>
        <x-card>
            <div class="mb-4">
                <h2 class="text-lg font-black">Preview Map</h2>
                <p class="mt-1 text-sm text-slate-500">Geser marker untuk memperbarui latitude dan longitude.</p>
            </div>
            <div id="map" class="h-[28rem] rounded-3xl border border-slate-200"></div>
        </x-card>
    </form>
    @push('scripts')
        <script>
            const latInput = document.getElementById('latitude');
            const lngInput = document.getElementById('longitude');
            const map = L.map('map').setView([Number(latInput.value), Number(lngInput.value)], 15);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(map);
            const marker = L.marker([Number(latInput.value), Number(lngInput.value)], { draggable: true }).addTo(map);
            const sync = () => {
                const lat = Number(latInput.value), lng = Number(lngInput.value);
                if (!Number.isNaN(lat) && !Number.isNaN(lng)) {
                    marker.setLatLng([lat, lng]); map.setView([lat, lng]);
                }
            };
            marker.on('dragend', () => {
                const pos = marker.getLatLng();
                latInput.value = pos.lat.toFixed(7);
                lngInput.value = pos.lng.toFixed(7);
            });
            latInput.addEventListener('change', sync);
            lngInput.addEventListener('change', sync);
        </script>
    @endpush
</x-layouts.admin>
