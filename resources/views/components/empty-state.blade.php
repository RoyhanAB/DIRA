@props(['title' => 'Belum ada data', 'description' => 'Data akan muncul di sini setelah tersedia.'])

<div {{ $attributes->merge(['class' => 'rounded-lg border border-dashed border-slate-300 bg-slate-50 p-8 text-center']) }}>
    <p class="text-sm font-semibold text-slate-800">{{ $title }}</p>
    <p class="mt-1 text-sm text-slate-500">{{ $description }}</p>
</div>
