
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Admin Panel' }} - {{ config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

@php
    $pageTitle = match (true) {
        request()->routeIs('admin.dashboard') => 'Dashboard',
        request()->routeIs('admin.home-page-settings.*') => 'Pengaturan Hero',
        request()->routeIs('admin.home-page-content.*'),
        request()->routeIs('admin.home-page-features.*') => 'Pengaturan Beranda',
        request()->routeIs('admin.about-page-settings.*') => 'Tentang Kami',
        request()->routeIs('admin.service-page-settings.*') => 'Pengaturan Halaman Layanan',
        request()->routeIs('admin.service-details.*') => 'Detail Layanan dan Produk',
        request()->routeIs('admin.services.*') => 'Data Layanan dan Produk',
        request()->routeIs('admin.galleries.settings.*') => 'Pengaturan Halaman Galeri',
        request()->routeIs('admin.galleries.*') => 'Data Foto Galeri',
        request()->routeIs('admin.contact-page-settings.*') => 'Pengaturan Hero Kontak',
        request()->routeIs('admin.contact-form-settings.*') => 'Setting Kontak',
        request()->routeIs('admin.contact-messages.*') => 'Pesan Masuk',
        request()->routeIs('admin.global-settings.*') => 'Pengaturan Global',
        request()->routeIs('admin.price-request-settings.*') => 'Kartu Permintaan Harga',
        default => 'Admin Panel',
    };

    $adminName = auth()->user()->name ?? 'Admin';
    $nameParts = preg_split('/\s+/', trim($adminName));
    $adminInitials = '';

    foreach (array_slice($nameParts, 0, 2) as $part) {
        $adminInitials .= mb_substr($part, 0, 1);
    }
@endphp

<body class="min-h-screen bg-gray-100 font-sans antialiased">

    <div
        x-data="{ sidebarOpen: false, profileOpen: false }"
        @keydown.escape.window="sidebarOpen = false; profileOpen = false"
        class="flex min-h-screen flex-col md:flex-row"
    >

        {{-- SIDEBAR --}}
        <x-admin.sidebar />


        {{-- MAIN AREA --}}
        <div class="flex min-h-screen min-w-0 flex-1 flex-col">

            {{-- NAVBAR ADMIN --}}
            <header class="sticky top-0 z-30 border-b border-gray-200 bg-white shadow-sm">

                <div class="flex min-h-[76px] items-center justify-between gap-3 px-4 py-3 sm:min-h-[88px] sm:px-6 lg:px-8">

                    {{-- BAGIAN KIRI --}}
                    <div class="flex min-w-0 items-center gap-3 sm:gap-4">

                        {{-- TOMBOL HAMBURGER --}}
                        <button
                            type="button"
                            @click="sidebarOpen = !sidebarOpen"
                            :aria-expanded="sidebarOpen.toString()"
                            aria-controls="admin-sidebar"
                            :aria-label="sidebarOpen ? 'Tutup sidebar' : 'Buka sidebar'"
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg text-brand-navy transition hover:bg-brand-gold/10 hover:text-brand-gold focus:outline-none focus:ring-2 focus:ring-brand-gold"
                        >
                            <svg
                                x-show="!sidebarOpen"
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-6 w-6"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M4 6h16M4 12h16M4 18h16"
                                />
                            </svg>

                            <svg
                                x-show="sidebarOpen"
                                x-cloak
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-6 w-6"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M6 18L18 6M6 6l12 12"
                                />
                            </svg>
                        </button>


                        {{-- JUDUL DAN BREADCRUMB --}}
                        <div class="min-w-0">

                            <h1 class="truncate text-lg font-bold text-brand-navy sm:text-xl lg:text-2xl">
                                {{ $pageTitle }}
                            </h1>

                            <div class="mt-1 flex min-w-0 items-center gap-2 text-xs text-gray-500 sm:text-sm">

                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-4 w-4 shrink-0 text-brand-gold"
                                    viewBox="0 0 24 24"
                                    fill="currentColor"
                                >
                                    <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
                                </svg>

                                <span class="shrink-0">Beranda</span>

                                <span class="shrink-0">›</span>

                                <span class="truncate font-medium text-gray-600">
                                    {{ $pageTitle }}
                                </span>

                            </div>
                        </div>

                    </div>


                    {{-- PROFIL ADMIN --}}
                    <div class="relative shrink-0">

                        <button
                            type="button"
                            @click="profileOpen = !profileOpen"
                            :aria-expanded="profileOpen.toString()"
                            class="flex items-center gap-2 rounded-xl p-1.5 transition hover:bg-gray-50 sm:gap-3 sm:p-2"
                        >

                            {{-- INISIAL ADMIN --}}
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-gold text-sm font-bold text-brand-navy sm:h-12 sm:w-12">
                                {{ strtoupper($adminInitials ?: 'A') }}
                            </div>


                            {{-- NAMA ADMIN --}}
                            <div class="hidden text-left sm:block">

                                <p class="max-w-[150px] truncate text-sm font-bold text-brand-navy">
                                    {{ $adminName }}
                                </p>

                                <p class="text-xs text-gray-500">
                                    Administrator
                                </p>

                            </div>


                            {{-- IKON DROPDOWN --}}
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="hidden h-4 w-4 text-brand-navy transition sm:block"
                                :class="profileOpen ? 'rotate-180' : ''"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="m19 9-7 7-7-7"
                                />
                            </svg>

                        </button>


                        {{-- DROPDOWN PROFIL --}}
                        <div
                            x-show="profileOpen"
                            x-cloak
                            @click.outside="profileOpen = false"
                            x-transition
                            class="absolute right-0 top-full z-50 mt-3 w-56 overflow-hidden rounded-xl border border-gray-100 bg-white shadow-xl"
                        >

                            <div class="border-b border-gray-100 px-4 py-3">

                                <p class="truncate text-sm font-semibold text-brand-navy">
                                    {{ $adminName }}
                                </p>

                                <p class="text-xs text-gray-500">
                                    Administrator
                                </p>

                            </div>


                            <div class="p-2">

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf

                                    <button
                                        type="submit"
                                        class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-gray-600 transition hover:bg-brand-gold/10 hover:text-brand-navy"
                                    >
                                        <span class="text-brand-gold">↪</span>
                                        Logout
                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            </header>


            {{-- KONTEN UTAMA --}}
            <main class="mx-auto w-full max-w-7xl min-w-0 flex-1 px-4 py-5 sm:px-6 sm:py-6 lg:px-8">

                {{-- NOTIFIKASI GLOBAL SUKSES --}}
                <x-ui.flash-message
                    :message="session('success')"
                    type="success"
                    class="mb-4"
                />

                {{-- NOTIFIKASI GLOBAL ERROR --}}
                <x-ui.flash-message
                    :message="session('error')"
                    type="error"
                    class="mb-4"
                />

                {{-- KONTEN HALAMAN CMS --}}
                @yield('content')

            </main>

        </div>

    </div>

</body>
</html>
