<x-layouts.admin title="Detail Karyawan" heading="Detail Karyawan">
    <x-page-header title="Profil Karyawan" subtitle="Lihat ringkasan data personal, penempatan kerja, dan status akun karyawan di DIRA.">
        <x-slot:action>
            <div class="flex flex-wrap gap-2">
                <x-button :href="route('admin.employees.edit', $employee)">Edit Data</x-button>
                <x-button :href="route('admin.employees.index')" variant="secondary">Kembali</x-button>
            </div>
        </x-slot:action>
    </x-page-header>

    <div class="grid gap-6 lg:grid-cols-[0.85fr_1.15fr]">
        <x-card>
            <div class="text-center">
                <div class="flex justify-center"><x-avatar-initials :name="$employee->user->name" size="lg" /></div>
                <h2 class="mt-4 text-2xl font-black">{{ $employee->user->name }}</h2>
                <p class="mt-1 text-sm font-semibold text-slate-500">{{ $employee->employee_code }} / {{ $employee->user->email }}</p>
                <div class="mt-4 flex justify-center"><x-status-badge :status="$employee->status" /></div>
            </div>

            <div class="mt-6 grid gap-3">
                <div class="rounded-3xl bg-slate-50 p-4">
                    <p class="text-xs font-bold uppercase text-slate-500">Telepon</p>
                    <p class="mt-1 font-black">{{ $employee->phone ?: '-' }}</p>
                </div>
                <div class="rounded-3xl bg-slate-50 p-4">
                    <p class="text-xs font-bold uppercase text-slate-500">Alamat</p>
                    <p class="mt-1 text-sm font-semibold leading-6">{{ $employee->address ?: '-' }}</p>
                </div>
            </div>
        </x-card>

        <div class="space-y-6">
            <x-card>
                <h3 class="text-lg font-black">Informasi Pekerjaan</h3>
                <dl class="mt-5 grid gap-4 sm:grid-cols-2">
                    @foreach ([
                        'Divisi' => $employee->department?->name ?? '-',
                        'Jabatan' => $employee->position?->name ?? '-',
                        'Shift' => $employee->shift ? $employee->shift->name.' / '.$employee->shift->start_time->format('H:i').' - '.$employee->shift->end_time->format('H:i') : '-',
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
            </x-card>

            <x-card>
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-rose-600">Aksi akun</p>
                        <h3 class="mt-1 text-lg font-black">Kelola akses karyawan</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-500">Gunakan aksi ini hanya saat karyawan lupa password atau sudah tidak aktif bekerja.</p>
                    </div>
                    <div class="flex shrink-0 flex-wrap gap-2">
                        <form method="POST" action="{{ route('admin.employees.reset-password', $employee) }}" onsubmit="return confirm('Reset password karyawan ini ke password default?')">
                            @csrf
                            <x-button variant="secondary">Reset Password</x-button>
                        </form>
                        <form method="POST" action="{{ route('admin.employees.destroy', $employee) }}" onsubmit="return confirm('Nonaktifkan akun karyawan ini? Karyawan tidak akan bisa menggunakan absensi.')">
                            @csrf
                            @method('DELETE')
                            <x-button variant="danger">Nonaktifkan</x-button>
                        </form>
                    </div>
                </div>
            </x-card>
        </div>
    </div>
</x-layouts.admin>
