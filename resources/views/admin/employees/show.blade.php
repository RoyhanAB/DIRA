<x-layouts.admin title="Detail Karyawan" heading="Detail Karyawan">
    <div class="grid gap-6 lg:grid-cols-3">
        <x-card class="lg:col-span-2">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-black">{{ $employee->user->name }}</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ $employee->employee_code }} · {{ $employee->user->email }}</p>
                </div>
                <x-status-badge :status="$employee->status" />
            </div>
            <dl class="mt-6 grid gap-4 sm:grid-cols-2">
                @foreach ([
                    'Telepon' => $employee->phone ?: '-',
                    'Divisi' => $employee->department?->name ?? '-',
                    'Jabatan' => $employee->position?->name ?? '-',
                    'Shift' => $employee->shift?->name ?? '-',
                    'Tanggal bergabung' => $employee->join_date?->format('d M Y') ?? '-',
                    'Gender' => $employee->gender ? str($employee->gender)->title() : '-',
                    'Tanggal lahir' => $employee->birth_date?->format('d M Y') ?? '-',
                    'Alamat' => $employee->address ?: '-',
                ] as $label => $value)
                    <div class="rounded-md bg-slate-50 p-3">
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $label }}</dt>
                        <dd class="mt-1 text-sm font-semibold">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
        </x-card>
        <x-card>
            <h3 class="font-bold">Aksi</h3>
            <div class="mt-4 grid gap-3">
                <a href="{{ route('admin.employees.edit', $employee) }}" class="rounded-md bg-indigo-600 px-4 py-2 text-center text-sm font-semibold text-white">Edit Data</a>
                <form method="POST" action="{{ route('admin.employees.reset-password', $employee) }}">@csrf<button class="w-full rounded-md border border-amber-300 px-4 py-2 text-sm font-semibold text-amber-700">Reset Password</button></form>
            </div>
        </x-card>
    </div>
</x-layouts.admin>
