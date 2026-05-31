<x-layouts.admin title="Laporan Absensi" heading="Laporan Absensi">
    <x-card class="mb-5">
        <form method="GET" class="grid gap-3 md:grid-cols-6">
            <input type="date" name="start_date" value="{{ request('start_date') }}" class="rounded-md border-slate-300 text-sm shadow-sm">
            <input type="date" name="end_date" value="{{ request('end_date') }}" class="rounded-md border-slate-300 text-sm shadow-sm">
            <select name="user_id" class="rounded-md border-slate-300 text-sm shadow-sm"><option value="">Semua karyawan</option>@foreach($employees as $employee)<option value="{{ $employee->id }}" @selected(request('user_id') == $employee->id)>{{ $employee->name }}</option>@endforeach</select>
            <select name="department_id" class="rounded-md border-slate-300 text-sm shadow-sm"><option value="">Semua divisi</option>@foreach($departments as $department)<option value="{{ $department->id }}" @selected(request('department_id') == $department->id)>{{ $department->name }}</option>@endforeach</select>
            <select name="status" class="rounded-md border-slate-300 text-sm shadow-sm"><option value="">Semua status</option>@foreach(['present','late','absent','permission','sick','leave','pending_review','outside_radius'] as $status)<option value="{{ $status }}" @selected(request('status') === $status)>{{ str($status)->replace('_',' ')->title() }}</option>@endforeach</select>
            <button class="rounded-md bg-slate-950 px-4 py-2 text-sm font-semibold text-white">Filter</button>
        </form>
        <div class="mt-4 flex flex-wrap gap-2">
            <a href="{{ route('admin.attendances.export-excel', request()->query()) }}" class="rounded-md bg-emerald-600 px-4 py-2 text-sm font-semibold text-white">Export Excel</a>
            <a href="{{ route('admin.attendances.export-pdf', request()->query()) }}" class="rounded-md bg-red-600 px-4 py-2 text-sm font-semibold text-white">Export PDF</a>
        </div>
    </x-card>

    <x-card>
        <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-3 py-3">Nama</th><th class="px-3 py-3">Tanggal</th><th class="px-3 py-3">Shift</th><th class="px-3 py-3">Masuk</th><th class="px-3 py-3">Keluar</th><th class="px-3 py-3">Status</th><th class="px-3 py-3">Lokasi</th><th class="px-3 py-3">Jarak</th><th class="px-3 py-3">Total</th><th class="px-3 py-3">Keterangan</th></tr></thead>
            <tbody class="divide-y divide-slate-100">@forelse($attendances as $attendance)<tr><td class="px-3 py-3 font-bold">{{ $attendance->user->name }}</td><td class="px-3 py-3">{{ $attendance->attendance_date->format('d M Y') }}</td><td class="px-3 py-3">{{ $attendance->shift?->name ?? '-' }}</td><td class="px-3 py-3">{{ $attendance->check_in_time?->format('H:i') ?? '-' }}</td><td class="px-3 py-3">{{ $attendance->check_out_time?->format('H:i') ?? '-' }}</td><td class="px-3 py-3"><x-status-badge :status="$attendance->status" /></td><td class="px-3 py-3"><x-status-badge :status="$attendance->location_status" /></td><td class="px-3 py-3">{{ $attendance->check_in_distance ? $attendance->check_in_distance.' m' : '-' }}</td><td class="px-3 py-3">{{ $attendance->total_work_minutes ? floor($attendance->total_work_minutes / 60).'j '.($attendance->total_work_minutes % 60).'m' : '-' }}</td><td class="px-3 py-3">{{ $attendance->admin_note ?: '-' }}</td></tr>@empty<tr><td colspan="10" class="px-3 py-6"><x-empty-state title="Data laporan belum tersedia" /></td></tr>@endforelse</tbody>
        </table></div><div class="mt-4">{{ $attendances->links() }}</div>
    </x-card>
</x-layouts.admin>
