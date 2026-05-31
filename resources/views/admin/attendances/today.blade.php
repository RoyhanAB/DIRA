<x-layouts.admin title="Absensi Hari Ini" heading="Absensi Hari Ini">
    <x-card>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                    <tr><th class="px-3 py-3">Nama</th><th class="px-3 py-3">Divisi</th><th class="px-3 py-3">Shift</th><th class="px-3 py-3">Masuk</th><th class="px-3 py-3">Keluar</th><th class="px-3 py-3">Status</th><th class="px-3 py-3">Lokasi</th><th class="px-3 py-3">Jarak</th><th class="px-3 py-3">Foto</th><th class="px-3 py-3">Detail</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($employees as $employee)
                        @php($attendance = $attendances->get($employee->user_id))
                        <tr>
                            <td class="px-3 py-3 font-bold">{{ $employee->user->name }}</td>
                            <td class="px-3 py-3">{{ $employee->department?->name ?? '-' }}</td>
                            <td class="px-3 py-3">{{ $employee->shift?->name ?? '-' }}</td>
                            <td class="px-3 py-3">{{ $attendance?->check_in_time?->format('H:i') ?? '-' }}</td>
                            <td class="px-3 py-3">{{ $attendance?->check_out_time?->format('H:i') ?? '-' }}</td>
                            <td class="px-3 py-3"><x-status-badge :status="$attendance?->status ?? 'absent'" /></td>
                            <td class="px-3 py-3"><x-status-badge :status="$attendance?->location_status ?? '-'" /></td>
                            <td class="px-3 py-3">{{ $attendance?->check_in_distance ? $attendance->check_in_distance.' m' : '-' }}</td>
                            <td class="px-3 py-3">@if($attendance?->check_in_photo)<a class="font-semibold text-indigo-700" target="_blank" href="{{ Storage::url($attendance->check_in_photo) }}">Lihat</a>@else - @endif</td>
                            <td class="px-3 py-3">@if($attendance)<a class="font-semibold text-indigo-700" href="{{ route('admin.attendances.show', $attendance) }}">Detail</a>@else - @endif</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-card>
</x-layouts.admin>
