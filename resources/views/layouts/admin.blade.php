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
    @php
        $links = [
            ['Dashboard', 'admin.dashboard', 'admin/dashboard', 'M3 12l9-9 9 9M5 10v10h14V10'],
            ['Karyawan', 'admin.employees.index', 'admin/employees*', 'M16 11a4 4 0 1 0-8 0m12 10a8 8 0 1 0-16 0'],
            ['Divisi', 'admin.departments.index', 'admin/departments*', 'M4 6h16M4 12h16M4 18h10'],
            ['Jabatan', 'admin.positions.index', 'admin/positions*', 'M9 6h6M8 10h8M6 14h12M7 4h10v16H7z'],
            ['Shift Kerja', 'admin.shifts.index', 'admin/shifts*', 'M12 6v6l4 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
            ['Lokasi Kantor', 'admin.work-locations.index', 'admin/work-locations*', 'M12 21s7-4.5 7-11a7 7 0 1 0-14 0c0 6.5 7 11 7 11Zm0-8a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z'],
            ['Absensi Hari Ini', 'admin.attendances.today', 'admin/attendances/today', 'M9 12l2 2 4-5M4 5h16v16H4z'],
            ['Laporan', 'admin.attendances.reports', 'admin/attendances/reports*', 'M6 20V4h8l4 4v12H6Zm8-16v5h5'],
            ['Izin & Cuti', 'admin.leave-requests.index', 'admin/leave-requests*', 'M8 7h8M8 11h8M8 15h5M5 3h14v18H5z'],
            ['Pengaturan', 'profile.edit', 'profile', 'M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM19.4 15a1.7 1.7 0 0 0 .34 1.88l.05.06-1.9 3.3-.08-.03a1.7 1.7 0 0 0-1.84.4l-.05.05a1.7 1.7 0 0 0-.48 1.34H8.56a1.7 1.7 0 0 0-.48-1.34l-.05-.05a1.7 1.7 0 0 0-1.84-.4l-.08.03-1.9-3.3.05-.06A1.7 1.7 0 0 0 4.6 15H4v-6h.6a1.7 1.7 0 0 0-.34-1.88l-.05-.06 1.9-3.3.08.03a1.7 1.7 0 0 0 1.84-.4l.05-.05A1.7 1.7 0 0 0 8.56 2h6.88a1.7 1.7 0 0 0 .48 1.34l.05.05a1.7 1.7 0 0 0 1.84.4l.08-.03 1.9 3.3-.05.06A1.7 1.7 0 0 0 19.4 9h.6v6h-.6Z'],
        ];
    @endphp

    <div x-data="{ sidebarOpen: false }" class="min-h-screen bg-[radial-gradient(circle_at_top_left,_rgba(99,102,241,0.16),_transparent_34%),linear-gradient(180deg,#f8fafc_0%,#eef2ff_42%,#f8fafc_100%)]">
        <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-40 bg-slate-950/40 lg:hidden" @click="sidebarOpen = false"></div>

        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'" class="fixed inset-y-0 left-0 z-50 flex w-80 flex-col border-r border-white/70 bg-white/90 shadow-2xl shadow-slate-900/10 backdrop-blur-xl transition-transform duration-300 lg:w-72">
            <div class="flex h-20 items-center justify-between px-5">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <x-app-logo-mark />
                    <span>
                        <span class="block text-xl font-black tracking-tight text-slate-950">DIRA</span>
                        <span class="block text-xs font-semibold text-slate-500">Digital Attendance</span>
                    </span>
                </a>
                <button class="rounded-2xl p-2 text-slate-500 hover:bg-slate-100 lg:hidden" @click="sidebarOpen = false">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6 6 18"/></svg>
                </button>
            </div>

            <div class="mx-5 rounded-2xl bg-gradient-to-br from-indigo-600 to-blue-600 p-4 text-white shadow-lg shadow-indigo-500/20">
                <p class="text-xs font-semibold text-indigo-100">DIRA Assistant</p>
                <p class="mt-1 text-sm font-bold leading-5">Absensi GPS & laporan kehadiran dalam satu dashboard.</p>
            </div>

            <nav class="mt-5 flex-1 space-y-1 overflow-y-auto px-3 pb-5">
                @foreach ($links as [$label, $route, $pattern, $icon])
                    <a href="{{ route($route) }}" class="group flex items-center gap-3 rounded-2xl px-3 py-2.5 text-sm font-bold transition {{ request()->is($pattern) ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/20' : 'text-slate-600 hover:bg-white hover:text-indigo-700 hover:shadow-sm' }}">
                        <svg class="h-5 w-5 shrink-0 {{ request()->is($pattern) ? 'text-white' : 'text-slate-400 group-hover:text-indigo-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icon }}"/></svg>
                        <span>{{ $label }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="border-t border-slate-100 p-4">
                <div class="flex items-center gap-3 rounded-2xl bg-slate-50 p-3">
                    <x-avatar-initials :name="auth()->user()->name" size="sm" />
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-bold text-slate-900">{{ auth()->user()->name }}</p>
                        <p class="truncate text-xs text-slate-500">{{ auth()->user()->email }}</p>
                    </div>
                </div>
            </div>
        </aside>

        <div class="lg:pl-72">
            <header class="sticky top-0 z-30 border-b border-white/70 bg-white/80 backdrop-blur-xl">
                <div class="mx-auto flex h-20 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                    <div class="flex items-center gap-3">
                        <button class="rounded-2xl border border-slate-200 bg-white p-2 text-slate-700 shadow-sm lg:hidden" @click="sidebarOpen = true">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.22em] text-indigo-600">{{ auth()->user()->role }}</p>
                            <h1 class="text-lg font-black tracking-tight text-slate-950 sm:text-xl">{{ $heading ?? 'Dashboard' }}</h1>
                        </div>
                    </div>

                    <div class="hidden max-w-sm flex-1 md:block">
                        <div class="relative">
                            <svg class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m21 21-4.3-4.3M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15Z"/></svg>
                            <input type="search" placeholder="Cari karyawan, laporan, atau lokasi..." class="w-full rounded-2xl border-slate-200 bg-white/80 py-2.5 pl-11 pr-4 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('profile.edit') }}" class="hidden items-center gap-2 rounded-2xl border border-slate-200 bg-white px-3 py-2 text-sm font-bold text-slate-700 shadow-sm hover:bg-slate-50 sm:flex">
                            <x-avatar-initials :name="auth()->user()->name" size="sm" />
                            <span>{{ str(auth()->user()->name)->before(' ') }}</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-button variant="dark">Keluar</x-button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
                @if (session('success'))
                    <x-alert>{{ session('success') }}</x-alert>
                @endif
                @if ($errors->any())
                    <x-alert type="error">{{ $errors->first() }}</x-alert>
                @endif
                {{ $slot }}
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
