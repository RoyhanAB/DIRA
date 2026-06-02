<x-layouts.admin title="Karyawan" heading="Data Karyawan">
    <x-page-header title="Data Karyawan" subtitle="Kelola profil, penempatan, shift, dan status karyawan yang menggunakan DIRA.">
        <x-slot:action>
            <x-button :href="route('admin.employees.create')">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
                Tambah Karyawan
            </x-button>
        </x-slot:action>
    </x-page-header>

    <x-card class="mb-5">
        <form class="grid gap-3 lg:grid-cols-[1.5fr_1fr_1fr_1fr_auto]" method="GET">
            <div class="relative">
                <svg class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m21 21-4.3-4.3M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15Z"/></svg>
                <input name="search" value="{{ request('search') }}" placeholder="Cari nama, email, atau kode" class="dira-field pl-11">
            </div>
            <select name="department_id" class="dira-field">
                <option value="">Semua divisi</option>
                @foreach ($departments as $department)
                    <option value="{{ $department->id }}" @selected(request('department_id') == $department->id)>{{ $department->name }}</option>
                @endforeach
            </select>
            <select name="position_id" class="dira-field">
                <option value="">Semua jabatan</option>
                @foreach ($positions as $position)
                    <option value="{{ $position->id }}" @selected(request('position_id') == $position->id)>{{ $position->name }}</option>
                @endforeach
            </select>
            <select name="status" class="dira-field">
                <option value="">Semua status</option>
                <option value="active" @selected(request('status') === 'active')>Aktif</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
            </select>
            <x-button variant="dark">Filter</x-button>
        </form>
    </x-card>

    <div class="grid gap-4 md:hidden">
        @forelse ($employees as $employee)
            <x-card>
                <div class="flex items-start gap-3">
                    <x-avatar-initials :name="$employee->user->name" size="md" />
                    <div class="min-w-0 flex-1">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="truncate font-black text-slate-950">{{ $employee->user->name }}</p>
                                <p class="truncate text-sm text-slate-500">{{ $employee->user->email }}</p>
                            </div>
                            <x-status-badge :status="$employee->status" />
                        </div>
                        <div class="mt-4 grid grid-cols-2 gap-2 text-sm">
                            <div class="rounded-2xl bg-slate-50 p-3"><p class="text-xs font-bold text-slate-500">Divisi</p><p class="font-bold">{{ $employee->department?->name ?? '-' }}</p></div>
                            <div class="rounded-2xl bg-slate-50 p-3"><p class="text-xs font-bold text-slate-500">Shift</p><p class="font-bold">{{ $employee->shift?->name ?? '-' }}</p></div>
                        </div>
                        <div class="mt-4 flex flex-wrap gap-2">
                            <x-button :href="route('admin.employees.show', $employee)" variant="secondary">Detail</x-button>
                            <x-button :href="route('admin.employees.edit', $employee)" variant="secondary">Edit</x-button>
                        </div>
                    </div>
                </div>
            </x-card>
        @empty
            <x-empty-state title="Belum ada data karyawan." description="Tambahkan karyawan pertama untuk mulai menggunakan DIRA." />
        @endforelse
    </div>

    <div class="hidden md:block">
        <x-table-wrapper>
            <table class="dira-table">
                <thead>
                    <tr>
                        <th>Karyawan</th>
                        <th>Divisi</th>
                        <th>Jabatan</th>
                        <th>Shift</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($employees as $employee)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <x-avatar-initials :name="$employee->user->name" size="sm" />
                                    <div>
                                        <p class="font-black text-slate-950">{{ $employee->user->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $employee->employee_code }} / {{ $employee->user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $employee->department?->name ?? '-' }}</td>
                            <td>{{ $employee->position?->name ?? '-' }}</td>
                            <td>{{ $employee->shift?->name ?? '-' }}</td>
                            <td><x-status-badge :status="$employee->status" /></td>
                            <td>
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.employees.show', $employee) }}" class="font-bold text-indigo-700">Detail</a>
                                    <a href="{{ route('admin.employees.edit', $employee) }}" class="font-bold text-slate-700">Edit</a>
                                    <form method="POST" action="{{ route('admin.employees.reset-password', $employee) }}">@csrf<button class="font-bold text-amber-700">Reset</button></form>
                                    <form method="POST" action="{{ route('admin.employees.destroy', $employee) }}">@csrf @method('DELETE')<button class="font-bold text-rose-700">Nonaktif</button></form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><x-empty-state title="Belum ada data karyawan." description="Tambahkan karyawan pertama untuk mulai menggunakan DIRA." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </x-table-wrapper>
    </div>
    <div class="mt-5">{{ $employees->links() }}</div>
</x-layouts.admin>
