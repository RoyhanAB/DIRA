<x-layouts.admin title="Form Lokasi" heading="{{ $location ? 'Edit Lokasi Kantor' : 'Tambah Lokasi Kantor' }}">
    <form method="POST" action="{{ $location ? route('admin.work-locations.update', $location) : route('admin.work-locations.store') }}" class="grid gap-6 lg:grid-cols-2">
        @csrf @if($location) @method('PUT') @endif
        <x-card>
            <div class="space-y-4">
                <label class="block text-sm font-semibold">Nama<input name="name" value="{{ old('name', $location?->name) }}" required class="mt-1 w-full rounded-md border-slate-300 text-sm shadow-sm"></label>
                <label class="block text-sm font-semibold">Alamat<textarea name="address" rows="3" class="mt-1 w-full rounded-md border-slate-300 text-sm shadow-sm">{{ old('address', $location?->address) }}</textarea></label>
                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="block text-sm font-semibold">Latitude<input id="latitude" name="latitude" value="{{ old('latitude', $location?->latitude ?? '-6.2000000') }}" required class="mt-1 w-full rounded-md border-slate-300 text-sm shadow-sm"></label>
                    <label class="block text-sm font-semibold">Longitude<input id="longitude" name="longitude" value="{{ old('longitude', $location?->longitude ?? '106.8166660') }}" required class="mt-1 w-full rounded-md border-slate-300 text-sm shadow-sm"></label>
                </div>
                <label class="block text-sm font-semibold">Radius meter<input type="number" min="10" name="radius" value="{{ old('radius', $location?->radius ?? 100) }}" required class="mt-1 w-full rounded-md border-slate-300 text-sm shadow-sm"></label>
                <label class="flex items-center gap-2 text-sm font-semibold"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $location?->is_active ?? true)) class="rounded border-slate-300 text-indigo-600"> Aktif</label>
                <div class="flex justify-end gap-3"><a href="{{ route('admin.work-locations.index') }}" class="rounded-md border px-4 py-2 text-sm font-semibold">Batal</a><button class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">Simpan</button></div>
            </div>
        </x-card>
        <x-card>
            <h2 class="mb-3 font-bold">Preview Peta</h2>
            <div id="map" class="h-96 rounded-lg border border-slate-200"></div>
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
