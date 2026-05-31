@props(['title', 'subtitle' => null, 'action' => null])

<div {{ $attributes->merge(['class' => 'mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between']) }}>
    <div>
        <p class="text-xs font-bold uppercase tracking-[0.22em] text-indigo-600">DIRA</p>
        <h1 class="mt-2 text-2xl font-black tracking-tight text-slate-950 sm:text-3xl">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">{{ $subtitle }}</p>
        @endif
    </div>
    @if ($action)
        <div>{{ $action }}</div>
    @endif
</div>
