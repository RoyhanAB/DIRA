<x-layouts.employee title="Riwayat Absensi">
    <x-card>
        <form method="GET" class="flex gap-3">
            <input type="month" name="month" value="{{ $month }}" class="flex-1 rounded-md border-slate-300 text-sm shadow-sm">
            <button class="rounded-md bg-slate-950 px-4 py-2 text-sm font-semibold text-white">Filter</button>
        </form>
    </x-card>
    <div class="mt-4 space-y-3">
        @forelse($attendances as $attendance)
            <x-card>
                <div class="flex items-start justify-between gap-3">
                    <div><p class="font-bold">{{ $attendance->attendance_date->format('d M Y') }}</p><p class="mt-1 text-sm text-slate-500">{{ $attendance->check_in_time?->format('H:i') ?? '-' }} - {{ $attendance->check_out_time?->format('H:i') ?? '-' }}</p><p class="mt-1 text-xs text-slate-500">{{ $attendance->total_work_minutes ? floor($attendance->total_work_minutes / 60).' jam '.($attendance->total_work_minutes % 60).' menit' : 'Belum ada total jam' }}</p></div>
                    <div class="space-y-1 text-right"><x-status-badge :status="$attendance->status" /><br><x-status-badge :status="$attendance->location_status" /></div>
                </div>
            </x-card>
        @empty
            <x-empty-state title="Riwayat kosong" description="Tidak ada data absensi untuk bulan ini." />
        @endforelse
    </div>
    <div class="mt-4">{{ $attendances->links() }}</div>
</x-layouts.employee>
