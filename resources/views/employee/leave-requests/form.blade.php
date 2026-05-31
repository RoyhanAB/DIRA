<x-layouts.employee title="Ajukan Izin DIRA">
    <section class="pt-2 text-white">
        <p class="text-sm font-semibold text-indigo-100">Pengajuan DIRA</p>
        <h1 class="mt-1 text-3xl font-black tracking-tight">Ajukan izin/cuti</h1>
        <p class="mt-2 text-sm text-slate-300">Isi tanggal, alasan, dan lampiran jika diperlukan.</p>
    </section>

    <x-card class="mt-6">
        <form method="POST" action="{{ route('employee.leave-requests.store') }}" enctype="multipart/form-data" class="space-y-5">@csrf
            <label class="dira-label">Tipe pengajuan
                <select name="type" required class="dira-field mt-2">
                    <option value="permission">Izin</option>
                    <option value="sick">Sakit</option>
                    <option value="leave">Cuti</option>
                </select>
            </label>
            <div class="grid grid-cols-2 gap-3">
                <label class="dira-label">Mulai<input type="date" name="start_date" required class="dira-field mt-2"></label>
                <label class="dira-label">Selesai<input type="date" name="end_date" required class="dira-field mt-2"></label>
            </div>
            <label class="dira-label">Alasan<textarea name="reason" rows="4" required class="dira-field mt-2" placeholder="Tulis alasan pengajuan dengan singkat dan jelas."></textarea></label>
            <label class="dira-label">Lampiran opsional
                <input type="file" name="attachment" accept=".jpg,.jpeg,.png,.pdf" class="mt-2 w-full rounded-2xl border border-dashed border-indigo-200 bg-indigo-50/40 p-4 text-sm">
                <span class="mt-2 block text-xs font-medium text-slate-500">Format JPG, PNG, atau PDF maksimal 4MB.</span>
            </label>
            <div class="flex justify-end gap-3"><x-button :href="route('employee.leave-requests.index')" variant="secondary">Batal</x-button><x-button>Kirim Pengajuan</x-button></div>
        </form>
    </x-card>
</x-layouts.employee>
