
{{-- Props: cta (data ajakan kerja sama perusahaan) --}}
@props([
    'cta' => [],
])

@php
    $ctaTitle = $cta['title'] ?? 'Siap bekerja sama dengan PT. Arisma Smart Solution?';
    $companyText = 'PT. Arisma';
    $companyPosition = strpos($ctaTitle, $companyText);
@endphp

<section class="bg-white px-3 py-8 font-brand sm:px-8 sm:py-10 lg:px-12">
    <div class="relative mx-auto flex max-w-7xl items-center justify-between gap-5 overflow-hidden rounded-2xl bg-gradient-to-r from-[#FFE34D] via-[#FFD21A] to-[#F0AE00] px-5 py-7 sm:px-8 sm:py-9 lg:px-10">

        {{-- Hiasan lingkaran sisi kanan --}}
        <div class="pointer-events-none absolute -right-8 -top-16 h-48 w-48 rounded-full border border-[#B88700]/40 sm:-right-5 sm:h-56 sm:w-56">
            <div class="absolute inset-5 rounded-full border border-[#B88700]/30"></div>
            <div class="absolute inset-10 rounded-full border border-[#B88700]/25"></div>
        </div>

        {{-- Konten CTA --}}
        <div class="relative z-10 max-w-2xl">

            <h2 class="max-w-xl text-xl font-bold leading-tight text-brand-navy sm:text-2xl lg:text-3xl">

                @if ($companyPosition !== false)
                    {{ substr($ctaTitle, 0, $companyPosition) }}
                    <span class="block">
                        {{ substr($ctaTitle, $companyPosition) }}
                    </span>
                @else
                    {{ $ctaTitle }}
                @endif

            </h2>

            <p class="mt-3 max-w-lg text-xs leading-relaxed text-brand-navy sm:text-sm">
                {{ $cta['description'] ?? '' }}
            </p>
        </div>

        {{-- Tombol CTA --}}
        <div class="relative z-10 shrink-0">
            <a
                href="{{ url($cta['url'] ?? '/kontak') }}"
                class="inline-flex items-center gap-2 rounded-full bg-brand-navy px-4 py-2.5 text-[10px] font-semibold text-white transition-colors duration-200 hover:bg-white hover:text-brand-navy sm:px-5 sm:text-xs"
            >
                {{ $cta['button'] ?? 'Hubungi Kami' }}
                <span aria-hidden="true">→</span>
            </a>
        </div>

    </div>
</section>
