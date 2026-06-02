<x-layouts.admin title="DIRA Admin" heading="Dashboard Admin">
    <section class="mb-6 overflow-hidden rounded-[2rem] bg-gradient-to-br from-slate-950 via-indigo-950 to-blue-800 p-6 text-white shadow-2xl shadow-indigo-900/20 sm:p-8">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-sm font-semibold text-indigo-100">Selamat datang, {{ auth()->user()->name }}</p>
                <h1 class="mt-2 max-w-2xl text-3xl font-black tracking-tight sm:text-4xl">Pantau kehadiran tim Anda hari ini secara real-time.</h1>
                <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-300">DIRA membantu memvalidasi lokasi, membaca tren kehadiran, dan menyiapkan laporan tanpa proses manual yang berulang.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <x-button :href="route('admin.employees.create')">Tambah Karyawan</x-button>
                <x-button :href="route('admin.attendances.reports')" variant="secondary">Lihat Laporan</x-button>
                <x-button :href="route('admin.work-locations.index')" variant="secondary">Kelola Lokasi</x-button>
            </div>
        </div>
    </section>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
        @foreach ([
            ['Total Karyawan', $stats['active_employees'], 'from-indigo-500 to-blue-500', 'M16 11a4 4 0 1 0-8 0m12 10a8 8 0 1 0-16 0', 'Aktif'],
            ['Hadir Hari Ini', $stats['present_today'], 'from-emerald-500 to-teal-500', 'M9 12l2 2 4-5M4 5h16v16H4z', 'Valid'],
            ['Terlambat', $stats['late_today'], 'from-amber-500 to-orange-500', 'M12 6v6l4 2M21 12a9 9 0 1 1-18 0', 'Butuh perhatian'],
            ['Izin/Cuti/Sakit', $stats['leave_today'], 'from-blue-500 to-sky-500', 'M8 7h8M8 11h8M8 15h5M5 3h14v18H5z', 'Approved'],
            ['Belum Check-in', $stats['not_checked_in'], 'from-rose-500 to-red-500', 'M12 9v4m0 4h.01M10.3 3.9 2.5 17h19L13.7 3.9a2 2 0 0 0-3.4 0Z', 'Pantau'],
        ] as [$label, $value, $gradient, $icon, $indicator])
            <x-card class="group relative overflow-hidden">
                <div class="absolute right-0 top-0 h-24 w-24 translate-x-8 -translate-y-8 rounded-full bg-indigo-50"></div>
                <div class="relative">
                    <div class="flex items-start justify-between">
                        <span class="grid h-11 w-11 place-items-center rounded-2xl bg-gradient-to-br {{ $gradient }} text-white shadow-lg">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icon }}"/></svg>
                        </span>
                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-bold text-slate-500">{{ $indicator }}</span>
                    </div>
                    <p class="mt-5 text-3xl font-black tracking-tight text-slate-950">{{ $value }}</p>
                    <p class="mt-1 text-sm font-semibold text-slate-500">{{ $label }}</p>
                </div>
            </x-card>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <x-card class="xl:col-span-2">
            <div class="mb-5 flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-600">Insight</p>
                    <h2 class="mt-1 text-lg font-black text-slate-950">Grafik kehadiran 7 hari terakhir</h2>
                </div>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-500">Real-time</span>
            </div>
            <canvas id="attendanceChart" height="126"></canvas>
        </x-card>

        <x-card>
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-600">Approval</p>
                    <h2 class="mt-1 text-lg font-black text-slate-950">Pengajuan menunggu</h2>
                </div>
                <a href="{{ route('admin.leave-requests.index') }}" class="text-sm font-bold text-indigo-700">Lihat</a>
            </div>
            <div class="space-y-3">
                @forelse ($recentLeaves->where('status', 'pending') as $leave)
                    <div class="rounded-2xl border border-slate-100 bg-slate-50/70 p-3 transition hover:bg-indigo-50/60">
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
                    <x-empty-state title="Tidak ada approval tertunda" description="Semua pengajuan izin dan cuti sudah ditinjau di DIRA." />
                @endforelse
            </div>
        </x-card>
    </div>

    <x-card class="mt-6">
        <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-600">Monitoring</p>
                <h2 class="mt-1 text-lg font-black text-slate-950">Absensi terbaru</h2>
            </div>
            <a href="{{ route('admin.attendances.today') }}" class="text-sm font-bold text-indigo-700">Buka monitoring hari ini</a>
        </div>
        <x-table-wrapper>
            <table class="dira-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Tanggal</th>
                        <th>Shift</th>
                        <th>Masuk</th>
                        <th>Keluar</th>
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
                            <td>{{ $attendance->check_out_time?->format('H:i') ?? '-' }}</td>
                            <td><x-status-badge :status="$attendance->status" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><x-empty-state title="Belum ada data absensi." description="Data check-in karyawan akan muncul setelah tim mulai menggunakan DIRA." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </x-table-wrapper>
    </x-card>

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
