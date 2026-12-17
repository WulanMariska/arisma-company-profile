
{{-- Sidebar Admin --}}

{{-- Backdrop khusus tampilan mobile --}}
<div
    x-show="sidebarOpen"
    x-cloak
    @click="sidebarOpen = false"
    x-transition.opacity
    class="fixed inset-0 z-40 bg-black/50 md:hidden"
></div>

<aside
    class="fixed inset-y-0 left-0 z-50 flex h-screen w-72 shrink-0 flex-col overflow-hidden bg-brand-navy text-white shadow-xl transition-transform duration-300 ease-in-out md:sticky md:top-0 md:z-auto md:translate-x-0 md:shadow-none"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
>

    {{-- BRAND --}}
    <div class="shrink-0 border-b border-white/10 px-5 py-6">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
            <img
                src="{{ asset('images/logo.jpeg') }}"
                alt="Logo PT. Arisma Smart Solution"
                class="h-12 w-12 shrink-0 rounded-lg object-contain"
            >

            <div class="min-w-0">
                <h1 class="text-sm font-bold leading-snug tracking-wide">
                    PT. Arisma Smart Solution
                </h1>

                <p class="mt-1 text-[9px] font-medium tracking-[0.15em] text-brand-gold">
                    CONTENT MANAGEMENT
                </p>
            </div>
        </a>
    </div>


    {{-- NAVIGATION --}}
    <nav class="min-h-0 flex-1 space-y-7 overflow-y-auto overscroll-contain px-4 py-6">

        {{-- MENU UTAMA --}}
        <div>
            <p class="mb-3 px-3 text-xs font-semibold uppercase tracking-wider text-brand-gold">
                Menu Utama
            </p>

            <div class="space-y-1">

                {{-- DASHBOARD --}}
                <a
                    href="{{ route('admin.dashboard') }}"
                    @click="if (window.innerWidth < 768) sidebarOpen = false"
                    @class([
                        'flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium transition',
                        'bg-white/10 text-brand-gold' => request()->routeIs('admin.dashboard'),
                        'text-white hover:bg-white/10' => !request()->routeIs('admin.dashboard'),
                    ])
                >
                    <img
                        src="{{ asset('images/ikon_dashboard2..png') }}"
                        alt="Dashboard"
                        class="h-5 w-5 shrink-0 object-contain"
                    >
                    Dashboard
                </a>


                {{-- DROPDOWN BERANDA --}}
                <div
                    x-data="{ open: {{ request()->routeIs('admin.home-page-settings.*') || request()->routeIs('admin.home-page-content.*') || request()->routeIs('admin.home-page-features.*') ? 'true' : 'false' }} }"
                    class="space-y-1"
                >
                    <button
                        type="button"
                        @click="open = !open"
                        class="flex w-full items-center justify-between rounded-lg px-3 py-3 text-sm transition hover:bg-white/10 hover:text-brand-gold"
                        :class="open ? 'bg-white/10 text-brand-gold' : 'text-white/80'"
                    >
                        <span class="flex items-center gap-3">
                            <img
                                src="{{ asset('images/ikon beranda.png') }}"
                                alt=""
                                class="h-5 w-5 object-contain"
                            >
                            Beranda
                        </span>

                        <span class="text-xs transition-transform duration-200" :class="open ? 'rotate-180' : ''">
                            ▼
                        </span>
                    </button>

                    <div x-show="open" x-cloak class="ml-5 space-y-1">
                        <a
                            href="{{ route('admin.home-page-settings.edit') }}"
                            @click="if (window.innerWidth < 768) sidebarOpen = false"
                            @class([
                                'block rounded-lg px-3 py-2.5 text-xs transition',
                                'bg-white/10 font-semibold text-brand-gold' => request()->routeIs('admin.home-page-settings.*'),
                                'text-white/70 hover:bg-white/10 hover:text-white' => !request()->routeIs('admin.home-page-settings.*'),
                            ])
                        >
                            Pengaturan Hero
                        </a>

                        <a
                            href="{{ route('admin.home-page-content.edit') }}"
                            @click="if (window.innerWidth < 768) sidebarOpen = false"
                            @class([
                                'block rounded-lg px-3 py-2.5 text-xs transition',
                                'bg-white/10 font-semibold text-brand-gold' => request()->routeIs('admin.home-page-content.*') || request()->routeIs('admin.home-page-features.*'),
                                'text-white/70 hover:bg-white/10 hover:text-white' => !request()->routeIs('admin.home-page-content.*') && !request()->routeIs('admin.home-page-features.*'),
                            ])
                        >
                            Pengaturan Beranda
                        </a>
                    </div>
                </div>


                {{-- TENTANG KAMI --}}
                <a
                    href="{{ route('admin.about-page-settings.edit') }}"
                    @click="if (window.innerWidth < 768) sidebarOpen = false"
                    @class([
                        'flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium transition',
                        'bg-white/10 text-brand-gold' => request()->routeIs('admin.about-page-settings.*'),
                        'text-white/80 hover:bg-white/10 hover:text-brand-gold' => !request()->routeIs('admin.about-page-settings.*'),
                    ])
                >
                    <img
                        src="{{ asset('images/ikon tentang kami.png') }}"
                        alt=""
                        class="h-5 w-5 object-contain"
                    >
                    Tentang Kami
                </a>


                {{-- DROPDOWN LAYANAN DAN PRODUK --}}
                <div
                    x-data="{ open: {{ request()->routeIs('admin.services.*') || request()->routeIs('admin.service-page-settings.*') || request()->routeIs('admin.service-details.*') ? 'true' : 'false' }} }"
                    class="space-y-1"
                >
                    <button
                        type="button"
                        @click="open = !open"
                        class="flex w-full items-center justify-between rounded-lg px-3 py-3 text-sm transition hover:bg-white/10 hover:text-brand-gold"
                        :class="open ? 'bg-white/10 text-brand-gold' : 'text-white/80'"
                    >
                        <span class="flex items-center gap-3">
                            <img
                                src="{{ asset('images/ikon layanan.png') }}"
                                alt=""
                                class="h-5 w-5 object-contain"
                            >
                            Data Layanan dan Produk
                        </span>

                        <span class="text-xs transition-transform duration-200" :class="open ? 'rotate-180' : ''">
                            ▼
                        </span>
                    </button>

                    <div x-show="open" x-cloak class="ml-5 space-y-1">
                        <a
                            href="{{ route('admin.service-page-settings.edit') }}"
                            @click="if (window.innerWidth < 768) sidebarOpen = false"
                            @class([
                                'flex items-center gap-3 rounded-lg px-3 py-2.5 text-xs transition',
                                'bg-white/10 font-semibold text-brand-gold' => request()->routeIs('admin.service-page-settings.*'),
                                'text-white/70 hover:bg-white/10 hover:text-white' => !request()->routeIs('admin.service-page-settings.*'),
                            ])
                        >
                            <img
                                src="{{ asset('images/layanan2.png') }}"
                                alt=""
                                class="h-5 w-5 shrink-0 object-contain"
                            >
                            Pengaturan Halaman Layanan
                        </a>

                        <a
                            href="{{ route('admin.service-details.index') }}"
                            @click="if (window.innerWidth < 768) sidebarOpen = false"
                            @class([
                                'flex items-center gap-3 rounded-lg px-3 py-2.5 text-xs transition',
                                'bg-white/10 font-semibold text-brand-gold' => request()->routeIs('admin.service-details.*'),
                                'text-white/70 hover:bg-white/10 hover:text-white' => !request()->routeIs('admin.service-details.*'),
                            ])
                        >
                            <img
                                src="{{ asset('images/layanan3.png') }}"
                                alt=""
                                class="h-5 w-5 shrink-0 object-contain"
                            >
                            Detail Layanan dan Produk
                        </a>
                    </div>
                </div>


                {{-- DROPDOWN GALERI --}}
                <div
                    x-data="{ open: {{ request()->routeIs('admin.galleries.*') ? 'true' : 'false' }} }"
                    class="space-y-1"
                >
                    <button
                        type="button"
                        @click="open = !open"
                        class="flex w-full items-center justify-between rounded-lg px-3 py-3 text-sm transition hover:bg-white/10 hover:text-brand-gold"
                        :class="open ? 'bg-white/10 text-brand-gold' : 'text-white/80'"
                    >
                        <span class="flex items-center gap-3">
                            <img
                                src="{{ asset('images/ikon galeri.png') }}"
                                alt=""
                                class="h-5 w-5 object-contain"
                            >
                            Galeri
                        </span>

                        <span class="text-xs transition-transform duration-200" :class="open ? 'rotate-180' : ''">
                            ▼
                        </span>
                    </button>

                    <div x-show="open" x-cloak class="ml-5 space-y-1">
                        <a
                            href="{{ route('admin.galleries.settings.edit') }}"
                            @click="if (window.innerWidth < 768) sidebarOpen = false"
                            @class([
                                'flex items-center gap-3 rounded-lg px-3 py-2.5 text-xs transition',
                                'bg-white/10 font-semibold text-brand-gold' => request()->routeIs('admin.galleries.settings.*'),
                                'text-white/70 hover:bg-white/10 hover:text-white' => !request()->routeIs('admin.galleries.settings.*'),
                            ])
                        >
                            <img
                                src="{{ asset('images/layanan2.png') }}"
                                alt=""
                                class="h-5 w-5 shrink-0 object-contain"
                            >
                            Pengaturan Halaman Galeri
                        </a>

                        <a
                            href="{{ route('admin.galleries.index') }}"
                            @click="if (window.innerWidth < 768) sidebarOpen = false"
                            @class([
                                'flex items-center gap-3 rounded-lg px-3 py-2.5 text-xs transition',
                                'bg-white/10 font-semibold text-brand-gold' => request()->routeIs('admin.galleries.index'),
                                'text-white/70 hover:bg-white/10 hover:text-white' => !request()->routeIs('admin.galleries.index'),
                            ])
                        >
                            <img
                                src="{{ asset('images/ikon galeri.png') }}"
                                alt=""
                                class="h-5 w-5 shrink-0 object-contain"
                            >
                            Data Foto Galeri
                        </a>
                    </div>
                </div>


                {{-- DROPDOWN KONTAK --}}
                <div
                    x-data="{ open: {{ request()->routeIs('admin.contact-messages.*') || request()->routeIs('admin.contact-page-settings.*') || request()->routeIs('admin.contact-form-settings.*') ? 'true' : 'false' }} }"
                    class="space-y-1"
                >
                    <button
                        type="button"
                        @click="open = !open"
                        class="flex w-full items-center justify-between rounded-lg px-3 py-3 text-sm transition hover:bg-white/10 hover:text-brand-gold"
                        :class="open ? 'bg-white/10 text-brand-gold' : 'text-white/80'"
                    >
                        <span class="flex items-center gap-3">
                            <img
                                src="{{ asset('images/ikon kontak.png') }}"
                                alt=""
                                class="h-5 w-5 object-contain"
                            >
                            Kontak
                        </span>

                        <span class="text-xs transition-transform duration-200" :class="open ? 'rotate-180' : ''">
                            ▼
                        </span>
                    </button>

                    <div x-show="open" x-cloak class="ml-5 space-y-1">
                        <a
                            href="{{ route('admin.contact-page-settings.edit') }}"
                            @click="if (window.innerWidth < 768) sidebarOpen = false"
                            @class([
                                'block rounded-lg px-3 py-2.5 text-xs transition',
                                'bg-white/10 font-semibold text-brand-gold' => request()->routeIs('admin.contact-page-settings.*'),
                                'text-white/70 hover:bg-white/10 hover:text-white' => !request()->routeIs('admin.contact-page-settings.*'),
                            ])
                        >
                            Hero
                        </a>

                        <a
                            href="{{ route('admin.contact-form-settings.edit') }}"
                            @click="if (window.innerWidth < 768) sidebarOpen = false"
                            @class([
                                'block rounded-lg px-3 py-2.5 text-xs transition',
                                'bg-white/10 font-semibold text-brand-gold' => request()->routeIs('admin.contact-form-settings.*'),
                                'text-white/70 hover:bg-white/10 hover:text-white' => !request()->routeIs('admin.contact-form-settings.*'),
                            ])
                        >
                            Setting Kontak
                        </a>

                        <a
                            href="{{ route('admin.contact-messages.index') }}"
                            @click="if (window.innerWidth < 768) sidebarOpen = false"
                            @class([
                                'block rounded-lg px-3 py-2.5 text-xs transition',
                                'bg-white/10 font-semibold text-brand-gold' => request()->routeIs('admin.contact-messages.*'),
                                'text-white/70 hover:bg-white/10 hover:text-white' => !request()->routeIs('admin.contact-messages.*'),
                            ])
                        >
                            Pesan Masuk
                        </a>
                    </div>
                </div>

            </div>
        </div>


        {{-- PENGATURAN GLOBAL --}}
        <div>
            <p class="mb-3 px-3 text-xs font-semibold uppercase tracking-wider text-brand-gold">
                Pengaturan
            </p>

            <div
                x-data="{ open: {{ request()->routeIs('admin.global-settings.*') || request()->routeIs('admin.price-request-settings.*') ? 'true' : 'false' }} }"
                class="space-y-1"
            >
                <button
                    type="button"
                    @click="open = !open"
                    class="flex w-full items-center justify-between rounded-lg px-3 py-3 text-sm transition hover:bg-white/10 hover:text-brand-gold"
                    :class="open ? 'bg-white/10 text-brand-gold' : 'text-white/80'"
                >
                    <span class="flex items-center gap-3">
                        <span class="w-5 text-center">⚙</span>
                        Pengaturan Global
                    </span>

                    <span
                        class="text-xs transition-transform duration-200"
                        :class="open ? 'rotate-180' : ''"
                    >
                        ▼
                    </span>
                </button>

                <div x-show="open" x-cloak class="ml-5 space-y-1">

                    {{-- CTA --}}
                    <a
                        href="{{ route('admin.global-settings.cta.edit') }}"
                        @click="if (window.innerWidth < 768) sidebarOpen = false"
                        @class([
                            'block rounded-lg px-3 py-2.5 text-xs transition',
                            'bg-white/10 font-semibold text-brand-gold' => request()->routeIs('admin.global-settings.cta.*'),
                            'text-white/70 hover:bg-white/10 hover:text-white' => !request()->routeIs('admin.global-settings.cta.*'),
                        ])
                    >
                        CTA
                    </a>

                    {{-- FOOTER --}}
                    <a
                        href="{{ route('admin.global-settings.footer.edit') }}"
                        @click="if (window.innerWidth < 768) sidebarOpen = false"
                        @class([
                            'block rounded-lg px-3 py-2.5 text-xs transition',
                            'bg-white/10 font-semibold text-brand-gold' => request()->routeIs('admin.global-settings.footer.*'),
                            'text-white/70 hover:bg-white/10 hover:text-white' => !request()->routeIs('admin.global-settings.footer.*'),
                        ])
                    >
                        Footer
                    </a>

                    {{-- KARTU PERMINTAAN HARGA --}}
                    <a
                        href="{{ route('admin.price-request-settings.edit') }}"
                        @click="if (window.innerWidth < 768) sidebarOpen = false"
                        @class([
                            'block rounded-lg px-3 py-2.5 text-xs transition',
                            'bg-white/10 font-semibold text-brand-gold' => request()->routeIs('admin.price-request-settings.*'),
                            'text-white/70 hover:bg-white/10 hover:text-white' => !request()->routeIs('admin.price-request-settings.*'),
                        ])
                    >
                        Kartu Permintaan Harga
                    </a>

                </div>
            </div>
        </div>

    </nav>


    {{-- LIHAT WEBSITE --}}
    <div class="shrink-0 border-t border-white/10 p-4">
        <a
            href="{{ route('home') }}"
            target="_blank"
            rel="noopener noreferrer"
            class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium text-white/80 transition hover:bg-white/10 hover:text-brand-gold"
        >
            <span class="w-5 text-center">↗</span>
            Lihat Website
        </a>
    </div>


    {{-- LOGOUT --}}
    <div class="shrink-0 border-t border-white/10 p-4">
        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <x-ui.button
                type="submit"
                variant="secondary"
                class="w-full justify-start border-white/20 bg-white/10 text-white hover:bg-white/20"
            >
                <span class="mr-2">↪</span>
                Logout
            </x-ui.button>
        </form>
    </div>

</aside>
