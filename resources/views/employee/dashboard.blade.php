<x-layouts.employee title="DIRA Karyawan">
    @php
        $shift = $user->employee?->shift;
        $dailyStatus = ! $todayAttendance
            ? 'Belum Check-in'
            : ($todayAttendance->check_out_time ? 'Selesai' : ($todayAttendance->status === 'late' ? 'Terlambat' : 'Sedang Bekerja'));
        $canAct = ! $todayAttendance || ! $todayAttendance->check_out_time;
        $actionLabel = ! $todayAttendance ? 'Check-in Sekarang' : 'Check-out Sekarang';
        $statusTone = ! $todayAttendance ? 'bg-amber-100 text-amber-800' : ($todayAttendance->check_out_time ? 'bg-emerald-100 text-emerald-800' : 'bg-indigo-100 text-indigo-800');
        $completedSteps = ($todayAttendance ? 1 : 0) + ($todayAttendance?->check_out_time ? 1 : 0);
    @endphp

    <section class="pt-2 text-white">
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="text-sm font-semibold text-indigo-100">Halo, {{ str($user->name)->before(' ') }}</p>
                <h1 class="mt-1 text-3xl font-black tracking-tight">Absensi hari ini</h1>
                <p class="mt-2 text-sm text-slate-300">{{ now()->translatedFormat('l, d F Y') }}</p>
            </div>
            <span class="rounded-full px-3 py-1 text-xs font-black {{ $statusTone }}">{{ $dailyStatus }}</span>
        </div>
    </section>

    <section class="mt-6 overflow-hidden rounded-[2rem] bg-white shadow-2xl shadow-slate-900/10">
        <div class="relative bg-slate-950 p-5 text-white">
            <div class="absolute inset-x-0 top-0 h-24 bg-gradient-to-r from-indigo-500/30 via-sky-500/20 to-emerald-400/20"></div>
            <div class="relative">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-indigo-200">Status shift</p>
                        <h2 class="mt-2 text-2xl font-black">{{ $shift?->name ?? 'Shift belum diatur' }}</h2>
                        <p class="mt-1 text-sm text-slate-300">{{ $shift ? $shift->start_time->format('H:i').' - '.$shift->end_time->format('H:i') : 'Hubungi admin untuk penempatan shift' }}</p>
                    </div>
                    <div class="grid h-14 w-14 place-items-center rounded-3xl bg-white/10">
                        <svg class="h-7 w-7 text-emerald-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12l2 2 4-5"/><path d="M12 21s7-4.5 7-11a7 7 0 1 0-14 0c0 6.5 7 11 7 11Z"/></svg>
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-2 gap-3">
                    <div class="rounded-3xl bg-white/10 p-4">
                        <p class="text-xs font-bold uppercase tracking-wide text-slate-300">Jam masuk</p>
                        <p class="mt-2 text-3xl font-black">{{ $todayAttendance?->check_in_time?->format('H:i') ?? '--:--' }}</p>
                    </div>
                    <div class="rounded-3xl bg-white/10 p-4">
                        <p class="text-xs font-bold uppercase tracking-wide text-slate-300">Jam pulang</p>
                        <p class="mt-2 text-3xl font-black">{{ $todayAttendance?->check_out_time?->format('H:i') ?? '--:--' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-5">
            <div class="grid grid-cols-3 gap-2">
                @foreach ([['GPS', $todayAttendance ? true : false], ['Selfie', (bool) $todayAttendance?->check_in_photo], ['Checkout', (bool) $todayAttendance?->check_out_time]] as [$label, $done])
                    <div class="rounded-2xl border {{ $done ? 'border-emerald-100 bg-emerald-50 text-emerald-700' : 'border-slate-100 bg-slate-50 text-slate-500' }} p-3 text-center">
                        <div class="mx-auto grid h-8 w-8 place-items-center rounded-xl bg-white shadow-sm">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="{{ $done ? 'M9 12l2 2 4-5' : 'M12 6v6l4 2' }}"/></svg>
                        </div>
                        <p class="mt-2 text-xs font-black">{{ $label }}</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 rounded-3xl border border-slate-100 bg-slate-50 p-4">
                <div class="flex items-start gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-2xl bg-white text-indigo-600 shadow-sm">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s7-4.5 7-11a7 7 0 1 0-14 0c0 6.5 7 11 7 11Z"/><path d="M12 13a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/></svg>
                    </span>
                    <div>
                        <p class="text-sm font-black text-slate-900">{{ $completedSteps }}/2 proses absensi selesai</p>
                        <p class="mt-1 text-sm leading-6 text-slate-500">
                            @if (! $todayAttendance)
                                Ambil lokasi dan selfie untuk memulai hari kerja.
                            @elseif ($todayAttendance->check_out_time)
                                Check-in dan check-out hari ini sudah tersimpan.
                            @elseif ($todayAttendance->location_status === 'valid')
                                Lokasi masuk valid. Jangan lupa check-out saat selesai kerja.
                            @else
                                Lokasi masuk di luar radius dan sedang menunggu review admin.
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <x-button :href="route('employee.attendance.show')" class="mt-5 w-full py-4 text-base" :variant="$canAct ? 'primary' : 'secondary'">
                {{ $canAct ? $actionLabel : 'Lihat Detail Absensi' }}
            </x-button>
        </div>
    </section>

    <div class="mt-5 grid gap-5">
        <x-card>
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-600">Riwayat</p>
                    <h2 class="mt-1 text-lg font-black">5 hari terakhir</h2>
                </div>
                <a href="{{ route('employee.attendance.history') }}" class="text-sm font-bold text-indigo-700">Semua</a>
            </div>
            <div class="space-y-3">
                @forelse ($recentAttendances as $attendance)
                    <div class="flex items-center gap-3 rounded-3xl border border-slate-100 bg-slate-50 p-3">
                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-white text-indigo-700 shadow-sm">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 12l2 2 4-5"/></svg>
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="font-black">{{ $attendance->attendance_date->format('d M Y') }}</p>
                            <p class="mt-1 text-sm text-slate-500">{{ $attendance->check_in_time?->format('H:i') ?? '-' }} - {{ $attendance->check_out_time?->format('H:i') ?? '-' }}</p>
                        </div>
                        <x-status-badge :status="$attendance->status" />
                    </div>
                @empty
                    <x-empty-state title="Belum ada riwayat" description="Riwayat akan tampil setelah check-in pertama." />
                @endforelse
            </div>
        </x-card>

        <x-card>
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-600">Izin & cuti</p>
                    <h2 class="mt-1 text-lg font-black">Pengajuan terbaru</h2>
                </div>
                <a href="{{ route('employee.leave-requests.create') }}" class="text-sm font-bold text-indigo-700">Ajukan</a>
            </div>
            <div class="space-y-3">
                @forelse ($recentLeaves as $leave)
                    <div class="flex items-center justify-between gap-3 rounded-3xl border border-slate-100 bg-slate-50 p-4">
                        <div>
                            <p class="font-black">{{ str($leave->type)->title() }}</p>
                            <p class="mt-1 text-sm text-slate-500">{{ $leave->start_date->format('d M') }} - {{ $leave->end_date->format('d M Y') }}</p>
                        </div>
                        <x-status-badge :status="$leave->status" />
                    </div>
                @empty
                    <x-empty-state title="Belum ada pengajuan" description="Ajukan izin, sakit, atau cuti langsung dari DIRA." />
                @endforelse
            </div>
        </x-card>
    </div>
</x-layouts.employee>
