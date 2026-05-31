<x-layouts.admin title="Karyawan" heading="Data Karyawan">
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form class="grid flex-1 gap-3 sm:grid-cols-4" method="GET">
            <input name="search" value="{{ request('search') }}" placeholder="Cari nama, email, kode" class="rounded-md border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <select name="department_id" class="rounded-md border-slate-300 text-sm shadow-sm">
                <option value="">Semua divisi</option>
                @foreach ($departments as $department)
                    <option value="{{ $department->id }}" @selected(request('department_id') == $department->id)>{{ $department->name }}</option>
                @endforeach
            </select>
            <select name="status" class="rounded-md border-slate-300 text-sm shadow-sm">
                <option value="">Semua status</option>
                <option value="active" @selected(request('status') === 'active')>Aktif</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
            </select>
            <button class="rounded-md bg-slate-950 px-4 py-2 text-sm font-semibold text-white">Filter</button>
        </form>
        <a href="{{ route('admin.employees.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">Tambah Karyawan</a>
    </div>

    <x-card>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-3 py-3">Karyawan</th>
                        <th class="px-3 py-3">Divisi</th>
                        <th class="px-3 py-3">Jabatan</th>
                        <th class="px-3 py-3">Shift</th>
                        <th class="px-3 py-3">Status</th>
                        <th class="px-3 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($employees as $employee)
                        <tr>
                            <td class="px-3 py-3">
                                <p class="font-bold">{{ $employee->user->name }}</p>
                                <p class="text-xs text-slate-500">{{ $employee->employee_code }} · {{ $employee->user->email }}</p>
                            </td>
                            <td class="px-3 py-3">{{ $employee->department?->name ?? '-' }}</td>
                            <td class="px-3 py-3">{{ $employee->position?->name ?? '-' }}</td>
                            <td class="px-3 py-3">{{ $employee->shift?->name ?? '-' }}</td>
                            <td class="px-3 py-3"><x-status-badge :status="$employee->status" /></td>
                            <td class="px-3 py-3">
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('admin.employees.show', $employee) }}" class="text-sm font-semibold text-indigo-700">Detail</a>
                                    <a href="{{ route('admin.employees.edit', $employee) }}" class="text-sm font-semibold text-slate-700">Edit</a>
                                    <form method="POST" action="{{ route('admin.employees.reset-password', $employee) }}">@csrf<button class="text-sm font-semibold text-amber-700">Reset</button></form>
                                    <form method="POST" action="{{ route('admin.employees.destroy', $employee) }}">@csrf @method('DELETE')<button class="text-sm font-semibold text-red-700">Nonaktif</button></form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-3 py-6"><x-empty-state title="Karyawan belum tersedia" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $employees->links() }}</div>
    </x-card>
</x-layouts.admin>
