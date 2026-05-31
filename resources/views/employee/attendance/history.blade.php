<x-layouts.employee title="Riwayat Absensi DIRA">
    <section class="pt-2 text-white">
        <p class="text-sm font-semibold text-indigo-100">Riwayat Absensi</p>
        <h1 class="mt-1 text-3xl font-black tracking-tight">Aktivitas Kehadiran</h1>
        <p class="mt-2 text-sm text-slate-300">Lihat catatan check-in dan check-out Anda per bulan.</p>
    </section>

    <x-card class="mt-6">
        <form method="GET" class="flex gap-3">
            <input type="month" name="month" value="{{ $month }}" class="dira-field flex-1">
            <x-button variant="dark">Filter</x-button>
        </form>
    </x-card>

    <div class="mt-5 space-y-4">
        @forelse($attendances as $attendance)
            <x-card>
                <div class="flex gap-3">
                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-indigo-50 text-indigo-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 12l2 2 4-5"/></svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="font-black">{{ $attendance->attendance_date->format('d M Y') }}</p>
                                <p class="mt-1 text-sm text-slate-500">{{ $attendance->check_in_time?->format('H:i') ?? '-' }} - {{ $attendance->check_out_time?->format('H:i') ?? '-' }}</p>
                                <p class="mt-1 text-xs font-semibold text-slate-500">{{ $attendance->total_work_minutes ? floor($attendance->total_work_minutes / 60).' jam '.($attendance->total_work_minutes % 60).' menit' : 'Total jam belum tersedia' }}</p>
                            </div>
                            <div class="space-y-1 text-right"><x-status-badge :status="$attendance->status" /><br><x-status-badge :status="$attendance->location_status" /></div>
                        </div>
                    </div>
                </div>
            </x-card>
        @empty
            <x-empty-state title="Riwayat kosong." description="Tidak ada data absensi DIRA untuk bulan ini." />
        @endforelse
    </div>
    <div class="mt-5">{{ $attendances->links() }}</div>
</x-layouts.employee>
