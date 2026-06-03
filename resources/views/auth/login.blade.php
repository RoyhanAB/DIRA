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
    <main class="grid min-h-screen lg:grid-cols-[1.08fr_0.92fr]">
        <section class="relative hidden min-h-screen overflow-hidden border-r border-white/10 bg-slate-950 px-10 py-10 text-white lg:flex">
            <div class="absolute inset-0 opacity-[0.06]" style="background-image: linear-gradient(#fff 1px, transparent 1px), linear-gradient(90deg,#fff 1px, transparent 1px); background-size: 42px 42px;"></div>
            <div class="relative mx-auto flex w-full max-w-5xl flex-col justify-between">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <x-app-logo-mark class="h-14 w-14 rounded-3xl" />
                        <div>
                            <p class="text-3xl font-black tracking-tight">DIRA</p>
                            <p class="text-sm font-semibold text-slate-300">Digital Attendance & Reporting Assistant</p>
                        </div>
                    </div>
                    <span class="rounded-full border border-emerald-400/30 bg-emerald-400/10 px-3 py-1 text-xs font-black text-emerald-200">Live attendance</span>
                </div>

                <div class="grid items-center gap-10 xl:grid-cols-[0.8fr_1.2fr]">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.24em] text-indigo-200">Ops dashboard</p>
                        <h1 class="mt-4 text-5xl font-black leading-tight tracking-tight">Absensi GPS yang siap dipakai setiap hari.</h1>
                        <p class="mt-5 text-base leading-8 text-slate-300">DIRA menggabungkan check-in mobile, validasi lokasi, selfie, approval izin, dan laporan dalam satu alur kerja yang rapi.</p>
                    </div>

                    <div class="rounded-[2rem] border border-white/10 bg-white/[0.06] p-4 shadow-2xl shadow-black/30 backdrop-blur">
                        <div class="rounded-[1.5rem] bg-white p-5 text-slate-900 shadow-2xl shadow-black/20">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-indigo-600">Hari ini</p>
                                    <h2 class="mt-1 text-2xl font-black">Pusat kendali kehadiran</h2>
                                </div>
                                <span class="rounded-full bg-slate-950 px-3 py-1 text-xs font-black text-white">92%</span>
                            </div>

                            <div class="mt-5 grid grid-cols-4 gap-2">
                                @foreach ([['Hadir', 32, 'bg-emerald-50 text-emerald-700'], ['Terlambat', 4, 'bg-amber-50 text-amber-700'], ['Izin', 3, 'bg-sky-50 text-sky-700'], ['Review', 2, 'bg-rose-50 text-rose-700']] as [$label, $value, $classes])
                                    <div class="rounded-2xl {{ $classes }} p-3">
                                        <p class="text-2xl font-black">{{ $value }}</p>
                                        <p class="mt-1 text-xs font-bold">{{ $label }}</p>
                                    </div>
                                @endforeach
                            </div>

                            <div class="mt-5 space-y-3">
                                @foreach ([['Ayu Lestari', '08:02', 'Valid'], ['Bima Pratama', '08:24', 'Late'], ['Citra Wulandari', 'Review', 'Luar Radius']] as [$name, $time, $status])
                                    <div class="flex items-center justify-between rounded-2xl border border-slate-100 bg-slate-50 px-3 py-3">
                                        <div class="flex items-center gap-3">
                                            <x-avatar-initials :name="$name" size="sm" />
                                            <div>
                                                <p class="text-sm font-black">{{ $name }}</p>
                                                <p class="text-xs text-slate-500">{{ $time }}</p>
                                            </div>
                                        </div>
                                        <span class="rounded-full bg-white px-2.5 py-1 text-xs font-black text-slate-600">{{ $status }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-3">
                    @foreach ([['GPS radius', 'Validasi kantor otomatis'], ['Selfie proof', 'Bukti visual per absen'], ['Export report', 'Excel dan PDF siap audit']] as [$title, $copy])
                        <div class="rounded-3xl border border-white/10 bg-white/[0.06] p-4">
                            <p class="font-black">{{ $title }}</p>
                            <p class="mt-1 text-sm text-slate-300">{{ $copy }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="flex min-h-screen items-center justify-center bg-slate-50 px-4 py-10">
            <div class="w-full max-w-md">
                <div class="mb-8 text-center lg:hidden">
                    <div class="flex justify-center"><x-app-logo-mark class="h-14 w-14 rounded-3xl" /></div>
                    <h1 class="mt-4 text-3xl font-black text-slate-950">DIRA</h1>
                    <p class="mt-2 text-sm text-slate-500">Absensi GPS dan laporan kehadiran dalam satu dashboard.</p>
                </div>

                <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-xl shadow-slate-200/80 sm:p-8">
                    <div class="mb-7">
                        <p class="text-xs font-bold uppercase tracking-[0.22em] text-indigo-600">Masuk</p>
                        <h2 class="mt-2 text-2xl font-black tracking-tight text-slate-950">Lanjutkan pekerjaan hari ini.</h2>
                        <p class="mt-2 text-sm leading-6 text-slate-500">Masuk sebagai owner, admin, atau karyawan untuk membuka dashboard DIRA.</p>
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

                    <div class="mt-7 rounded-3xl border border-slate-200 bg-slate-50 p-4">
                        <div class="flex items-center justify-between gap-3">
                            <p class="text-sm font-black text-slate-900">Akun demo</p>
                            <span class="rounded-full bg-white px-2.5 py-1 text-xs font-bold text-indigo-700">password</span>
                        </div>
                        <div class="mt-3 grid gap-2 text-sm text-slate-600">
                            <p><span class="font-bold text-slate-900">Owner:</span> owner@dira.test</p>
                            <p><span class="font-bold text-slate-900">Admin:</span> admin@dira.test</p>
                            <p><span class="font-bold text-slate-900">Employee:</span> employee@dira.test</p>
                        </div>
                    </div>
                </div>

                <p class="mt-6 text-center text-xs font-semibold text-slate-500">DIRA dibuat untuk operasional harian yang cepat, rapi, dan mudah diaudit.</p>
            </div>
        </section>
    </main>
</body>
</html>
