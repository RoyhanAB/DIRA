<x-layouts.employee title="DIRA Karyawan">
    <section class="rounded-lg bg-gradient-to-br from-indigo-700 to-blue-600 p-5 text-white shadow-sm">
        <p class="text-sm font-medium text-indigo-100">Selamat datang</p>
        <h1 class="mt-1 text-2xl font-black">{{ $user->name }}</h1>
        <p class="mt-3 text-sm text-indigo-100">{{ now()->translatedFormat('l, d F Y') }}</p>
    </section>

    <x-card class="mt-4">
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="text-sm font-semibold text-slate-500">Status absensi hari ini</p>
                <div class="mt-2">
                    <x-status-badge :status="$todayAttendance?->status ?? 'absent'" />
                </div>
            </div>
            <a href="{{ route('employee.attendance.show') }}" class="rounded-md bg-indigo-600 px-4 py-3 text-sm font-bold text-white">Buka Absensi</a>
        </div>
        <div class="mt-5 grid grid-cols-2 gap-3">
            <div class="rounded-md bg-slate-50 p-3">
                <p class="text-xs font-semibold text-slate-500">Check-in</p>
                <p class="mt-1 text-lg font-black">{{ $todayAttendance?->check_in_time?->format('H:i') ?? '-' }}</p>
            </div>
            <div class="rounded-md bg-slate-50 p-3">
                <p class="text-xs font-semibold text-slate-500">Check-out</p>
                <p class="mt-1 text-lg font-black">{{ $todayAttendance?->check_out_time?->format('H:i') ?? '-' }}</p>
            </div>
        </div>
    </x-card>

    <x-card class="mt-4">
        <div class="mb-3 flex items-center justify-between">
            <h2 class="font-bold">Riwayat terakhir</h2>
            <a href="{{ route('employee.attendance.history') }}" class="text-sm font-semibold text-indigo-700">Semua</a>
        </div>
        <div class="space-y-3">
            @forelse ($recentAttendances as $attendance)
                <div class="flex items-center justify-between rounded-md border border-slate-200 p-3">
                    <div>
                        <p class="text-sm font-bold">{{ $attendance->attendance_date->format('d M Y') }}</p>
                        <p class="text-xs text-slate-500">{{ $attendance->check_in_time?->format('H:i') ?? '-' }} - {{ $attendance->check_out_time?->format('H:i') ?? '-' }}</p>
                    </div>
                    <x-status-badge :status="$attendance->status" />
                </div>
            @empty
                <x-empty-state title="Belum ada riwayat" description="Riwayat absensi Anda akan tampil di sini." />
            @endforelse
        </div>
    </x-card>

    <x-card class="mt-4">
        <div class="mb-3 flex items-center justify-between">
            <h2 class="font-bold">Pengajuan terbaru</h2>
            <a href="{{ route('employee.leave-requests.create') }}" class="text-sm font-semibold text-indigo-700">Ajukan</a>
        </div>
        <div class="space-y-3">
            @forelse ($recentLeaves as $leave)
                <div class="flex items-center justify-between rounded-md border border-slate-200 p-3">
                    <div>
                        <p class="text-sm font-bold">{{ str($leave->type)->title() }}</p>
                        <p class="text-xs text-slate-500">{{ $leave->start_date->format('d M') }} - {{ $leave->end_date->format('d M Y') }}</p>
                    </div>
                    <x-status-badge :status="$leave->status" />
                </div>
            @empty
                <x-empty-state title="Belum ada pengajuan" description="Ajukan izin, sakit, atau cuti dari menu Izin." />
            @endforelse
        </div>
    </x-card>
</x-layouts.employee>
