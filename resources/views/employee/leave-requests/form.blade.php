<x-layouts.employee title="Ajukan Izin">
    <x-card>
        <h1 class="text-xl font-black">Ajukan Izin/Sakit/Cuti</h1>
        <form method="POST" action="{{ route('employee.leave-requests.store') }}" enctype="multipart/form-data" class="mt-4 space-y-4">@csrf
            <label class="block text-sm font-semibold">Tipe<select name="type" required class="mt-1 w-full rounded-md border-slate-300 text-sm shadow-sm"><option value="permission">Izin</option><option value="sick">Sakit</option><option value="leave">Cuti</option></select></label>
            <div class="grid grid-cols-2 gap-3"><label class="block text-sm font-semibold">Mulai<input type="date" name="start_date" required class="mt-1 w-full rounded-md border-slate-300 text-sm shadow-sm"></label><label class="block text-sm font-semibold">Selesai<input type="date" name="end_date" required class="mt-1 w-full rounded-md border-slate-300 text-sm shadow-sm"></label></div>
            <label class="block text-sm font-semibold">Alasan<textarea name="reason" rows="4" required class="mt-1 w-full rounded-md border-slate-300 text-sm shadow-sm"></textarea></label>
            <label class="block text-sm font-semibold">Lampiran opsional<input type="file" name="attachment" accept=".jpg,.jpeg,.png,.pdf" class="mt-1 w-full rounded-md border border-slate-300 bg-white text-sm"></label>
            <div class="flex justify-end gap-3"><a href="{{ route('employee.leave-requests.index') }}" class="rounded-md border px-4 py-2 text-sm font-semibold">Batal</a><button class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">Kirim</button></div>
        </form>
    </x-card>
</x-layouts.employee>
