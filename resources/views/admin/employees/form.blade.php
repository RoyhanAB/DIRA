<x-layouts.admin title="Form Karyawan" heading="{{ $employee ? 'Edit Karyawan' : 'Tambah Karyawan' }}">
    <x-page-header title="{{ $employee ? 'Edit Karyawan' : 'Tambah Karyawan' }}" subtitle="Lengkapi akun, penempatan, dan profil agar karyawan bisa menggunakan DIRA dari perangkat mobile.">
        <x-slot:action><x-button :href="route('admin.employees.index')" variant="secondary">Kembali</x-button></x-slot:action>
    </x-page-header>

    <form method="POST" action="{{ $employee ? route('admin.employees.update', $employee) : route('admin.employees.store') }}" class="grid gap-6 xl:grid-cols-3">
        @csrf
        @if ($employee) @method('PUT') @endif
        <x-card class="xl:col-span-2">
            <h2 class="text-lg font-black">Informasi Akun</h2>
            <p class="mt-1 text-sm text-slate-500">Akun ini dipakai karyawan untuk login ke dashboard mobile DIRA.</p>
            <div class="mt-5 grid gap-4 md:grid-cols-2">
                <label class="dira-label">Nama<input name="name" value="{{ old('name', $employee?->user->name) }}" required class="dira-field mt-2"></label>
                <label class="dira-label">Email<input type="email" name="email" value="{{ old('email', $employee?->user->email) }}" required class="dira-field mt-2"></label>
                <label class="dira-label">Password {{ $employee ? '(opsional)' : '' }}<input type="password" name="password" {{ $employee ? '' : 'required' }} class="dira-field mt-2"><span class="mt-2 block text-xs font-medium text-slate-500">{{ $employee ? 'Kosongkan jika tidak ingin mengganti password.' : 'Minimal 8 karakter.' }}</span></label>
                <label class="dira-label">Kode Karyawan<input name="employee_code" value="{{ old('employee_code', $employee?->employee_code) }}" required class="dira-field mt-2"></label>
                <label class="dira-label">Telepon<input name="phone" value="{{ old('phone', $employee?->phone) }}" class="dira-field mt-2"></label>
                <label class="dira-label">Tanggal Bergabung<input type="date" name="join_date" value="{{ old('join_date', $employee?->join_date?->format('Y-m-d')) }}" class="dira-field mt-2"></label>
            </div>
        </x-card>

        <x-card>
            <h2 class="text-lg font-black">Penempatan</h2>
            <p class="mt-1 text-sm text-slate-500">Atur divisi, jabatan, dan shift utama karyawan.</p>
            <div class="mt-5 space-y-4">
                <label class="dira-label">Divisi<select name="department_id" class="dira-field mt-2"><option value="">Pilih divisi</option>@foreach ($departments as $department)<option value="{{ $department->id }}" @selected(old('department_id', $employee?->department_id) == $department->id)>{{ $department->name }}</option>@endforeach</select></label>
                <label class="dira-label">Jabatan<select name="position_id" class="dira-field mt-2"><option value="">Pilih jabatan</option>@foreach ($positions as $position)<option value="{{ $position->id }}" @selected(old('position_id', $employee?->position_id) == $position->id)>{{ $position->name }}</option>@endforeach</select></label>
                <label class="dira-label">Shift<select name="shift_id" class="dira-field mt-2"><option value="">Pilih shift</option>@foreach ($shifts as $shift)<option value="{{ $shift->id }}" @selected(old('shift_id', $employee?->shift_id) == $shift->id)>{{ $shift->name }}</option>@endforeach</select></label>
                <label class="dira-label">Status<select name="status" class="dira-field mt-2"><option value="active" @selected(old('status', $employee?->status ?? 'active') === 'active')>Aktif</option><option value="inactive" @selected(old('status', $employee?->status) === 'inactive')>Nonaktif</option></select></label>
            </div>
        </x-card>

        <x-card class="xl:col-span-3">
            <h2 class="text-lg font-black">Profil Personal</h2>
            <div class="mt-5 grid gap-4 md:grid-cols-3">
                <label class="dira-label">Gender<select name="gender" class="dira-field mt-2"><option value="">Pilih</option><option value="male" @selected(old('gender', $employee?->gender) === 'male')>Laki-laki</option><option value="female" @selected(old('gender', $employee?->gender) === 'female')>Perempuan</option></select></label>
                <label class="dira-label">Tanggal Lahir<input type="date" name="birth_date" value="{{ old('birth_date', $employee?->birth_date?->format('Y-m-d')) }}" class="dira-field mt-2"></label>
                <label class="dira-label md:col-span-3">Alamat<textarea name="address" rows="4" class="dira-field mt-2">{{ old('address', $employee?->address) }}</textarea></label>
            </div>
            <div class="mt-6 flex justify-end gap-3">
                <x-button :href="route('admin.employees.index')" variant="secondary">Batal</x-button>
                <x-button>Simpan Data</x-button>
            </div>
        </x-card>
    </form>
</x-layouts.admin>
