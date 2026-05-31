<x-layouts.admin title="Jabatan" heading="Jabatan">
    <div class="mb-5 flex justify-end"><a href="{{ route('admin.positions.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">Tambah Jabatan</a></div>
    <x-card><div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-3 py-3">Nama</th><th class="px-3 py-3">Deskripsi</th><th class="px-3 py-3">Karyawan</th><th class="px-3 py-3">Aksi</th></tr></thead>
        <tbody class="divide-y divide-slate-100">@forelse($positions as $position)<tr><td class="px-3 py-3 font-bold">{{ $position->name }}</td><td class="px-3 py-3">{{ $position->description ?: '-' }}</td><td class="px-3 py-3">{{ $position->employees_count }}</td><td class="px-3 py-3"><div class="flex gap-2"><a class="font-semibold text-indigo-700" href="{{ route('admin.positions.edit', $position) }}">Edit</a><form method="POST" action="{{ route('admin.positions.destroy', $position) }}">@csrf @method('DELETE')<button class="font-semibold text-red-700">Hapus</button></form></div></td></tr>@empty<tr><td colspan="4" class="px-3 py-6"><x-empty-state title="Jabatan belum tersedia" /></td></tr>@endforelse</tbody>
    </table></div><div class="mt-4">{{ $positions->links() }}</div></x-card>
</x-layouts.admin>
