<x-layouts.admin title="DIRA Admin" heading="Dashboard Admin">
    @php
        $todayTotal = $stats['present_today'] + $stats['late_today'] + $stats['leave_today'] + $stats['not_checked_in'];
        $attentionCount = $stats['pending_review'] + $stats['pending_leaves'] + $stats['not_checked_in'];
    @endphp

    <section class="mb-6 rounded-3xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-200/70">
        <div class="grid gap-6 xl:grid-cols-[1.25fr_0.75fr]">
            <div>
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.22em] text-indigo-600">{{ now()->translatedFormat('l, d F Y') }}</p>
                        <h1 class="mt-2 max-w-2xl text-3xl font-black tracking-tight text-slate-950 sm:text-4xl">Pusat kendali kehadiran tim</h1>
                        <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-500">Pantau status hadir, validasi lokasi, dan selesaikan approval sebelum laporan harian ditutup.</p>
                    </div>
                    <div class="flex shrink-0 flex-wrap gap-2">
                        <x-button :href="route('admin.attendances.today')" variant="dark">Monitoring Hari Ini</x-button>
                        <x-button :href="route('admin.attendances.reports')" variant="secondary">Laporan</x-button>
                    </div>
                </div>

                <div class="mt-6 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                    @foreach ([
                        ['Hadir', $stats['present_today'], 'bg-emerald-50 text-emerald-700 ring-emerald-100', 'M9 12l2 2 4-5M4 5h16v16H4z'],
                        ['Terlambat', $stats['late_today'], 'bg-amber-50 text-amber-700 ring-amber-100', 'M12 6v6l4 2M21 12a9 9 0 1 1-18 0'],
                        ['Izin/Cuti', $stats['leave_today'], 'bg-sky-50 text-sky-700 ring-sky-100', 'M8 7h8M8 11h8M8 15h5M5 3h14v18H5z'],
                        ['Belum Masuk', $stats['not_checked_in'], 'bg-rose-50 text-rose-700 ring-rose-100', 'M12 9v4m0 4h.01M10.3 3.9 2.5 17h19L13.7 3.9a2 2 0 0 0-3.4 0Z'],
                    ] as [$label, $value, $classes, $icon])
                        <div class="rounded-2xl border border-slate-100 bg-slate-50/70 p-4">
                            <div class="flex items-center justify-between gap-3">
                                <span class="grid h-10 w-10 place-items-center rounded-2xl ring-1 {{ $classes }}">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icon }}"/></svg>
                                </span>
                                <span class="text-xs font-bold text-slate-400">{{ $todayTotal ? round(($value / $todayTotal) * 100) : 0 }}%</span>
                            </div>
                            <p class="mt-4 text-3xl font-black tracking-tight text-slate-950">{{ $value }}</p>
                            <p class="mt-1 text-sm font-bold text-slate-500">{{ $label }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="rounded-3xl bg-slate-950 p-5 text-white">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-indigo-200">Operational score</p>
                <div class="mt-5 flex items-end justify-between gap-4">
                    <div>
                        <p class="text-5xl font-black tracking-tight">{{ $stats['attendance_rate'] }}%</p>
                        <p class="mt-2 text-sm font-semibold text-slate-300">cakupan hadir hari ini</p>
                    </div>
                    <div class="grid h-20 w-20 place-items-center rounded-full border-8 border-indigo-500/30 bg-white/10">
                        <span class="text-lg font-black">{{ $stats['active_employees'] }}</span>
                    </div>
                </div>
                <div class="mt-6 space-y-3">
                    <div class="flex items-center justify-between rounded-2xl bg-white/10 px-4 py-3">
                        <span class="text-sm font-semibold text-slate-200">Review lokasi</span>
                        <span class="text-lg font-black">{{ $stats['pending_review'] }}</span>
                    </div>
                    <div class="flex items-center justify-between rounded-2xl bg-white/10 px-4 py-3">
                        <span class="text-sm font-semibold text-slate-200">Approval izin</span>
                        <span class="text-lg font-black">{{ $stats['pending_leaves'] }}</span>
                    </div>
                    <div class="flex items-center justify-between rounded-2xl bg-white/10 px-4 py-3">
                        <span class="text-sm font-semibold text-slate-200">Butuh perhatian</span>
                        <span class="text-lg font-black">{{ $attentionCount }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="grid gap-6 xl:grid-cols-3">
        <x-card class="xl:col-span-2">
            <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-600">Trend</p>
                    <h2 class="mt-1 text-lg font-black text-slate-950">Kehadiran 7 hari terakhir</h2>
                    <p class="mt-1 text-sm text-slate-500">Pola hadir, terlambat, dan izin untuk membaca ritme operasional.</p>
                </div>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-500">Live dari database</span>
            </div>
            <canvas id="attendanceChart" height="128"></canvas>
        </x-card>

        <x-card>
            <div class="mb-4 flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-amber-600">Work queue</p>
                    <h2 class="mt-1 text-lg font-black text-slate-950">Perlu keputusan</h2>
                </div>
                <a href="{{ route('admin.leave-requests.index') }}" class="text-sm font-bold text-indigo-700">Buka</a>
            </div>
            <div class="space-y-3">
                @forelse ($reviewAttendances as $attendance)
                    <a href="{{ route('admin.attendances.show', $attendance) }}" class="block rounded-2xl border border-amber-100 bg-amber-50/60 p-3 transition hover:border-amber-200 hover:bg-amber-50">
                        <div class="flex items-start gap-3">
                            <x-avatar-initials :name="$attendance->user->name" size="sm" />
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-black text-slate-950">{{ $attendance->user->name }}</p>
                                <p class="mt-1 text-xs font-semibold text-slate-500">{{ $attendance->check_in_distance ? $attendance->check_in_distance.' m dari kantor' : 'Lokasi butuh review' }}</p>
                            </div>
                            <x-status-badge :status="$attendance->status" />
                        </div>
                    </a>
                @empty
                    @forelse ($recentLeaves->where('status', 'pending') as $leave)
                        <div class="rounded-2xl border border-slate-100 bg-slate-50/70 p-3">
                            <div class="flex items-start gap-3">
                                <x-avatar-initials :name="$leave->user->name" size="sm" />
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-black">{{ $leave->user->name }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ str($leave->type)->title() }} / {{ $leave->start_date->format('d M') }} - {{ $leave->end_date->format('d M') }}</p>
                                </div>
                                <x-status-badge :status="$leave->status" />
                            </div>
                        </div>
                    @empty
                        <x-empty-state title="Queue bersih" description="Tidak ada absensi luar radius atau approval tertunda." />
                    @endforelse
                @endforelse
            </div>
        </x-card>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-[0.72fr_1.28fr]">
        <x-card>
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-600">Aksi cepat</p>
                    <h2 class="mt-1 text-lg font-black text-slate-950">Shortcut harian</h2>
                </div>
            </div>
            <div class="grid gap-3">
                @foreach ([
                    ['Tambah karyawan', route('admin.employees.create'), 'M12 5v14M5 12h14'],
                    ['Kelola shift', route('admin.shifts.index'), 'M12 6v6l4 2M21 12a9 9 0 1 1-18 0'],
                    ['Lokasi kantor', route('admin.work-locations.index'), 'M12 21s7-4.5 7-11a7 7 0 1 0-14 0c0 6.5 7 11 7 11Z'],
                ] as [$label, $href, $icon])
                    <a href="{{ $href }}" class="flex items-center justify-between rounded-2xl border border-slate-100 bg-slate-50 px-4 py-3 text-sm font-black text-slate-800 transition hover:border-indigo-100 hover:bg-indigo-50 hover:text-indigo-700">
                        <span class="flex items-center gap-3">
                            <svg class="h-5 w-5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icon }}"/></svg>
                            {{ $label }}
                        </span>
                        <span aria-hidden="true">&rsaquo;</span>
                    </a>
                @endforeach
            </div>
        </x-card>

        <x-card>
            <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-600">Monitoring</p>
                    <h2 class="mt-1 text-lg font-black text-slate-950">Absensi terbaru</h2>
                </div>
                <a href="{{ route('admin.attendances.today') }}" class="text-sm font-bold text-indigo-700">Buka monitoring</a>
            </div>
            <x-table-wrapper>
                <table class="dira-table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Tanggal</th>
                            <th>Shift</th>
                            <th>Masuk</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentAttendances as $attendance)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <x-avatar-initials :name="$attendance->user->name" size="sm" />
                                        <div>
                                            <p class="font-black text-slate-950">{{ $attendance->user->name }}</p>
                                            <p class="text-xs text-slate-500">{{ $attendance->user->employee?->department?->name ?? 'Tanpa divisi' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $attendance->attendance_date->format('d M Y') }}</td>
                                <td>{{ $attendance->shift?->name ?? '-' }}</td>
                                <td>{{ $attendance->check_in_time?->format('H:i') ?? '-' }}</td>
                                <td><x-status-badge :status="$attendance->status" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="5"><x-empty-state title="Belum ada data absensi." description="Data check-in karyawan akan muncul setelah tim mulai menggunakan DIRA." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </x-table-wrapper>
        </x-card>
    </div>

    @push('scripts')
        <script>
            const rows = @json($chart);
            new Chart(document.getElementById('attendanceChart'), {
                type: 'line',
                data: {
                    labels: rows.map(row => row.label),
                    datasets: [
                        { label: 'Hadir', data: rows.map(row => row.present), borderColor: '#10b981', backgroundColor: 'rgba(16,185,129,.12)', tension: .38, fill: true },
                        { label: 'Terlambat', data: rows.map(row => row.late), borderColor: '#f59e0b', backgroundColor: 'rgba(245,158,11,.10)', tension: .38, fill: true },
                        { label: 'Izin', data: rows.map(row => row.leave), borderColor: '#6366f1', backgroundColor: 'rgba(99,102,241,.10)', tension: .38, fill: true },
                    ],
                },
                options: {
                    responsive: true,
                    plugins: { legend: { labels: { usePointStyle: true, boxWidth: 8 } } },
                    scales: { y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#eef2f7' } }, x: { grid: { display: false } } },
                },
            });
        </script>
    @endpush
</x-layouts.admin>
