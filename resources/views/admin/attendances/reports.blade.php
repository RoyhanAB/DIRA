<x-layouts.admin title="Laporan Absensi" heading="Laporan Absensi">
    <x-page-header title="Laporan Absensi" subtitle="Filter data kehadiran, baca ringkasan, lalu ekspor laporan DIRA ke Excel atau PDF.">
        <x-slot:action>
            <div class="flex flex-wrap gap-2">
                <x-button :href="route('admin.attendances.export-excel', request()->query())" variant="success">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3v12m0 0 4-4m-4 4-4-4M4 21h16"/></svg>
                    Excel
                </x-button>
                <x-button :href="route('admin.attendances.export-pdf', request()->query())" variant="danger">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 20V4h8l4 4v12H6Zm8-16v5h5"/></svg>
                    PDF
                </x-button>
            </div>
        </x-slot:action>
    </x-page-header>

    <div class="mb-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
        @foreach ([
            ['Total hadir', $summary['present'], 'present'],
            ['Terlambat', $summary['late'], 'late'],
            ['Izin', $summary['leave'], 'permission'],
            ['Tidak hadir', $summary['absent'], 'absent'],
            ['Luar radius', $summary['outside_radius'], 'outside_radius'],
        ] as [$label, $value, $status])
            <div class="rounded-3xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-200/70">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm font-bold text-slate-500">{{ $label }}</p>
                        <p class="mt-3 text-3xl font-black text-slate-950">{{ $value }}</p>
                    </div>
                    <x-status-badge :status="$status" />
                </div>
            </div>
        @endforeach
    </div>

    <x-card class="mb-5">
        <form method="GET" class="grid gap-3 md:grid-cols-3 xl:grid-cols-7">
            <label class="dira-label">Mulai<input type="date" name="start_date" value="{{ request('start_date') }}" class="dira-field mt-2"></label>
            <label class="dira-label">Selesai<input type="date" name="end_date" value="{{ request('end_date') }}" class="dira-field mt-2"></label>
            <label class="dira-label">Karyawan<select name="user_id" class="dira-field mt-2"><option value="">Semua</option>@foreach($employees as $employee)<option value="{{ $employee->id }}" @selected(request('user_id') == $employee->id)>{{ $employee->name }}</option>@endforeach</select></label>
            <label class="dira-label">Divisi<select name="department_id" class="dira-field mt-2"><option value="">Semua</option>@foreach($departments as $department)<option value="{{ $department->id }}" @selected(request('department_id') == $department->id)>{{ $department->name }}</option>@endforeach</select></label>
            <label class="dira-label">Status<select name="status" class="dira-field mt-2"><option value="">Semua</option>@foreach(['present','late','absent','permission','sick','leave','pending_review'] as $status)<option value="{{ $status }}" @selected(request('status') === $status)>{{ str($status)->replace('_',' ')->title() }}</option>@endforeach</select></label>
            <label class="dira-label">Lokasi<select name="location_status" class="dira-field mt-2"><option value="">Semua</option>@foreach(['valid','outside_radius'] as $status)<option value="{{ $status }}" @selected(request('location_status') === $status || (request('status') === 'outside_radius' && $status === 'outside_radius'))>{{ str($status)->replace('_',' ')->title() }}</option>@endforeach</select></label>
            <div class="flex items-end gap-2">
                <x-button variant="dark" class="w-full">Filter</x-button>
                @if(request()->query())
                    <x-button :href="route('admin.attendances.reports')" variant="secondary">Reset</x-button>
                @endif
            </div>
        </form>
    </x-card>

    <x-table-wrapper>
        <table class="dira-table">
            <thead><tr><th>Nama</th><th>Tanggal</th><th>Shift</th><th>Masuk</th><th>Keluar</th><th>Status</th><th>Lokasi</th><th>Jarak</th><th>Total</th><th>Keterangan</th></tr></thead>
            <tbody>
                @forelse($attendances as $attendance)
                    <tr>
                        <td><div class="flex items-center gap-3"><x-avatar-initials :name="$attendance->user->name" size="sm" /><div><p class="font-black text-slate-950">{{ $attendance->user->name }}</p><p class="text-xs text-slate-500">{{ $attendance->user->employee?->department?->name ?? 'Tanpa divisi' }}</p></div></div></td>
                        <td>{{ $attendance->attendance_date->format('d M Y') }}</td>
                        <td>{{ $attendance->shift?->name ?? '-' }}</td>
                        <td>{{ $attendance->check_in_time?->format('H:i') ?? '-' }}</td>
                        <td>{{ $attendance->check_out_time?->format('H:i') ?? '-' }}</td>
                        <td><x-status-badge :status="$attendance->status" /></td>
                        <td><x-status-badge :status="$attendance->location_status" /></td>
                        <td>{{ $attendance->check_in_distance !== null ? $attendance->check_in_distance.' m' : '-' }}</td>
                        <td>{{ $attendance->total_work_minutes ? floor($attendance->total_work_minutes / 60).'j '.($attendance->total_work_minutes % 60).'m' : '-' }}</td>
                        <td><span class="block max-w-xs truncate text-slate-600">{{ $attendance->admin_note ?: '-' }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="10"><x-empty-state title="Belum ada data laporan untuk filter ini." description="Ubah rentang tanggal atau filter untuk melihat data laporan DIRA." /></td></tr>
                @endforelse
            </tbody>
        </table>
    </x-table-wrapper>
    <div class="mt-5">{{ $attendances->links() }}</div>
</x-layouts.admin>
