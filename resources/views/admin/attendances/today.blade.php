<x-layouts.admin title="Absensi Hari Ini" heading="Absensi Hari Ini">
    @php
        $resolved = $summary['present'] + $summary['late'] + $summary['leave'];
        $coverage = $summary['total'] > 0 ? round(($resolved / $summary['total']) * 100) : 0;
    @endphp

    <x-page-header title="Monitoring Absensi" subtitle="Pantau status hadir, terlambat, izin, lokasi, dan bukti selfie karyawan dalam satu tampilan DIRA.">
        <x-slot:action>
            <x-button :href="route('admin.attendances.reports', ['start_date' => $date, 'end_date' => $date])" variant="secondary">Buka Laporan</x-button>
        </x-slot:action>
    </x-page-header>

    <section class="mb-5 rounded-3xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-200/70">
        <div class="grid gap-5 lg:grid-cols-[0.8fr_1.2fr]">
            <div class="rounded-3xl bg-slate-950 p-5 text-white">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-indigo-200">Coverage</p>
                <div class="mt-4 flex items-end justify-between">
                    <div>
                        <p class="text-5xl font-black">{{ $coverage }}%</p>
                        <p class="mt-2 text-sm font-semibold text-slate-300">{{ $resolved }} dari {{ $summary['total'] }} karyawan sudah terklasifikasi</p>
                    </div>
                    <span class="rounded-full bg-white/10 px-3 py-1 text-xs font-black text-white">{{ $date }}</span>
                </div>
            </div>

            <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-5">
                @foreach ([
                    ['Hadir', $summary['present'], 'present'],
                    ['Terlambat', $summary['late'], 'late'],
                    ['Izin/Cuti/Sakit', $summary['leave'], 'permission'],
                    ['Review Lokasi', $summary['pending_review'], 'pending_review'],
                    ['Belum Check-in', $summary['absent'], 'absent'],
                ] as [$label, $value, $status])
                    <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-sm font-bold text-slate-500">{{ $label }}</p>
                            <x-status-badge :status="$status" />
                        </div>
                        <p class="mt-4 text-3xl font-black text-slate-950">{{ $value }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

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
            <div class="flex items-end gap-2">
                <x-button variant="dark" class="w-full">Terapkan</x-button>
                @if(request()->hasAny(['date', 'department_id', 'status']))
                    <x-button :href="route('admin.attendances.today')" variant="secondary">Reset</x-button>
                @endif
            </div>
        </form>
    </x-card>

    <div class="grid gap-4 lg:hidden">
        @forelse ($employees as $employee)
            @php($attendance = $attendances->get($employee->user_id))
            <x-card>
                <div class="flex items-start gap-3">
                    <x-avatar-initials :name="$employee->user->name" size="md" />
                    <div class="min-w-0 flex-1">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0"><p class="truncate font-black">{{ $employee->user->name }}</p><p class="truncate text-sm text-slate-500">{{ $employee->department?->name ?? '-' }} / {{ $employee->shift?->name ?? '-' }}</p></div>
                            <x-status-badge :status="$attendance?->status ?? 'absent'" />
                        </div>
                        <div class="mt-4 grid grid-cols-2 gap-2 text-sm">
                            <div class="rounded-2xl bg-slate-50 p-3"><p class="text-xs font-bold text-slate-500">Masuk</p><p class="mt-1 font-black">{{ $attendance?->check_in_time?->format('H:i') ?? '-' }}</p></div>
                            <div class="rounded-2xl bg-slate-50 p-3"><p class="text-xs font-bold text-slate-500">Keluar</p><p class="mt-1 font-black">{{ $attendance?->check_out_time?->format('H:i') ?? '-' }}</p></div>
                        </div>
                        <div class="mt-3 flex items-center justify-between gap-3">
                            <x-status-badge :status="$attendance?->location_status ?? '-'" />
                            @if($attendance)<a href="{{ route('admin.attendances.show', $attendance) }}" class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-black text-indigo-700">Detail</a>@endif
                        </div>
                    </div>
                </div>
            </x-card>
        @empty
            <x-empty-state title="Tidak ada karyawan untuk filter ini." description="Ubah tanggal, divisi, atau status untuk melihat data monitoring." />
        @endforelse
    </div>

    <div class="hidden lg:block">
        <x-table-wrapper>
            <table class="dira-table">
                <thead><tr><th>Nama</th><th>Divisi</th><th>Shift</th><th>Jam Masuk</th><th>Jam Keluar</th><th>Status</th><th>Lokasi</th><th>Jarak</th><th>Foto</th><th class="text-right">Aksi</th></tr></thead>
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
                            <td>{{ $attendance?->check_in_distance !== null ? $attendance->check_in_distance.' m' : '-' }}</td>
                            <td>@if($attendance?->check_in_photo)<a class="font-bold text-indigo-700" target="_blank" href="{{ Storage::url($attendance->check_in_photo) }}">Preview</a>@else - @endif</td>
                            <td class="text-right">@if($attendance)<a class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-black text-indigo-700" href="{{ route('admin.attendances.show', $attendance) }}">Detail</a>@else <span class="text-slate-400">-</span> @endif</td>
                        </tr>
                    @empty
                        <tr><td colspan="10"><x-empty-state title="Belum ada data absensi." description="Data absensi untuk filter ini belum tersedia di DIRA." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </x-table-wrapper>
    </div>
</x-layouts.admin>
