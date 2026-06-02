<x-layouts.employee title="DIRA Karyawan">
    @php
        $shift = $user->employee?->shift;
        $dailyStatus = ! $todayAttendance
            ? 'Belum Check-in'
            : ($todayAttendance->check_out_time ? 'Sudah Check-out' : ($todayAttendance->status === 'late' ? 'Terlambat' : 'Sudah Check-in'));
        $canAct = ! $todayAttendance || ! $todayAttendance->check_out_time;
        $actionLabel = ! $todayAttendance ? 'Check-in Sekarang' : 'Check-out Sekarang';
    @endphp

    <section class="pt-2 text-white">
        <p class="text-sm font-semibold text-indigo-100">Halo, {{ str($user->name)->before(' ') }}</p>
        <h1 class="mt-1 text-3xl font-black tracking-tight">Siap mulai hari kerja?</h1>
        <p class="mt-2 text-sm text-slate-300">DIRA siap memvalidasi lokasi dan mencatat kehadiran Anda hari ini.</p>
    </section>

    <section class="mt-6 overflow-hidden rounded-[2rem] bg-white shadow-2xl shadow-slate-900/10">
        <div class="bg-gradient-to-br from-indigo-600 via-blue-600 to-sky-500 p-5 text-white">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold text-indigo-100">{{ now()->translatedFormat('l, d F Y') }}</p>
                    <h2 class="mt-2 text-2xl font-black">{{ $dailyStatus }}</h2>
                    <p class="mt-1 text-sm text-indigo-100">{{ $shift?->name ?? 'Shift belum diatur' }} / {{ $shift ? $shift->start_time->format('H:i').' - '.$shift->end_time->format('H:i') : 'Hubungi admin' }}</p>
                </div>
                <div class="grid h-14 w-14 place-items-center rounded-3xl bg-white/15">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 12l2 2 4-5"/><path d="M12 21s7-4.5 7-11a7 7 0 1 0-14 0c0 6.5 7 11 7 11Z"/></svg>
                </div>
            </div>
        </div>
        <div class="p-5">
            <div class="grid grid-cols-2 gap-3">
                <div class="rounded-3xl bg-slate-50 p-4">
                    <p class="flex items-center gap-2 text-xs font-bold uppercase tracking-wide text-slate-500">
                        <svg class="h-4 w-4 text-indigo-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 6v6l4 2"/></svg>
                        Jam masuk
                    </p>
                    <p class="mt-2 text-2xl font-black">{{ $todayAttendance?->check_in_time?->format('H:i') ?? '--:--' }}</p>
                </div>
                <div class="rounded-3xl bg-slate-50 p-4">
                    <p class="flex items-center gap-2 text-xs font-bold uppercase tracking-wide text-slate-500">
                        <svg class="h-4 w-4 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 6v6l4 2"/></svg>
                        Jam pulang
                    </p>
                    <p class="mt-2 text-2xl font-black">{{ $todayAttendance?->check_out_time?->format('H:i') ?? '--:--' }}</p>
                </div>
            </div>

            <div class="mt-4 rounded-3xl border border-slate-100 bg-slate-50 p-4">
                <div class="flex items-center gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-2xl bg-white text-indigo-600 shadow-sm">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s7-4.5 7-11a7 7 0 1 0-14 0c0 6.5 7 11 7 11Z"/><path d="M12 13a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/></svg>
                    </span>
                    <div>
                        <p class="text-sm font-bold text-slate-900">Status lokasi</p>
                        <p class="text-sm text-slate-500">
                            @if (! $todayAttendance)
                                Lokasi belum diambil.
                            @elseif ($todayAttendance->location_status === 'valid')
                                Lokasi valid dalam radius kantor.
                            @else
                                Lokasi di luar radius kantor, menunggu review admin.
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <x-button :href="route('employee.attendance.show')" class="mt-5 w-full py-4 text-base" :variant="$canAct ? 'primary' : 'secondary'">
                {{ $canAct ? $actionLabel : 'Absensi Hari Ini Selesai' }}
            </x-button>
            @unless($canAct)
                <p class="mt-2 text-center text-xs font-semibold text-slate-500">Check-in dan check-out hari ini sudah tercatat di DIRA.</p>
            @endunless
        </div>
    </section>

    <x-card class="mt-5">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-lg font-black">Riwayat 5 hari terakhir</h2>
            <a href="{{ route('employee.attendance.history') }}" class="text-sm font-bold text-indigo-700">Semua</a>
        </div>
        <div class="space-y-4">
            @forelse ($recentAttendances as $attendance)
                <div class="relative flex gap-3">
                    <div class="flex flex-col items-center">
                        <span class="grid h-10 w-10 place-items-center rounded-2xl bg-indigo-50 text-indigo-700">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 12l2 2 4-5"/></svg>
                        </span>
                        @unless($loop->last)<span class="mt-2 h-full w-px bg-slate-200"></span>@endunless
                    </div>
                    <div class="min-w-0 flex-1 rounded-3xl border border-slate-100 bg-slate-50 p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="font-black">{{ $attendance->attendance_date->format('d M Y') }}</p>
                                <p class="mt-1 text-sm text-slate-500">{{ $attendance->check_in_time?->format('H:i') ?? '-' }} - {{ $attendance->check_out_time?->format('H:i') ?? '-' }}</p>
                            </div>
                            <x-status-badge :status="$attendance->status" />
                        </div>
                    </div>
                </div>
            @empty
                <x-empty-state title="Belum ada riwayat absensi." description="Riwayat Anda akan tampil setelah check-in pertama di DIRA." />
            @endforelse
        </div>
    </x-card>

    <x-card class="mt-5">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-lg font-black">Pengajuan terbaru</h2>
            <a href="{{ route('employee.leave-requests.create') }}" class="text-sm font-bold text-indigo-700">Ajukan</a>
        </div>
        <div class="space-y-3">
            @forelse ($recentLeaves as $leave)
                <div class="flex items-center justify-between rounded-3xl border border-slate-100 bg-slate-50 p-4">
                    <div>
                        <p class="font-black">{{ str($leave->type)->title() }}</p>
                        <p class="text-sm text-slate-500">{{ $leave->start_date->format('d M') }} - {{ $leave->end_date->format('d M Y') }}</p>
                    </div>
                    <x-status-badge :status="$leave->status" />
                </div>
            @empty
                <x-empty-state title="Belum ada pengajuan." description="Ajukan izin, sakit, atau cuti langsung dari DIRA." />
            @endforelse
        </div>
    </x-card>
</x-layouts.employee>
