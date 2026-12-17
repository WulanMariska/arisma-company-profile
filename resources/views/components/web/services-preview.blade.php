
{{-- Props: services, servicesIntro, additionalServices --}}
@props([
    'services' => [],
    'servicesIntro' => [],
    'additionalServices' => [],
])

<section class="relative z-0 -mt-28 w-full bg-gradient-to-br from-blue-800 via-blue-900 to-brand-navy px-5 pt-40 pb-14 font-brand text-white sm:px-8 sm:pt-44 sm:pb-16 lg:px-12">
    <div class="mx-auto max-w-7xl">

        {{-- Judul Section --}}
        <h2 class="text-xl font-bold tracking-wide text-brand-gold sm:text-2xl">
            LAYANAN & PRODUK KAMI
        </h2>

        {{-- Pengantar Layanan --}}
        <div class="mt-7 grid gap-5 md:grid-cols-2 md:gap-10">
            <h3 class="max-w-lg text-xl font-semibold leading-snug sm:text-2xl">
                {{ $servicesIntro['title'] ?? '' }}
            </h3>

            <p class="text-sm leading-relaxed text-white/90">
                {{ $servicesIntro['description'] ?? '' }}
            </p>
        </div>

        {{-- Daftar Layanan --}}
        <div class="mt-7">
            @foreach ($services as $service)
                <a
                    href="{{ $service['url'] ?? '/layanan' }}"
                    class="group grid grid-cols-[48px_1fr_32px] items-center gap-3 border-b border-white/40 py-3 transition hover:bg-white/5 sm:grid-cols-[62px_1fr_36px] sm:gap-4"
                >
                    {{-- Nomor --}}
                    <span class="text-3xl font-light leading-none text-brand-gold sm:text-4xl">
                        {{ $service['number'] ?? '' }}
                    </span>

                    {{-- Informasi Layanan --}}
                    <div class="min-w-0 border-l border-white/70 pl-3 sm:pl-4">
                        <h4 class="text-sm font-bold leading-snug sm:text-base">
                            {{ $service['title'] ?? '' }}
                        </h4>

                        <p class="mt-1 text-2xs leading-relaxed text-white/75 sm:text-xs">
                            {{ $service['description'] ?? '' }}
                        </p>
                    </div>

                    {{-- Ikon Detail --}}
                    <span class="flex h-7 w-7 items-center justify-center rounded-full border border-brand-gold text-brand-gold transition group-hover:bg-brand-gold group-hover:text-brand-navy sm:h-8 sm:w-8">
                        <span aria-hidden="true">↗</span>
                    </span>
                </a>
            @endforeach
        </div>

        {{-- Layanan Tambahan --}}
        @if (count($additionalServices))
            <div class="mt-6">
                <p class="text-xs text-white/90 sm:text-sm">
                    Juga melayani:
                </p>

                @php
                    $additionalServiceSlugs = [
                        'Penasihat Berjangka' => 'Penasihat',
                        'Aktivitas Konsultasi Bisnis dan Broker Bisnis' => 'Konsultasi',
                        'Aktivitas Penunjang Jasa Keuangan Lainnya' => 'Jasa',
                        'Perdagangan Besar Atas Dasar Balas Jasa (Fee) atau Kontrak' => 'Fee',
                    ];
                @endphp

                <div class="mt-4 flex flex-wrap justify-center gap-2 sm:gap-3">
                    @foreach ($additionalServices as $additionalService)
                        @php
                            $slug = $additionalServiceSlugs[$additionalService] ?? null;
                        @endphp

                        @if ($slug)
                            <a
                                href="{{ route('services.detail', ['slug' => $slug]) }}"
                                class="rounded-full border border-brand-gold px-3 py-1.5 text-2xs font-semibold text-brand-gold transition hover:bg-brand-gold hover:text-brand-navy sm:text-xs"
                            >
                                {{ $additionalService }}
                            </a>
                        @else
                            <span class="rounded-full border border-brand-gold px-3 py-1.5 text-2xs font-semibold text-brand-gold sm:text-xs">
                                {{ $additionalService }}
                            </span>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Tombol Kenali Layanan Kami --}}
        <div class="mt-8 flex justify-center">
            <a
                href="{{ $servicesIntro['url'] ?? '/layanan' }}"
                class="inline-flex items-center gap-3 rounded-full bg-white px-6 py-3 text-sm font-semibold text-brand-navy shadow-md transition hover:bg-brand-gold"
            >
                Kenali Layanan Kami
                <span aria-hidden="true">→</span>
            </a>
        </div>

    </div>
</section>
