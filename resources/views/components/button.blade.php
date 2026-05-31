@props(['variant' => 'primary', 'href' => null])

@php
    $classes = [
        'primary' => 'bg-gradient-to-r from-indigo-600 to-blue-600 text-white shadow-lg shadow-indigo-500/20 hover:from-indigo-500 hover:to-blue-500',
        'secondary' => 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50',
        'danger' => 'bg-rose-600 text-white shadow-lg shadow-rose-500/20 hover:bg-rose-500',
        'success' => 'bg-emerald-600 text-white shadow-lg shadow-emerald-500/20 hover:bg-emerald-500',
        'dark' => 'bg-slate-950 text-white hover:bg-slate-800',
    ][$variant] ?? '';
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => "dira-focus inline-flex items-center justify-center gap-2 rounded-2xl px-4 py-2.5 text-sm font-bold transition {$classes}"]) }}>
        {{ $slot }}
    </a>
@else
    <button {{ $attributes->merge(['class' => "dira-focus inline-flex items-center justify-center gap-2 rounded-2xl px-4 py-2.5 text-sm font-bold transition disabled:cursor-not-allowed disabled:opacity-60 {$classes}"]) }}>
        {{ $slot }}
    </button>
@endif
