<x-layouts.employee title="Ajukan Izin DIRA">
    <section class="pt-2 text-white">
        <p class="text-sm font-semibold text-indigo-100">Pengajuan DIRA</p>
        <h1 class="mt-1 text-3xl font-black tracking-tight">Ajukan izin/cuti</h1>
        <p class="mt-2 text-sm text-slate-300">Isi tanggal, alasan, dan lampiran jika diperlukan.</p>
    </section>

    <x-card class="mt-6">
        <div class="mb-5 rounded-3xl bg-slate-950 p-4 text-white">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-indigo-200">Approval flow</p>
            <h2 class="mt-2 text-xl font-black">Pengajuan akan dikirim ke admin.</h2>
            <p class="mt-1 text-sm leading-6 text-slate-300">Setelah disetujui, data izin/cuti otomatis masuk ke laporan absensi.</p>
        </div>

        <form method="POST" action="{{ route('employee.leave-requests.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <label class="dira-label">Tipe pengajuan
                <select name="type" required class="dira-field mt-2">
                    <option value="permission" @selected(old('type') === 'permission')>Izin</option>
                    <option value="sick" @selected(old('type') === 'sick')>Sakit</option>
                    <option value="leave" @selected(old('type') === 'leave')>Cuti</option>
                </select>
                <x-input-error :messages="$errors->get('type')" class="mt-2" />
            </label>

            <div class="grid grid-cols-2 gap-3">
                <label class="dira-label">Mulai
                    <input type="date" name="start_date" value="{{ old('start_date', now()->format('Y-m-d')) }}" min="{{ now()->subMonth()->format('Y-m-d') }}" required class="dira-field mt-2">
                    <x-input-error :messages="$errors->get('start_date')" class="mt-2" />
                </label>
                <label class="dira-label">Selesai
                    <input type="date" name="end_date" value="{{ old('end_date', now()->format('Y-m-d')) }}" min="{{ now()->subMonth()->format('Y-m-d') }}" required class="dira-field mt-2">
                    <x-input-error :messages="$errors->get('end_date')" class="mt-2" />
                </label>
            </div>

            <label class="dira-label">Alasan
                <textarea name="reason" rows="4" required class="dira-field mt-2" placeholder="Tulis alasan pengajuan dengan singkat dan jelas.">{{ old('reason') }}</textarea>
                <x-input-error :messages="$errors->get('reason')" class="mt-2" />
            </label>

            <label class="dira-label">Lampiran opsional
                <div class="mt-2 rounded-3xl border-2 border-dashed border-indigo-200 bg-indigo-50/40 p-5">
                    <input type="file" name="attachment" accept=".jpg,.jpeg,.png,.pdf" class="w-full text-sm font-semibold text-slate-600 file:mr-4 file:rounded-2xl file:border-0 file:bg-white file:px-4 file:py-2 file:text-sm file:font-black file:text-indigo-700">
                    <span class="mt-3 block text-xs font-medium text-slate-500">Format JPG, PNG, atau PDF maksimal 4MB.</span>
                </div>
                <x-input-error :messages="$errors->get('attachment')" class="mt-2" />
            </label>

            <div class="sticky bottom-24 z-20 rounded-3xl border border-white/80 bg-white/95 p-3 shadow-2xl shadow-slate-900/10 backdrop-blur">
                <div class="grid grid-cols-2 gap-3">
                    <x-button :href="route('employee.leave-requests.index')" variant="secondary" class="w-full">Batal</x-button>
                    <x-button class="w-full">Kirim Pengajuan</x-button>
                </div>
            </div>
        </form>
    </x-card>
</x-layouts.employee>
