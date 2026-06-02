<x-layouts.admin title="Absensi Hari Ini" heading="Absensi Hari Ini">
    <x-page-header title="Monitoring Absensi" subtitle="Pantau status hadir, terlambat, izin, lokasi, dan bukti selfie karyawan dalam satu tampilan DIRA." />

    <div class="mb-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([['Hadir', $summary['present'], 'present'], ['Terlambat', $summary['late'], 'late'], ['Izin/Cuti/Sakit', $summary['leave'], 'permission'], ['Belum Check-in', $summary['absent'], 'absent']] as [$label, $value, $status])
            <x-card>
                <p class="text-sm font-bold text-slate-500">{{ $label }}</p>
                <div class="mt-3 flex items-end justify-between">
                    <p class="text-3xl font-black">{{ $value }}</p>
                    <x-status-badge :status="$status" />
                </div>
            </x-card>
        @endforeach
    </div>

    <x-card class="mb-5">
        <form method="GET" class="grid gap-3 md:grid-cols-4">
            <label class="dira-label">Tanggal
                <input type="date" name="date" value="{{ $date }}" class="dira-field mt-2">
            </label>
            <label class="dira-label">Divisi
                <select name="department_id" class="dira-field mt-2">
                    <option value="">Semua divisi</option>
                    @foreach($departments as $department)
                        <option value="{{ $department->id }}" @selected(request('department_id') == $department->id)>{{ $department->name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="dira-label">Status
                <select name="status" class="dira-field mt-2">
                    <option value="">Semua status</option>
                    @foreach(['present','late','absent','permission','sick','leave','pending_review'] as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ str($status)->replace('_',' ')->title() }}</option>
                    @endforeach
                </select>
            </label>
            <div class="flex items-end"><x-button variant="dark" class="w-full">Terapkan Filter</x-button></div>
        </form>
    </x-card>

    <div class="grid gap-4 lg:hidden">
        @foreach ($employees as $employee)
            @php($attendance = $attendances->get($employee->user_id))
            <x-card>
                <div class="flex items-start gap-3">
                    <x-avatar-initials :name="$employee->user->name" size="md" />
                    <div class="min-w-0 flex-1">
                        <div class="flex items-start justify-between gap-3">
                            <div><p class="font-black">{{ $employee->user->name }}</p><p class="text-sm text-slate-500">{{ $employee->department?->name ?? '-' }} / {{ $employee->shift?->name ?? '-' }}</p></div>
                            <x-status-badge :status="$attendance?->status ?? 'absent'" />
                        </div>
                        <div class="mt-4 grid grid-cols-2 gap-2 text-sm">
                            <div class="rounded-2xl bg-slate-50 p-3"><p class="text-xs font-bold text-slate-500">Masuk</p><p class="font-black">{{ $attendance?->check_in_time?->format('H:i') ?? '-' }}</p></div>
                            <div class="rounded-2xl bg-slate-50 p-3"><p class="text-xs font-bold text-slate-500">Keluar</p><p class="font-black">{{ $attendance?->check_out_time?->format('H:i') ?? '-' }}</p></div>
                        </div>
                        <div class="mt-3 flex items-center justify-between">
                            <x-status-badge :status="$attendance?->location_status ?? '-'" />
                            @if($attendance)<a href="{{ route('admin.attendances.show', $attendance) }}" class="font-bold text-indigo-700">Detail</a>@endif
                        </div>
                    </div>
                </div>
            </x-card>
        @endforeach
    </div>

    <div class="hidden lg:block">
        <x-table-wrapper>
            <table class="dira-table">
                <thead><tr><th>Nama</th><th>Divisi</th><th>Shift</th><th>Jam Masuk</th><th>Jam Keluar</th><th>Status</th><th>Lokasi</th><th>Jarak</th><th>Foto</th><th>Detail</th></tr></thead>
                <tbody>
                    @forelse ($employees as $employee)
                        @php($attendance = $attendances->get($employee->user_id))
                        <tr>
                            <td><div class="flex items-center gap-3"><x-avatar-initials :name="$employee->user->name" size="sm" /><span class="font-black">{{ $employee->user->name }}</span></div></td>
                            <td>{{ $employee->department?->name ?? '-' }}</td>
                            <td>{{ $employee->shift?->name ?? '-' }}</td>
                            <td>{{ $attendance?->check_in_time?->format('H:i') ?? '-' }}</td>
                            <td>{{ $attendance?->check_out_time?->format('H:i') ?? '-' }}</td>
                            <td><x-status-badge :status="$attendance?->status ?? 'absent'" /></td>
                            <td><x-status-badge :status="$attendance?->location_status ?? '-'" /></td>
                            <td>{{ $attendance?->check_in_distance ? $attendance->check_in_distance.' m' : '-' }}</td>
                            <td>@if($attendance?->check_in_photo)<a class="font-bold text-indigo-700" target="_blank" href="{{ Storage::url($attendance->check_in_photo) }}">Preview</a>@else - @endif</td>
                            <td>@if($attendance)<a class="font-bold text-indigo-700" href="{{ route('admin.attendances.show', $attendance) }}">Detail</a>@else - @endif</td>
                        </tr>
                    @empty
                        <tr><td colspan="10"><x-empty-state title="Belum ada data absensi." description="Data absensi untuk filter ini belum tersedia di DIRA." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </x-table-wrapper>
    </div>
</x-layouts.admin>
