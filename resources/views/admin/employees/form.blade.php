<x-layouts.admin title="Form Karyawan" heading="{{ $employee ? 'Edit Karyawan' : 'Tambah Karyawan' }}">
    <form method="POST" action="{{ $employee ? route('admin.employees.update', $employee) : route('admin.employees.store') }}" class="grid gap-6 lg:grid-cols-3">
        @csrf
        @if ($employee) @method('PUT') @endif
        <x-card class="lg:col-span-2">
            <h2 class="mb-4 font-bold">Informasi akun</h2>
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="block text-sm font-semibold">Nama
                    <input name="name" value="{{ old('name', $employee?->user->name) }}" required class="mt-1 w-full rounded-md border-slate-300 text-sm shadow-sm">
                </label>
                <label class="block text-sm font-semibold">Email
                    <input type="email" name="email" value="{{ old('email', $employee?->user->email) }}" required class="mt-1 w-full rounded-md border-slate-300 text-sm shadow-sm">
                </label>
                <label class="block text-sm font-semibold">Password {{ $employee ? '(kosongkan jika tidak diubah)' : '' }}
                    <input type="password" name="password" {{ $employee ? '' : 'required' }} class="mt-1 w-full rounded-md border-slate-300 text-sm shadow-sm">
                </label>
                <label class="block text-sm font-semibold">Kode Karyawan
                    <input name="employee_code" value="{{ old('employee_code', $employee?->employee_code) }}" required class="mt-1 w-full rounded-md border-slate-300 text-sm shadow-sm">
                </label>
                <label class="block text-sm font-semibold">Telepon
                    <input name="phone" value="{{ old('phone', $employee?->phone) }}" class="mt-1 w-full rounded-md border-slate-300 text-sm shadow-sm">
                </label>
                <label class="block text-sm font-semibold">Tanggal bergabung
                    <input type="date" name="join_date" value="{{ old('join_date', $employee?->join_date?->format('Y-m-d')) }}" class="mt-1 w-full rounded-md border-slate-300 text-sm shadow-sm">
                </label>
            </div>
        </x-card>

        <x-card>
            <h2 class="mb-4 font-bold">Penempatan</h2>
            <div class="space-y-4">
                <label class="block text-sm font-semibold">Divisi
                    <select name="department_id" class="mt-1 w-full rounded-md border-slate-300 text-sm shadow-sm">
                        <option value="">Pilih divisi</option>
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}" @selected(old('department_id', $employee?->department_id) == $department->id)>{{ $department->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-semibold">Jabatan
                    <select name="position_id" class="mt-1 w-full rounded-md border-slate-300 text-sm shadow-sm">
                        <option value="">Pilih jabatan</option>
                        @foreach ($positions as $position)
                            <option value="{{ $position->id }}" @selected(old('position_id', $employee?->position_id) == $position->id)>{{ $position->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-semibold">Shift
                    <select name="shift_id" class="mt-1 w-full rounded-md border-slate-300 text-sm shadow-sm">
                        <option value="">Pilih shift</option>
                        @foreach ($shifts as $shift)
                            <option value="{{ $shift->id }}" @selected(old('shift_id', $employee?->shift_id) == $shift->id)>{{ $shift->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-semibold">Status
                    <select name="status" class="mt-1 w-full rounded-md border-slate-300 text-sm shadow-sm">
                        <option value="active" @selected(old('status', $employee?->status ?? 'active') === 'active')>Aktif</option>
                        <option value="inactive" @selected(old('status', $employee?->status) === 'inactive')>Nonaktif</option>
                    </select>
                </label>
            </div>
        </x-card>

        <x-card class="lg:col-span-3">
            <div class="grid gap-4 sm:grid-cols-3">
                <label class="block text-sm font-semibold">Gender
                    <select name="gender" class="mt-1 w-full rounded-md border-slate-300 text-sm shadow-sm">
                        <option value="">Pilih</option>
                        <option value="male" @selected(old('gender', $employee?->gender) === 'male')>Laki-laki</option>
                        <option value="female" @selected(old('gender', $employee?->gender) === 'female')>Perempuan</option>
                    </select>
                </label>
                <label class="block text-sm font-semibold">Tanggal lahir
                    <input type="date" name="birth_date" value="{{ old('birth_date', $employee?->birth_date?->format('Y-m-d')) }}" class="mt-1 w-full rounded-md border-slate-300 text-sm shadow-sm">
                </label>
                <label class="block text-sm font-semibold sm:col-span-3">Alamat
                    <textarea name="address" rows="3" class="mt-1 w-full rounded-md border-slate-300 text-sm shadow-sm">{{ old('address', $employee?->address) }}</textarea>
                </label>
            </div>
            <div class="mt-5 flex justify-end gap-3">
                <a href="{{ route('admin.employees.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold">Batal</a>
                <button class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">Simpan</button>
            </div>
        </x-card>
    </form>
</x-layouts.admin>
