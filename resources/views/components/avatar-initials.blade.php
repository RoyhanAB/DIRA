@props(['name', 'size' => 'md'])

@php
    $sizeClasses = [
        'sm' => 'h-8 w-8 text-xs rounded-xl',
        'md' => 'h-10 w-10 text-sm rounded-2xl',
        'lg' => 'h-16 w-16 text-xl rounded-3xl',
    ][$size] ?? 'h-10 w-10 text-sm rounded-2xl';

    $initials = collect(explode(' ', trim($name)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => str($part)->substr(0, 1)->upper())
        ->implode('');
@endphp

<span {{ $attributes->merge(['class' => "{$sizeClasses} grid shrink-0 place-items-center bg-gradient-to-br from-indigo-600 to-blue-500 font-black text-white shadow-sm"]) }}>
    {{ $initials ?: 'D' }}
</span>
