<x-layouts.admin title="Lokasi Kantor" heading="Lokasi Kantor">
    <x-page-header title="Lokasi Kantor" subtitle="Kelola titik kantor dan radius validasi GPS. Radius digunakan untuk menentukan valid atau tidaknya lokasi absensi karyawan.">
        <x-slot:action><x-button :href="route('admin.work-locations.create')">Tambah Lokasi</x-button></x-slot:action>
    </x-page-header>

    <div class="grid gap-5 lg:grid-cols-2">
        @forelse($locations as $location)
            <x-card class="overflow-hidden p-0">
                <div class="p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="text-xl font-black">{{ $location->name }}</h2>
                            <p class="mt-1 text-sm text-slate-500">{{ $location->address ?: 'Alamat belum ditambahkan' }}</p>
                        </div>
                        <x-status-badge :status="$location->is_active ? 'active' : 'inactive'" />
                    </div>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-bold text-indigo-700">Radius {{ $location->radius }} m</span>
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600">{{ $location->latitude }}, {{ $location->longitude }}</span>
                    </div>
                    <div class="mt-5 flex gap-2">
                        <x-button :href="route('admin.work-locations.edit', $location)" variant="secondary">Edit Lokasi</x-button>
                        <form method="POST" action="{{ route('admin.work-locations.destroy', $location) }}">@csrf @method('DELETE')<x-button variant="danger">Hapus</x-button></form>
                    </div>
                </div>
                <div class="h-52 bg-slate-100" id="map-{{ $location->id }}"></div>
            </x-card>
        @empty
            <div class="lg:col-span-2"><x-empty-state title="Lokasi kantor belum tersedia." description="Tambahkan lokasi kantor agar DIRA bisa memvalidasi radius absensi karyawan." /></div>
        @endforelse
    </div>
    <div class="mt-5">{{ $locations->links() }}</div>

    @push('scripts')
        <script>
            const workLocations = @json($locations->items());
            workLocations.forEach((location) => {
                const map = L.map(`map-${location.id}`, { zoomControl: false }).setView([Number(location.latitude), Number(location.longitude)], 15);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(map);
                L.marker([Number(location.latitude), Number(location.longitude)]).addTo(map);
                L.circle([Number(location.latitude), Number(location.longitude)], { radius: location.radius, color: '#4f46e5', fillOpacity: 0.08 }).addTo(map);
            });
        </script>
    @endpush
</x-layouts.admin>
