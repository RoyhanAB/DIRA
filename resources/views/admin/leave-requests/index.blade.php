<x-layouts.admin title="Izin & Cuti" heading="Izin & Cuti">
    <x-page-header title="Izin & Cuti" subtitle="Tinjau pengajuan izin, sakit, dan cuti karyawan dengan alur approval yang jelas di DIRA." />

    <x-card class="mb-5">
        <form method="GET" class="flex max-w-sm gap-3">
            <select name="status" class="dira-field">
                <option value="">Semua status</option>
                @foreach(['pending','approved','rejected'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ str($status)->title() }}</option>
                @endforeach
            </select>
            <x-button variant="dark">Filter</x-button>
        </form>
    </x-card>

    <div class="grid gap-4">
        @forelse($requests as $request)
            <x-card x-data="{ approveOpen: false, rejectOpen: false }">
                <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
                    <div class="flex gap-4">
                        <x-avatar-initials :name="$request->user->name" size="md" />
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-lg font-black">{{ $request->user->name }}</h2>
                                <x-status-badge :status="$request->status" />
                                <x-status-badge :status="$request->type" />
                            </div>
                            <p class="mt-1 text-sm font-semibold text-slate-500">{{ $request->start_date->format('d M Y') }} - {{ $request->end_date->format('d M Y') }}</p>
                            <p class="mt-3 max-w-3xl text-sm leading-6 text-slate-700">{{ $request->reason }}</p>
                            @if($request->attachment)<a target="_blank" href="{{ Storage::url($request->attachment) }}" class="mt-3 inline-flex text-sm font-bold text-indigo-700">Lihat lampiran</a>@endif
                            @if($request->admin_note)<p class="mt-3 rounded-2xl bg-slate-50 p-3 text-sm text-slate-600">Catatan admin: {{ $request->admin_note }}</p>@endif
                        </div>
                    </div>

                    @if($request->status === 'pending')
                        <div class="flex shrink-0 gap-2">
                            <x-button type="button" variant="success" x-on:click="approveOpen = true">Approve</x-button>
                            <x-button type="button" variant="danger" x-on:click="rejectOpen = true">Reject</x-button>
                        </div>
                    @endif
                </div>

                @if($request->status === 'pending')
                    <div x-show="approveOpen" x-transition.opacity class="fixed inset-0 z-50 grid place-items-center bg-slate-950/50 p-4" style="display:none">
                        <div x-show="approveOpen" x-transition.scale class="w-full max-w-md rounded-3xl bg-white p-6 shadow-2xl">
                            <h3 class="text-xl font-black">Setujui pengajuan?</h3>
                            <p class="mt-2 text-sm text-slate-500">Jika disetujui, status akan otomatis masuk ke laporan absensi DIRA sesuai tanggal pengajuan.</p>
                            <form method="POST" action="{{ route('admin.leave-requests.approve', $request) }}" class="mt-5 space-y-4">@csrf
                                <textarea name="admin_note" rows="3" placeholder="Catatan admin (opsional)" class="dira-field"></textarea>
                                <div class="flex justify-end gap-2"><x-button type="button" variant="secondary" x-on:click="approveOpen = false">Batal</x-button><x-button variant="success">Ya, Approve</x-button></div>
                            </form>
                        </div>
                    </div>
                    <div x-show="rejectOpen" x-transition.opacity class="fixed inset-0 z-50 grid place-items-center bg-slate-950/50 p-4" style="display:none">
                        <div x-show="rejectOpen" x-transition.scale class="w-full max-w-md rounded-3xl bg-white p-6 shadow-2xl">
                            <h3 class="text-xl font-black">Tolak pengajuan?</h3>
                            <p class="mt-2 text-sm text-slate-500">Tambahkan alasan singkat agar karyawan memahami keputusan admin.</p>
                            <form method="POST" action="{{ route('admin.leave-requests.reject', $request) }}" class="mt-5 space-y-4">@csrf
                                <textarea name="admin_note" rows="3" placeholder="Alasan penolakan" class="dira-field"></textarea>
                                <div class="flex justify-end gap-2"><x-button type="button" variant="secondary" x-on:click="rejectOpen = false">Batal</x-button><x-button variant="danger">Ya, Reject</x-button></div>
                            </form>
                        </div>
                    </div>
                @endif
            </x-card>
        @empty
            <x-empty-state title="Belum ada pengajuan." description="Pengajuan izin, sakit, dan cuti karyawan akan tampil di sini." />
        @endforelse
    </div>
    <div class="mt-5">{{ $requests->links() }}</div>
</x-layouts.admin>
