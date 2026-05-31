<x-layouts.admin title="Pengajuan Izin" heading="Pengajuan Izin/Sakit/Cuti">
    <div class="mb-5">
        <form method="GET" class="flex max-w-sm gap-3">
            <select name="status" class="flex-1 rounded-md border-slate-300 text-sm shadow-sm">
                <option value="">Semua status</option>
                @foreach(['pending','approved','rejected'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ str($status)->title() }}</option>
                @endforeach
            </select>
            <button class="rounded-md bg-slate-950 px-4 py-2 text-sm font-semibold text-white">Filter</button>
        </form>
    </div>
    <div class="grid gap-4">
        @forelse($requests as $request)
            <x-card>
                <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-lg font-black">{{ $request->user->name }}</h2>
                            <x-status-badge :status="$request->status" />
                            <x-status-badge :status="$request->type" />
                        </div>
                        <p class="mt-1 text-sm text-slate-500">{{ $request->start_date->format('d M Y') }} - {{ $request->end_date->format('d M Y') }}</p>
                        <p class="mt-3 text-sm text-slate-700">{{ $request->reason }}</p>
                        @if($request->attachment)<a target="_blank" href="{{ Storage::url($request->attachment) }}" class="mt-3 inline-block text-sm font-semibold text-indigo-700">Lihat lampiran</a>@endif
                    </div>
                    @if($request->status === 'pending')
                        <div class="grid gap-2 lg:w-80">
                            <form method="POST" action="{{ route('admin.leave-requests.approve', $request) }}" class="grid gap-2">@csrf<textarea name="admin_note" rows="2" placeholder="Catatan admin" class="rounded-md border-slate-300 text-sm shadow-sm"></textarea><button class="rounded-md bg-emerald-600 px-4 py-2 text-sm font-semibold text-white">Approve</button></form>
                            <form method="POST" action="{{ route('admin.leave-requests.reject', $request) }}" class="grid gap-2">@csrf<input name="admin_note" placeholder="Alasan penolakan" class="rounded-md border-slate-300 text-sm shadow-sm"><button class="rounded-md bg-red-600 px-4 py-2 text-sm font-semibold text-white">Reject</button></form>
                        </div>
                    @else
                        <p class="max-w-xs text-sm text-slate-500">{{ $request->admin_note ?: 'Tidak ada catatan admin.' }}</p>
                    @endif
                </div>
            </x-card>
        @empty
            <x-empty-state title="Belum ada pengajuan" />
        @endforelse
    </div>
    <div class="mt-4">{{ $requests->links() }}</div>
</x-layouts.admin>
