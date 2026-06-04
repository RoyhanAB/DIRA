<x-layouts.admin title="Form Karyawan" heading="{{ $employee ? 'Edit Karyawan' : 'Tambah Karyawan' }}">
    <x-page-header title="{{ $employee ? 'Edit Karyawan' : 'Tambah Karyawan' }}" subtitle="Lengkapi akun, penempatan, dan profil agar karyawan bisa menggunakan DIRA dari perangkat mobile.">
        <x-slot:action><x-button :href="route('admin.employees.index')" variant="secondary">Kembali</x-button></x-slot:action>
    </x-page-header>

    <form method="POST" action="{{ $employee ? route('admin.employees.update', $employee) : route('admin.employees.store') }}" class="grid gap-6 xl:grid-cols-[1.2fr_0.8fr]">
        @csrf
        @if ($employee) @method('PUT') @endif

        <div class="space-y-6">
            <x-card>
                <div class="flex items-start gap-4">
                    <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-indigo-50 text-indigo-700">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm8 9a8 8 0 1 0-16 0"/></svg>
                    </span>
                    <div>
                        <h2 class="text-lg font-black">Informasi Akun</h2>
                        <p class="mt-1 text-sm leading-6 text-slate-500">Akun ini dipakai karyawan untuk login ke dashboard mobile DIRA.</p>
                    </div>
                </div>

                <div class="mt-5 grid gap-4 md:grid-cols-2">
                    <label class="dira-label">Nama
                        <input name="name" value="{{ old('name', $employee?->user->name) }}" required class="dira-field mt-2" placeholder="Nama lengkap">
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </label>
                    <label class="dira-label">Email
                        <input type="email" name="email" value="{{ old('email', $employee?->user->email) }}" required class="dira-field mt-2" placeholder="nama@perusahaan.test">
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </label>
                    <label class="dira-label">Password {{ $employee ? '(opsional)' : '' }}
                        <input type="password" name="password" {{ $employee ? '' : 'required' }} class="dira-field mt-2" placeholder="{{ $employee ? 'Isi hanya jika ingin mengganti' : 'Minimal 8 karakter' }}">
                        <span class="mt-2 block text-xs font-medium text-slate-500">{{ $employee ? 'Kosongkan jika tidak ingin mengganti password.' : 'Minimal 8 karakter.' }}</span>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </label>
                    <label class="dira-label">Kode Karyawan
                        <input name="employee_code" value="{{ old('employee_code', $employee?->employee_code) }}" required class="dira-field mt-2" placeholder="EMP0001">
                        <x-input-error :messages="$errors->get('employee_code')" class="mt-2" />
                    </label>
                    <label class="dira-label">Telepon
                        <input name="phone" value="{{ old('phone', $employee?->phone) }}" class="dira-field mt-2" placeholder="081234567890">
                        <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                    </label>
                    <label class="dira-label">Tanggal Bergabung
                        <input type="date" name="join_date" value="{{ old('join_date', $employee?->join_date?->format('Y-m-d')) }}" class="dira-field mt-2">
                        <x-input-error :messages="$errors->get('join_date')" class="mt-2" />
                    </label>
                </div>
            </x-card>

            <x-card>
                <h2 class="text-lg font-black">Profil Personal</h2>
                <p class="mt-1 text-sm text-slate-500">Data ini membantu admin membaca detail karyawan saat review.</p>
                <div class="mt-5 grid gap-4 md:grid-cols-3">
                    <label class="dira-label">Gender
                        <select name="gender" class="dira-field mt-2">
                            <option value="">Pilih</option>
                            <option value="male" @selected(old('gender', $employee?->gender) === 'male')>Laki-laki</option>
                            <option value="female" @selected(old('gender', $employee?->gender) === 'female')>Perempuan</option>
                        </select>
                        <x-input-error :messages="$errors->get('gender')" class="mt-2" />
                    </label>
                    <label class="dira-label">Tanggal Lahir
                        <input type="date" name="birth_date" value="{{ old('birth_date', $employee?->birth_date?->format('Y-m-d')) }}" class="dira-field mt-2">
                        <x-input-error :messages="$errors->get('birth_date')" class="mt-2" />
                    </label>
                    <label class="dira-label md:col-span-3">Alamat
                        <textarea name="address" rows="4" class="dira-field mt-2" placeholder="Alamat domisili">{{ old('address', $employee?->address) }}</textarea>
                        <x-input-error :messages="$errors->get('address')" class="mt-2" />
                    </label>
                </div>
            </x-card>
        </div>

        <aside class="space-y-6">
            <x-card>
                <div class="flex items-start gap-4">
                    <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-slate-950 text-white">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 6v6l4 2M21 12a9 9 0 1 1-18 0"/></svg>
                    </span>
                    <div>
                        <h2 class="text-lg font-black">Penempatan</h2>
                        <p class="mt-1 text-sm leading-6 text-slate-500">Atur divisi, jabatan, dan shift utama karyawan.</p>
                    </div>
                </div>

                <div class="mt-5 space-y-4">
                    <label class="dira-label">Divisi
                        <select name="department_id" class="dira-field mt-2">
                            <option value="">Pilih divisi</option>
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}" @selected(old('department_id', $employee?->department_id) == $department->id)>{{ $department->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('department_id')" class="mt-2" />
                    </label>
                    <label class="dira-label">Jabatan
                        <select name="position_id" class="dira-field mt-2">
                            <option value="">Pilih jabatan</option>
                            @foreach ($positions as $position)
                                <option value="{{ $position->id }}" @selected(old('position_id', $employee?->position_id) == $position->id)>{{ $position->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('position_id')" class="mt-2" />
                    </label>
                    <label class="dira-label">Shift
                        <select name="shift_id" class="dira-field mt-2">
                            <option value="">Pilih shift</option>
                            @foreach ($shifts as $shift)
                                <option value="{{ $shift->id }}" @selected(old('shift_id', $employee?->shift_id) == $shift->id)>{{ $shift->name }} / {{ $shift->start_time->format('H:i') }} - {{ $shift->end_time->format('H:i') }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('shift_id')" class="mt-2" />
                    </label>
                    <label class="dira-label">Status
                        <select name="status" class="dira-field mt-2">
                            <option value="active" @selected(old('status', $employee?->status ?? 'active') === 'active')>Aktif</option>
                            <option value="inactive" @selected(old('status', $employee?->status) === 'inactive')>Nonaktif</option>
                        </select>
                        <x-input-error :messages="$errors->get('status')" class="mt-2" />
                    </label>
                </div>
            </x-card>

            <x-card class="sticky top-24">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-600">Simpan perubahan</p>
                <h2 class="mt-1 text-lg font-black">Pastikan data login dan shift sudah benar.</h2>
                <p class="mt-2 text-sm leading-6 text-slate-500">Karyawan hanya bisa check-in jika akun aktif dan shift sudah ditetapkan.</p>
                <div class="mt-5 grid gap-3">
                    <x-button class="w-full">Simpan Data</x-button>
                    <x-button :href="route('admin.employees.index')" variant="secondary" class="w-full">Batal</x-button>
                </div>
            </x-card>
        </aside>
    </form>
</x-layouts.admin>
