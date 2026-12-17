
{{-- Props: links (array menu navigasi) --}}
@props([
    'links' => [],
])

<nav
    x-data="{ mobileMenuOpen: false }"
    {{ $attributes->merge(['class' => 'relative z-50 w-full']) }}
>
    <div class="mx-auto max-w-7xl px-4 pt-4 sm:px-8 sm:pt-5 lg:px-12">

        {{-- BARIS UTAMA NAVBAR --}}
        <div class="flex items-center justify-between gap-3">

            {{-- IDENTITAS PERUSAHAAN --}}
            <a
                href="{{ url('/') }}"
                class="flex min-w-0 shrink-0 items-center gap-2 sm:gap-2.5"
            >
                <img
                    src="{{ asset('images/logo.jpeg') }}"
                    alt="Logo PT. Arisma Smart Solution"
                    class="h-9 w-auto shrink-0 object-contain sm:h-12"
                >

                <div class="flex min-w-0 flex-col leading-tight">
                    <span class="whitespace-nowrap text-[10px] font-extrabold tracking-wide text-white sm:text-sm">
                        PT. ARISMA
                    </span>

                    <span class="whitespace-nowrap text-[10px] font-extrabold tracking-wide text-brand-gold sm:text-sm">
                        SMART SOLUTION
                    </span>
                </div>
            </a>


            {{-- MENU DESKTOP --}}
            <div class="hidden items-center justify-end gap-1 rounded-full border border-white/30 bg-brand-navy/45 p-1 shadow-xl backdrop-blur-md md:flex lg:gap-1.5 lg:p-1.5">

                @foreach ($links as $link)
                    <a
                        href="{{ url($link['url']) }}"
                        @if ($link['active'] ?? false)
                            aria-current="page"
                        @endif
                        @class([
                            'whitespace-nowrap rounded-full px-3 py-2 text-xs font-semibold transition-all duration-300 lg:px-5 lg:py-2.5 lg:text-sm',
                            'bg-brand-gold text-brand-navy shadow-md' => $link['active'] ?? false,
                            'text-white hover:bg-white/15' => ! ($link['active'] ?? false),
                        ])
                    >
                        {{ $link['label'] }}
                    </a>
                @endforeach

            </div>


            {{-- TOMBOL HAMBURGER MOBILE --}}
            <button
                type="button"
                @click="mobileMenuOpen = !mobileMenuOpen"
                :aria-expanded="mobileMenuOpen.toString()"
                aria-controls="mobile-navigation"
                :aria-label="mobileMenuOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi'"
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-white/30 bg-brand-navy/70 text-white shadow-md backdrop-blur-md transition hover:bg-brand-gold hover:text-brand-navy focus:outline-none focus:ring-2 focus:ring-brand-gold md:hidden"
            >
                {{-- Ikon Hamburger --}}
                <svg
                    x-show="!mobileMenuOpen"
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

                {{-- Ikon Close --}}
                <svg
                    x-show="mobileMenuOpen"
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

        </div>


        {{-- MENU MOBILE --}}
        <div
            id="mobile-navigation"
            x-show="mobileMenuOpen"
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            @click.outside="mobileMenuOpen = false"
            class="absolute left-4 right-4 top-full mt-3 overflow-hidden rounded-2xl border border-white/20 bg-brand-navy/95 p-3 shadow-2xl backdrop-blur-xl md:hidden sm:left-8 sm:right-8"
        >

            <div class="flex flex-col gap-1">

                @foreach ($links as $link)
                    <a
                        href="{{ url($link['url']) }}"
                        @if ($link['active'] ?? false)
                            aria-current="page"
                        @endif
                        @click="mobileMenuOpen = false"
                        @class([
                            'flex items-center rounded-xl px-4 py-3 text-sm font-semibold transition-all duration-200',
                            'bg-brand-gold text-brand-navy shadow-md' => $link['active'] ?? false,
                            'text-white hover:bg-white/10 hover:text-brand-gold' => ! ($link['active'] ?? false),
                        ])
                    >
                        {{ $link['label'] }}
                    </a>
                @endforeach

            </div>

        </div>

    </div>
</nav>
