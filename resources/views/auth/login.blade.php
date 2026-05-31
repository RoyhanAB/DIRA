<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk ke DIRA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-900 antialiased">
    <main class="relative grid min-h-screen overflow-hidden lg:grid-cols-[1.05fr_0.95fr]">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_20%,rgba(99,102,241,0.45),transparent_30%),radial-gradient(circle_at_80%_10%,rgba(14,165,233,0.24),transparent_26%),linear-gradient(135deg,#020617_0%,#111827_48%,#1e1b4b_100%)]"></div>
        <div class="absolute inset-0 opacity-[0.08]" style="background-image: linear-gradient(#fff 1px, transparent 1px), linear-gradient(90deg,#fff 1px, transparent 1px); background-size: 44px 44px;"></div>

        <section class="relative hidden min-h-screen items-center px-10 py-12 lg:flex">
            <div class="mx-auto max-w-2xl text-white">
                <div class="flex items-center gap-4">
                    <x-app-logo-mark class="h-14 w-14 rounded-3xl" />
                    <div>
                        <p class="text-3xl font-black tracking-tight">DIRA</p>
                        <p class="text-sm font-semibold text-indigo-100">Digital Attendance & Reporting Assistant</p>
                    </div>
                </div>

                <h1 class="mt-12 max-w-xl text-5xl font-black leading-tight tracking-tight">
                    Absensi GPS & laporan kehadiran dalam satu dashboard.
                </h1>
                <p class="mt-5 max-w-xl text-lg leading-8 text-slate-300">
                    Pantau kehadiran tim, validasi lokasi, dan kelola laporan karyawan dengan mudah.
                </p>

                <div class="mt-10 grid max-w-xl gap-4 sm:grid-cols-3">
                    @foreach ([['GPS Valid', 'Radius kantor terukur'], ['Selfie Aman', 'Bukti kehadiran rapi'], ['Laporan Siap', 'Excel dan PDF']] as [$title, $copy])
                        <div class="rounded-3xl border border-white/10 bg-white/10 p-4 backdrop-blur">
                            <div class="mb-3 grid h-10 w-10 place-items-center rounded-2xl bg-white/15 text-emerald-300">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 12l2 2 4-5"/><path d="M12 21s7-4.5 7-11a7 7 0 1 0-14 0c0 6.5 7 11 7 11Z"/></svg>
                            </div>
                            <p class="font-bold">{{ $title }}</p>
                            <p class="mt-1 text-sm text-slate-300">{{ $copy }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="relative flex min-h-screen items-center justify-center px-4 py-10">
            <div class="w-full max-w-md">
                <div class="mb-8 text-center lg:hidden">
                    <div class="flex justify-center"><x-app-logo-mark class="h-14 w-14 rounded-3xl" /></div>
                    <h1 class="mt-4 text-3xl font-black text-white">DIRA</h1>
                    <p class="mt-2 text-sm text-slate-300">Absensi GPS & laporan kehadiran dalam satu dashboard.</p>
                </div>

                <div class="rounded-[2rem] border border-white/80 bg-white/95 p-6 shadow-2xl shadow-slate-950/30 backdrop-blur-xl sm:p-8">
                    <div class="mb-7">
                        <p class="text-xs font-bold uppercase tracking-[0.22em] text-indigo-600">Masuk ke DIRA</p>
                        <h2 class="mt-2 text-2xl font-black tracking-tight text-slate-950">Kelola kehadiran tim secara real-time.</h2>
                        <p class="mt-2 text-sm leading-6 text-slate-500">Kelola check-in, check-out, izin, shift, dan rekap kehadiran tim secara real-time.</p>
                    </div>

                    <x-auth-session-status class="mb-4" :status="session('status')" />

                    @if ($errors->any())
                        <x-alert type="error">{{ $errors->first() }}</x-alert>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="space-y-5">
                        @csrf

                        <label class="dira-label" for="email">
                            Email
                            <input id="email" class="dira-field mt-2" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="owner@dira.test">
                        </label>

                        <label class="dira-label" for="password">
                            Password
                            <input id="password" class="dira-field mt-2" type="password" name="password" required autocomplete="current-password" placeholder="password">
                        </label>

                        <div class="flex items-center justify-between gap-3">
                            <label for="remember_me" class="inline-flex items-center text-sm font-semibold text-slate-600">
                                <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                                <span class="ms-2">Ingat saya</span>
                            </label>

                            @if (Route::has('password.request'))
                                <a class="text-sm font-bold text-indigo-700 hover:text-indigo-500" href="{{ route('password.request') }}">
                                    Lupa password?
                                </a>
                            @endif
                        </div>

                        <x-button class="w-full py-3.5">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><path d="M10 17l5-5-5-5M15 12H3"/></svg>
                            Masuk Dashboard
                        </x-button>
                    </form>

                    <div class="mt-7 rounded-3xl border border-indigo-100 bg-indigo-50/80 p-4">
                        <div class="flex items-center justify-between gap-3">
                            <p class="text-sm font-black text-slate-900">Demo account DIRA</p>
                            <span class="rounded-full bg-white px-2.5 py-1 text-xs font-bold text-indigo-700">password</span>
                        </div>
                        <div class="mt-3 grid gap-2 text-sm text-slate-600">
                            <p><span class="font-bold text-slate-900">Owner:</span> owner@dira.test</p>
                            <p><span class="font-bold text-slate-900">Admin:</span> admin@dira.test</p>
                            <p><span class="font-bold text-slate-900">Employee:</span> employee@dira.test</p>
                        </div>
                    </div>
                </div>

                <p class="mt-6 text-center text-xs font-semibold text-slate-400">DIRA membantu bisnis kecil memantau absensi dengan rapi, valid, dan siap dilaporkan.</p>
            </div>
        </section>
    </main>
</body>
</html>
