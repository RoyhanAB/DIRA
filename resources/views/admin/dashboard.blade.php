<x-layouts.admin title="DIRA Admin" heading="Dashboard Admin">
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
        @foreach ([
            ['Karyawan Aktif', $stats['active_employees'], 'border-indigo-200'],
            ['Hadir Hari Ini', $stats['present_today'], 'border-emerald-200'],
            ['Terlambat', $stats['late_today'], 'border-amber-200'],
            ['Izin/Sakit/Cuti', $stats['leave_today'], 'border-blue-200'],
            ['Belum Check-in', $stats['not_checked_in'], 'border-red-200'],
        ] as [$label, $value, $border])
            <x-card class="border-l-4 {{ $border }}">
                <p class="text-sm font-semibold text-slate-500">{{ $label }}</p>
                <p class="mt-3 text-3xl font-black text-slate-950">{{ $value }}</p>
            </x-card>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <x-card class="xl:col-span-2">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-950">Grafik Kehadiran 7 Hari</h2>
            </div>
            <canvas id="attendanceChart" height="120"></canvas>
        </x-card>
        <x-card>
            <h2 class="text-base font-bold text-slate-950">Pengajuan Terbaru</h2>
            <div class="mt-4 space-y-3">
                @forelse ($recentLeaves as $leave)
                    <div class="rounded-md border border-slate-200 p-3">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-bold">{{ $leave->user->name }}</p>
                                <p class="text-xs text-slate-500">{{ str($leave->type)->title() }} · {{ $leave->start_date->format('d M') }} - {{ $leave->end_date->format('d M') }}</p>
                            </div>
                            <x-status-badge :status="$leave->status" />
                        </div>
                    </div>
                @empty
                    <x-empty-state title="Belum ada pengajuan" description="Pengajuan izin akan tampil di sini." />
                @endforelse
            </div>
        </x-card>
    </div>

    <x-card class="mt-6">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-base font-bold text-slate-950">Absensi Terbaru</h2>
            <a href="{{ route('admin.attendances.today') }}" class="text-sm font-semibold text-indigo-700">Lihat hari ini</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-3 py-3">Nama</th>
                        <th class="px-3 py-3">Tanggal</th>
                        <th class="px-3 py-3">Shift</th>
                        <th class="px-3 py-3">Masuk</th>
                        <th class="px-3 py-3">Keluar</th>
                        <th class="px-3 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($recentAttendances as $attendance)
                        <tr>
                            <td class="px-3 py-3 font-semibold">{{ $attendance->user->name }}</td>
                            <td class="px-3 py-3">{{ $attendance->attendance_date->format('d M Y') }}</td>
                            <td class="px-3 py-3">{{ $attendance->shift?->name ?? '-' }}</td>
                            <td class="px-3 py-3">{{ $attendance->check_in_time?->format('H:i') ?? '-' }}</td>
                            <td class="px-3 py-3">{{ $attendance->check_out_time?->format('H:i') ?? '-' }}</td>
                            <td class="px-3 py-3"><x-status-badge :status="$attendance->status" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-3 py-6"><x-empty-state /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>

    @push('scripts')
        <script>
            const rows = @json($chart);
            new Chart(document.getElementById('attendanceChart'), {
                type: 'bar',
                data: {
                    labels: rows.map(row => row.label),
                    datasets: [
                        { label: 'Hadir', data: rows.map(row => row.present), backgroundColor: '#10b981' },
                        { label: 'Terlambat', data: rows.map(row => row.late), backgroundColor: '#f59e0b' },
                        { label: 'Izin', data: rows.map(row => row.leave), backgroundColor: '#6366f1' },
                    ],
                },
                options: { responsive: true, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } },
            });
        </script>
    @endpush
</x-layouts.admin>
