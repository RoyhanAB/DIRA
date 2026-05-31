<x-layouts.admin title="Form Shift" heading="{{ $shift ? 'Edit Shift' : 'Tambah Shift' }}">
    <x-card class="max-w-3xl"><form method="POST" action="{{ $shift ? route('admin.shifts.update', $shift) : route('admin.shifts.store') }}" class="grid gap-4 sm:grid-cols-2">@csrf @if($shift) @method('PUT') @endif
        <label class="block text-sm font-semibold sm:col-span-2">Nama<input name="name" value="{{ old('name', $shift?->name) }}" required class="mt-1 w-full rounded-md border-slate-300 text-sm shadow-sm"></label>
        <label class="block text-sm font-semibold">Jam mulai<input type="time" name="start_time" value="{{ old('start_time', $shift?->start_time?->format('H:i')) }}" required class="mt-1 w-full rounded-md border-slate-300 text-sm shadow-sm"></label>
        <label class="block text-sm font-semibold">Jam selesai<input type="time" name="end_time" value="{{ old('end_time', $shift?->end_time?->format('H:i')) }}" required class="mt-1 w-full rounded-md border-slate-300 text-sm shadow-sm"></label>
        <label class="block text-sm font-semibold">Toleransi telat<input type="number" min="0" name="late_tolerance_minutes" value="{{ old('late_tolerance_minutes', $shift?->late_tolerance_minutes ?? 15) }}" required class="mt-1 w-full rounded-md border-slate-300 text-sm shadow-sm"></label>
        <label class="block text-sm font-semibold">Toleransi checkout<input type="number" min="0" name="checkout_tolerance_minutes" value="{{ old('checkout_tolerance_minutes', $shift?->checkout_tolerance_minutes ?? 0) }}" required class="mt-1 w-full rounded-md border-slate-300 text-sm shadow-sm"></label>
        <label class="flex items-center gap-2 text-sm font-semibold"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $shift?->is_active ?? true)) class="rounded border-slate-300 text-indigo-600"> Aktif</label>
        <div class="flex justify-end gap-3 sm:col-span-2"><a href="{{ route('admin.shifts.index') }}" class="rounded-md border px-4 py-2 text-sm font-semibold">Batal</a><button class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">Simpan</button></div>
    </form></x-card>
</x-layouts.admin>
