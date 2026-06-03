<x-layouts.employee title="Pengajuan Izin DIRA">
    <section class="pt-2 text-white">
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="text-sm font-semibold text-indigo-100">Izin & Cuti</p>
                <h1 class="mt-1 text-3xl font-black tracking-tight">Pengajuan Saya</h1>
                <p class="mt-2 text-sm text-slate-300">Pantau status approval dari admin secara jelas.</p>
            </div>
            <x-button :href="route('employee.leave-requests.create')" variant="secondary">Ajukan</x-button>
        </div>
    </section>

    <div class="mt-6 space-y-3">
        @forelse($requests as $request)
            <x-card>
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="font-black text-slate-950">{{ str($request->type)->title() }}</p>
                            <x-status-badge :status="$request->status" />
                        </div>
                        <div class="mt-3 grid grid-cols-2 gap-2 text-sm">
                            <div class="rounded-2xl bg-slate-50 p-3">
                                <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Mulai</p>
                                <p class="mt-1 font-black">{{ $request->start_date->format('d M Y') }}</p>
                            </div>
                            <div class="rounded-2xl bg-slate-50 p-3">
                                <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Selesai</p>
                                <p class="mt-1 font-black">{{ $request->end_date->format('d M Y') }}</p>
                            </div>
                        </div>
                        <p class="mt-3 text-sm leading-6 text-slate-700">{{ $request->reason }}</p>
                        @if($request->admin_note)
                            <p class="mt-3 rounded-2xl border border-slate-100 bg-slate-50 p-3 text-xs font-semibold text-slate-500">Catatan admin: {{ $request->admin_note }}</p>
                        @endif
                    </div>
                </div>
            </x-card>
        @empty
            <x-empty-state title="Belum ada pengajuan." description="Buat pengajuan izin, sakit, atau cuti dari DIRA." />
        @endforelse
    </div>
    <div class="mt-5">{{ $requests->links() }}</div>
</x-layouts.employee>
