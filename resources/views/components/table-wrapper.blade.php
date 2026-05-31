<div {{ $attributes->merge(['class' => 'overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm shadow-slate-200/70']) }}>
    <div class="overflow-x-auto">
        {{ $slot }}
    </div>
</div>
