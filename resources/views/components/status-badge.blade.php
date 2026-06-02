@props(['status'])

@php
    $status = $status ?: 'unknown';
    $classes = [
        'present' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'late' => 'bg-amber-50 text-amber-700 ring-amber-200',
        'absent' => 'bg-rose-50 text-rose-700 ring-rose-200',
        'permission' => 'bg-blue-50 text-blue-700 ring-blue-200',
        'sick' => 'bg-sky-50 text-sky-700 ring-sky-200',
        'leave' => 'bg-indigo-50 text-indigo-700 ring-indigo-200',
        'pending' => 'bg-slate-50 text-slate-700 ring-slate-200',
        'approved' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'rejected' => 'bg-rose-50 text-rose-700 ring-rose-200',
        'pending_review' => 'bg-purple-50 text-purple-700 ring-purple-200',
        'outside_radius' => 'bg-orange-50 text-orange-700 ring-orange-200',
        'valid' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'active' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'inactive' => 'bg-slate-100 text-slate-600 ring-slate-200',
    ][$status] ?? 'bg-slate-100 text-slate-700 ring-slate-200';

    $labels = [
        'present' => 'Hadir',
        'late' => 'Terlambat',
        'absent' => 'Tidak Hadir',
        'permission' => 'Izin',
        'sick' => 'Sakit',
        'leave' => 'Cuti',
        'pending' => 'Menunggu',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
        'pending_review' => 'Review Admin',
        'outside_radius' => 'Luar Radius',
        'valid' => 'Valid',
        'active' => 'Aktif',
        'inactive' => 'Nonaktif',
    ][$status] ?? str($status)->replace('_', ' ')->title();
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-bold ring-1 ring-inset {$classes}"]) }}>
    <span class="h-1.5 w-1.5 rounded-full bg-current opacity-70"></span>
    {{ $labels }}
</span>
