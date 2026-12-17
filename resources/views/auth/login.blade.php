<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login Admin - PT. Arisma Smart Solution</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-50">

    <main class="grid min-h-screen grid-cols-1 lg:grid-cols-2">

        {{-- LEFT PANEL --}}
        <section
            class="relative flex min-h-[580px] flex-col justify-between overflow-hidden px-8 py-9 text-white sm:px-12 sm:py-12 lg:min-h-screen lg:px-14 xl:px-20"
            style="background: linear-gradient(135deg, #071735 0%, #10295B 55%, #173E80 100%);"
        >

            {{-- Background Decoration --}}
            <div class="pointer-events-none absolute -right-32 -top-32 h-96 w-96 rounded-full border border-white/10"></div>
            <div class="pointer-events-none absolute -right-16 -top-16 h-72 w-72 rounded-full border border-yellow-400/20"></div>
            <div class="pointer-events-none absolute -bottom-40 -left-32 h-96 w-96 rounded-full border border-white/10"></div>

            <div class="pointer-events-none absolute right-0 top-1/3 h-64 w-64 rounded-full bg-blue-400/10 blur-3xl"></div>
            <div class="pointer-events-none absolute bottom-10 left-10 h-48 w-48 rounded-full bg-yellow-400/10 blur-3xl"></div>

            {{-- Brand --}}
            <div class="relative z-10">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-4">
                  <div class="flex h-16 w-16 shrink-0 items-center justify-center">
                        <img
                            src="{{ asset('images/logo.jpeg') }}"
                            alt="Logo PT. Arisma Smart Solution"
                            class="h-full w-full object-contain"
                        >
                    </div>

                    <div>
                        <h1 class="text-sm font-extrabold tracking-wide sm:text-base">
                            PT. ARISMA
                            <span class="block text-yellow-400">SMART SOLUTION</span>
                        </h1>

                        <p class="mt-1 text-[10px] tracking-[0.2em] text-white/60">
                            COMPANY PROFILE
                        </p>
                    </div>
                </a>
            </div>

            {{-- Introduction --}}
            <div class="relative z-10 my-14 w-full max-w-xl lg:my-0">

                <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-yellow-400/40 bg-white/5 px-4 py-2">
                    <span class="h-2 w-2 rounded-full bg-yellow-400"></span>

                    <span class="text-xs font-semibold tracking-wider text-yellow-400">
                        ADMINISTRATOR PANEL
                    </span>
                </div>

                <h2 class="text-4xl font-extrabold leading-tight sm:text-5xl xl:text-[56px]">
                    Kelola Website
                    <span class="mt-1 block text-yellow-400">
                        Lebih Mudah.
                    </span>
                </h2>

                <p class="mt-6 max-w-md text-sm leading-7 text-white/75 sm:text-base">
                    Selamat datang di Content Management System
                    PT. Arisma Smart Solution. Kelola informasi,
                    layanan, produk, dan galeri perusahaan melalui
                    satu tempat.
                </p>

                <div class="mt-8 flex items-center gap-3">
                    <div class="h-1 w-16 rounded-full bg-yellow-400"></div>
                    <div class="h-1 w-5 rounded-full bg-white/30"></div>
                    <div class="h-1 w-2 rounded-full bg-white/20"></div>
                </div>

                {{-- Feature Cards --}}
                <div class="mt-10 grid max-w-md grid-cols-2 gap-3">

                    <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                        <div class="mb-3 flex h-9 w-9 items-center justify-center rounded-lg bg-yellow-400/15 text-xl text-yellow-400">
                            ✦
                        </div>

                        <p class="text-sm font-bold text-white">
                            Kelola Konten
                        </p>

                        <p class="mt-1 text-xs leading-relaxed text-white/60">
                            Perbarui informasi website dengan mudah.
                        </p>
                    </div>

                    <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                        <div class="mb-3 flex h-9 w-9 items-center justify-center rounded-lg bg-yellow-400/15 text-xl text-yellow-400">
                            ◈
                        </div>

                        <p class="text-sm font-bold text-white">
                            Satu Pengelolaan
                        </p>

                        <p class="mt-1 text-xs leading-relaxed text-white/60">
                            Informasi perusahaan dalam satu sistem.
                        </p>
                    </div>

                </div>
            </div>

            {{-- Footer --}}
            <div class="relative z-10 border-t border-white/10 pt-5">
                <p class="text-xs text-white/50">
                    © {{ date('Y') }} PT. Arisma Smart Solution.
                    All rights reserved.
                </p>
            </div>

        </section>


        {{-- RIGHT PANEL --}}
        <section class="flex min-h-screen items-center justify-center bg-gray-50 px-6 py-12 sm:px-12 lg:px-14 xl:px-20">

            <div class="w-full max-w-md">

                {{-- Heading --}}
                <div class="mb-9">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-amber-600">
                        Welcome Back
                    </p>

                    <h2 class="mt-3 text-3xl font-bold text-brand-navy sm:text-4xl">
                        Login Admin
                    </h2>

                    <p class="mt-3 text-sm leading-6 text-gray-500">
                        Silakan masuk menggunakan akun administrator
                        untuk mengelola website perusahaan.
                    </p>
                </div>

                {{-- Session Status --}}
                <x-auth-session-status
                    class="mb-4"
                    :status="session('status')"
                />

                {{-- Login Form --}}
                <form method="POST" action="{{ route('login') }}" class="space-y-6">

                    @csrf

                    {{-- Email --}}
                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold text-gray-700">
                            Email
                        </label>

                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Masukkan email"
                            required
                            autofocus
                            autocomplete="username"
                            class="block w-full rounded-xl border border-gray-300 bg-white px-4 py-3.5 text-sm text-gray-800 outline-none transition focus:border-brand-navy focus:ring-2 focus:ring-blue-900/10"
                        >

                        @error('email')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div>
                        <label for="password" class="mb-2 block text-sm font-semibold text-gray-700">
                            Password
                        </label>

                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Masukkan password"
                            required
                            autocomplete="current-password"
                            class="block w-full rounded-xl border border-gray-300 bg-white px-4 py-3.5 text-sm text-gray-800 outline-none transition focus:border-brand-navy focus:ring-2 focus:ring-blue-900/10"
                        >

                        @error('password')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Button --}}
                    <button
                        type="submit"
                        class="flex w-full items-center justify-center gap-3 rounded-xl bg-brand-navy px-5 py-4 text-sm font-semibold text-white shadow-md transition hover:bg-blue-950 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-brand-navy focus:ring-offset-2"
                    >
                        Login ke Dashboard
                        <span>→</span>
                    </button>

                </form>

                {{-- Back to Website --}}
                <div class="mt-9 border-t border-gray-200 pt-6 text-center">

                    <p class="text-xs text-gray-400">
                        Halaman khusus administrator
                    </p>

                    <a
                        href="{{ route('home') }}"
                        class="mt-3 inline-block text-sm font-semibold text-brand-navy transition hover:text-amber-600"
                    >
                        ← Kembali ke Website
                    </a>

                </div>

                <p class="mt-8 text-center text-xs text-gray-400">
                    © {{ date('Y') }} PT. Arisma Smart Solution
                </p>

            </div>

        </section>

    </main>

</body>
</html>
