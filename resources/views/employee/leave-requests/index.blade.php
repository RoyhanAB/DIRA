<x-layouts.employee title="Pengajuan Izin">
    <div class="mb-4 flex items-center justify-between"><h1 class="text-xl font-black">Pengajuan</h1><a href="{{ route('employee.leave-requests.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">Ajukan</a></div>
    <div class="space-y-3">
        @forelse($requests as $request)
            <x-card><div class="flex items-start justify-between gap-3"><div><p class="font-bold">{{ str($request->type)->title() }}</p><p class="mt-1 text-sm text-slate-500">{{ $request->start_date->format('d M Y') }} - {{ $request->end_date->format('d M Y') }}</p><p class="mt-2 text-sm">{{ $request->reason }}</p>@if($request->admin_note)<p class="mt-2 text-xs text-slate-500">Catatan: {{ $request->admin_note }}</p>@endif</div><x-status-badge :status="$request->status" /></div></x-card>
        @empty
            <x-empty-state title="Belum ada pengajuan" description="Buat pengajuan izin, sakit, atau cuti dari tombol Ajukan." />
        @endforelse
    </div>
    <div class="mt-4">{{ $requests->links() }}</div>
</x-layouts.employee>
