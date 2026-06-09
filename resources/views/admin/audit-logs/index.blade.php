<x-layouts.admin title="Audit Log" heading="Audit Log">
    <x-page-header title="Audit Log" subtitle="Lihat riwayat aksi penting admin untuk menjaga akuntabilitas keputusan absensi, izin, dan data karyawan." />

    <div class="mb-5 grid gap-4 sm:grid-cols-3">
        @foreach ([
            ['Total log', $summary['total'], 'Semua waktu'],
            ['Hari ini', $summary['today'], now()->format('d M Y')],
            ['Admin aktif', $summary['actors'], 'Pernah beraksi'],
        ] as [$label, $value, $hint])
            <div class="rounded-3xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-200/70">
                <p class="text-sm font-bold text-slate-500">{{ $label }}</p>
                <p class="mt-3 text-3xl font-black text-slate-950">{{ $value }}</p>
                <p class="mt-1 text-xs font-bold text-slate-400">{{ $hint }}</p>
            </div>
        @endforeach
    </div>

    <x-card class="mb-5">
        <form method="GET" class="grid gap-3 lg:grid-cols-[1.4fr_1fr_1fr_auto]">
            <label class="dira-label">Cari ringkasan
                <input name="search" value="{{ request('search') }}" class="dira-field mt-2" placeholder="Cari aksi atau objek">
            </label>
            <label class="dira-label">Aksi
                <select name="action" class="dira-field mt-2">
                    <option value="">Semua aksi</option>
                    @foreach($actions as $action)
                        <option value="{{ $action }}" @selected(request('action') === $action)>{{ str($action)->replace('_', ' ')->title() }}</option>
                    @endforeach
                </select>
            </label>
            <label class="dira-label">Admin
                <select name="user_id" class="dira-field mt-2">
                    <option value="">Semua admin</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" @selected(request('user_id') == $user->id)>{{ $user->name }}</option>
                    @endforeach
                </select>
            </label>
            <div class="flex items-end gap-2">
                <x-button variant="dark" class="w-full">Filter</x-button>
                @if(request()->query())
                    <x-button :href="route('admin.audit-logs.index')" variant="secondary">Reset</x-button>
                @endif
            </div>
        </form>
    </x-card>

    <x-table-wrapper>
        <table class="dira-table">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Admin</th>
                    <th>Aksi</th>
                    <th>Ringkasan</th>
                    <th>Objek</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td>
                            <p class="font-black text-slate-950">{{ $log->created_at->format('d M Y') }}</p>
                            <p class="text-xs text-slate-500">{{ $log->created_at->format('H:i') }}</p>
                        </td>
                        <td>
                            <div class="flex items-center gap-3">
                                <x-avatar-initials :name="$log->user?->name ?? 'System'" size="sm" />
                                <div>
                                    <p class="font-black text-slate-950">{{ $log->user?->name ?? 'System' }}</p>
                                    <p class="text-xs text-slate-500">{{ $log->ip_address ?? '-' }}</p>
                                </div>
                            </div>
                        </td>
                        <td><span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-black text-indigo-700">{{ str($log->action)->replace('_', ' ')->title() }}</span></td>
                        <td><span class="block max-w-xl text-sm font-semibold leading-6 text-slate-700">{{ $log->summary }}</span></td>
                        <td>
                            <p class="text-xs font-bold text-slate-500">{{ class_basename($log->auditable_type) ?: '-' }}</p>
                            <p class="text-sm font-black text-slate-900">{{ $log->auditable_id ?? '-' }}</p>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5"><x-empty-state title="Belum ada audit log." description="Aksi admin penting akan muncul di sini." /></td></tr>
                @endforelse
            </tbody>
        </table>
    </x-table-wrapper>
    <div class="mt-5">{{ $logs->links() }}</div>
</x-layouts.admin>
