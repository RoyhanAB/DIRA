<x-layouts.admin title="Detail Karyawan" heading="Detail Karyawan">
    <x-page-header title="Profil Karyawan" subtitle="Lihat ringkasan data personal, penempatan kerja, dan status akun karyawan di DIRA.">
        <x-slot:action><x-button :href="route('admin.employees.edit', $employee)">Edit Data</x-button></x-slot:action>
    </x-page-header>

    <div class="grid gap-6 lg:grid-cols-[0.9fr_1.1fr]">
        <x-card>
            <div class="text-center">
                <div class="flex justify-center"><x-avatar-initials :name="$employee->user->name" size="lg" /></div>
                <h2 class="mt-4 text-2xl font-black">{{ $employee->user->name }}</h2>
                <p class="mt-1 text-sm font-semibold text-slate-500">{{ $employee->employee_code }} · {{ $employee->user->email }}</p>
                <div class="mt-4 flex justify-center"><x-status-badge :status="$employee->status" /></div>
            </div>
            <div class="mt-6 grid gap-3">
                <div class="rounded-3xl bg-slate-50 p-4"><p class="text-xs font-bold uppercase text-slate-500">Telepon</p><p class="mt-1 font-black">{{ $employee->phone ?: '-' }}</p></div>
                <div class="rounded-3xl bg-slate-50 p-4"><p class="text-xs font-bold uppercase text-slate-500">Alamat</p><p class="mt-1 text-sm font-semibold leading-6">{{ $employee->address ?: '-' }}</p></div>
            </div>
        </x-card>

        <x-card>
            <h3 class="text-lg font-black">Informasi Pekerjaan</h3>
            <dl class="mt-5 grid gap-4 sm:grid-cols-2">
                @foreach ([
                    'Divisi' => $employee->department?->name ?? '-',
                    'Jabatan' => $employee->position?->name ?? '-',
                    'Shift' => $employee->shift?->name ?? '-',
                    'Tanggal bergabung' => $employee->join_date?->format('d M Y') ?? '-',
                    'Gender' => $employee->gender ? str($employee->gender)->title() : '-',
                    'Tanggal lahir' => $employee->birth_date?->format('d M Y') ?? '-',
                ] as $label => $value)
                    <div class="rounded-3xl bg-slate-50 p-4">
                        <dt class="text-xs font-bold uppercase tracking-wide text-slate-500">{{ $label }}</dt>
                        <dd class="mt-1 text-sm font-black">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
            <div class="mt-6 flex flex-wrap gap-3">
                <form method="POST" action="{{ route('admin.employees.reset-password', $employee) }}">@csrf<x-button variant="secondary">Reset Password</x-button></form>
                <form method="POST" action="{{ route('admin.employees.destroy', $employee) }}">@csrf @method('DELETE')<x-button variant="danger">Nonaktifkan</x-button></form>
            </div>
        </x-card>
    </div>
</x-layouts.admin>
