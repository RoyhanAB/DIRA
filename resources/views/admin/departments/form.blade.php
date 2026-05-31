<x-layouts.admin title="Form Divisi" heading="{{ $department ? 'Edit Divisi' : 'Tambah Divisi' }}">
    <x-card class="max-w-2xl"><form method="POST" action="{{ $department ? route('admin.departments.update', $department) : route('admin.departments.store') }}" class="space-y-4">@csrf @if($department) @method('PUT') @endif
        <label class="block text-sm font-semibold">Nama<input name="name" value="{{ old('name', $department?->name) }}" required class="mt-1 w-full rounded-md border-slate-300 text-sm shadow-sm"></label>
        <label class="block text-sm font-semibold">Deskripsi<textarea name="description" rows="4" class="mt-1 w-full rounded-md border-slate-300 text-sm shadow-sm">{{ old('description', $department?->description) }}</textarea></label>
        <div class="flex justify-end gap-3"><a href="{{ route('admin.departments.index') }}" class="rounded-md border px-4 py-2 text-sm font-semibold">Batal</a><button class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">Simpan</button></div>
    </form></x-card>
</x-layouts.admin>
