<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'DIRA Employee' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>
<body class="bg-slate-100 text-slate-900 antialiased">
    <div class="mx-auto min-h-screen max-w-xl bg-slate-100 pb-24">
        <header class="sticky top-0 z-20 border-b border-slate-200 bg-white/95 px-4 py-4 backdrop-blur">
            <div class="flex items-center justify-between">
                <a href="{{ route('employee.dashboard') }}" class="flex items-center gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-lg bg-indigo-600 text-sm font-black text-white">D</span>
                    <span>
                        <span class="block text-base font-black text-slate-950">DIRA</span>
                        <span class="block text-xs font-medium text-slate-500">{{ auth()->user()->name }}</span>
                    </span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="rounded-md bg-slate-950 px-3 py-2 text-xs font-semibold text-white">Keluar</button>
                </form>
            </div>
        </header>

        <main class="p-4">
            @if (session('success'))
                <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
            @endif
            {{ $slot }}
        </main>

        <nav class="fixed inset-x-0 bottom-0 z-30 mx-auto max-w-xl border-t border-slate-200 bg-white">
            <div class="grid grid-cols-4 text-center text-xs font-semibold text-slate-600">
                <a href="{{ route('employee.dashboard') }}" class="px-2 py-3 {{ request()->routeIs('employee.dashboard') ? 'text-indigo-700' : '' }}">Home</a>
                <a href="{{ route('employee.attendance.show') }}" class="px-2 py-3 {{ request()->routeIs('employee.attendance.show') ? 'text-indigo-700' : '' }}">Absen</a>
                <a href="{{ route('employee.attendance.history') }}" class="px-2 py-3 {{ request()->routeIs('employee.attendance.history') ? 'text-indigo-700' : '' }}">Riwayat</a>
                <a href="{{ route('employee.leave-requests.index') }}" class="px-2 py-3 {{ request()->routeIs('employee.leave-requests.*') ? 'text-indigo-700' : '' }}">Izin</a>
            </div>
        </nav>
    </div>
    @stack('scripts')
</body>
</html>
