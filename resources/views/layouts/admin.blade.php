<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'DIRA Admin' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>
<body class="bg-slate-100 text-slate-900 antialiased">
    <div class="min-h-screen lg:flex">
        <aside class="border-b border-slate-200 bg-white lg:fixed lg:inset-y-0 lg:w-72 lg:border-b-0 lg:border-r">
            <div class="flex h-16 items-center justify-between px-5">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-lg bg-indigo-600 text-sm font-black text-white">D</span>
                    <span>
                        <span class="block text-lg font-black tracking-wide text-slate-950">DIRA</span>
                        <span class="block text-xs font-medium text-slate-500">GPS Attendance</span>
                    </span>
                </a>
            </div>
            @php
                $links = [
                    ['Dashboard', 'admin.dashboard', 'admin/dashboard'],
                    ['Karyawan', 'admin.employees.index', 'admin/employees*'],
                    ['Divisi', 'admin.departments.index', 'admin/departments*'],
                    ['Jabatan', 'admin.positions.index', 'admin/positions*'],
                    ['Shift', 'admin.shifts.index', 'admin/shifts*'],
                    ['Lokasi Kantor', 'admin.work-locations.index', 'admin/work-locations*'],
                    ['Absensi Hari Ini', 'admin.attendances.today', 'admin/attendances/today'],
                    ['Laporan', 'admin.attendances.reports', 'admin/attendances/reports*'],
                    ['Izin/Cuti', 'admin.leave-requests.index', 'admin/leave-requests*'],
                ];
            @endphp
            <nav class="grid gap-1 px-3 pb-4 lg:py-4">
                @foreach ($links as [$label, $route, $pattern])
                    <a href="{{ route($route) }}" class="rounded-md px-3 py-2 text-sm font-semibold {{ request()->is($pattern) ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-950' }}">{{ $label }}</a>
                @endforeach
            </nav>
        </aside>

        <div class="min-h-screen flex-1 lg:pl-72">
            <header class="sticky top-0 z-20 border-b border-slate-200 bg-white/90 backdrop-blur">
                <div class="flex h-16 items-center justify-between px-4 sm:px-6 lg:px-8">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-indigo-600">{{ auth()->user()->role }}</p>
                        <h1 class="text-lg font-bold text-slate-950">{{ $heading ?? 'Dashboard' }}</h1>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="hidden text-right text-sm sm:block">
                            <span class="block font-semibold">{{ auth()->user()->name }}</span>
                            <span class="block text-xs text-slate-500">{{ auth()->user()->email }}</span>
                        </span>
                        <a href="{{ route('profile.edit') }}" class="rounded-md border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Profil</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="rounded-md bg-slate-950 px-3 py-2 text-sm font-semibold text-white hover:bg-slate-800">Keluar</button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="p-4 sm:p-6 lg:p-8">
                @if (session('success'))
                    <div class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700">{{ session('success') }}</div>
                @endif
                @if ($errors->any())
                    <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
                @endif
                {{ $slot }}
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
