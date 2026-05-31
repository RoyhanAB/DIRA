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
<body class="bg-slate-950 text-slate-900 antialiased">
    <div class="min-h-screen bg-[radial-gradient(circle_at_top,_rgba(79,70,229,0.28),_transparent_38%),linear-gradient(180deg,#020617_0%,#0f172a_20%,#f8fafc_20%,#f8fafc_100%)]">
        <div class="mx-auto min-h-screen max-w-2xl pb-28">
            <header class="sticky top-0 z-30 px-4 py-4">
                <div class="dira-glass flex items-center justify-between rounded-3xl px-4 py-3">
                    <a href="{{ route('employee.dashboard') }}" class="flex items-center gap-3">
                        <x-app-logo-mark class="h-10 w-10 rounded-2xl" />
                        <span>
                            <span class="block text-base font-black text-slate-950">DIRA</span>
                            <span class="block text-xs font-semibold text-slate-500">GPS Attendance</span>
                        </span>
                    </a>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('profile.edit') }}"><x-avatar-initials :name="auth()->user()->name" size="sm" /></a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="rounded-2xl bg-slate-950 px-3 py-2 text-xs font-bold text-white">Keluar</button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="px-4">
                @if (session('success'))
                    <x-alert>{{ session('success') }}</x-alert>
                @endif
                @if ($errors->any())
                    <x-alert type="error">{{ $errors->first() }}</x-alert>
                @endif
                {{ $slot }}
            </main>

            @php
                $nav = [
                    ['Beranda', 'employee.dashboard', 'employee.dashboard', 'M3 11l9-8 9 8M5 10v10h14V10'],
                    ['Absen', 'employee.attendance.show', 'employee.attendance.show', 'M9 12l2 2 4-5M4 5h16v16H4z'],
                    ['Riwayat', 'employee.attendance.history', 'employee.attendance.history', 'M12 6v6l4 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
                    ['Izin', 'employee.leave-requests.index', 'employee.leave-requests.*', 'M8 7h8M8 11h8M8 15h5M5 3h14v18H5z'],
                    ['Profil', 'profile.edit', 'profile.*', 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm8 9a8 8 0 1 0-16 0'],
                ];
            @endphp
            <nav class="fixed inset-x-0 bottom-0 z-40 mx-auto max-w-2xl px-3 pb-3">
                <div class="grid grid-cols-5 rounded-3xl border border-white/80 bg-white/95 p-2 text-center text-[11px] font-bold text-slate-500 shadow-2xl shadow-slate-900/15 backdrop-blur-xl">
                    @foreach ($nav as [$label, $route, $active, $icon])
                        <a href="{{ route($route) }}" class="rounded-2xl px-1 py-2 transition {{ request()->routeIs($active) ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/25' : 'hover:bg-slate-50 hover:text-indigo-700' }}">
                            <svg class="mx-auto mb-1 h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icon }}"/></svg>
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </nav>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
