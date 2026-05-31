@props(['type' => 'success'])

@php
    $styles = [
        'success' => 'border-emerald-200 bg-emerald-50 text-emerald-800',
        'error' => 'border-rose-200 bg-rose-50 text-rose-800',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-800',
    ][$type] ?? 'border-slate-200 bg-slate-50 text-slate-800';
@endphp

<div {{ $attributes->merge(['class' => "mb-5 rounded-2xl border px-4 py-3 text-sm font-semibold shadow-sm {$styles}"]) }}>
    {{ $slot }}
</div>
