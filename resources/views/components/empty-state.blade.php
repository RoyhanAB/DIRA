@props(['title' => 'Belum ada data', 'description' => 'Data akan muncul di sini setelah tersedia.'])

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-dashed border-indigo-200 bg-gradient-to-br from-indigo-50 via-white to-blue-50 p-8 text-center']) }}>
    <div class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-white text-indigo-600 shadow-sm">
        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 11.5 11 13.5 15.5 9"/><path d="M12 21s7-4.4 7-11a7 7 0 1 0-14 0c0 6.6 7 11 7 11Z"/></svg>
    </div>
    <p class="mt-4 text-sm font-bold text-slate-900">{{ $title }}</p>
    <p class="mx-auto mt-1 max-w-sm text-sm text-slate-500">{{ $description }}</p>
</div>
