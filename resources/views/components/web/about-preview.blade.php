
{{-- Props: about (data ringkasan tentang perusahaan) --}}
@props([
    'about' => [
        'title' => '',
        'heading' => '',
        'description' => '',
        'business_count' => 0,
        'business_summary' => '',
        'advantages' => [],
    ],
])

<section class="bg-[#EDF8FC] px-5 py-8 font-brand sm:px-8 sm:py-10 lg:px-12 lg:py-14">
    <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-6 min-[480px]:grid-cols-2 sm:gap-8 lg:gap-12">

        {{-- Konten kiri --}}
        <div class="min-w-0">
            <span class="block text-xs font-bold uppercase tracking-wider text-brand-gold sm:text-sm">
                {{ $about['title'] }}
            </span>

            <h2 class="mt-2 text-[clamp(1.35rem,2.7vw,2.6rem)] font-bold leading-[1.2] text-black">
                {{ $about['heading'] }}
            </h2>

            <p class="mt-3 text-[clamp(0.78rem,1.2vw,1.1rem)] leading-[1.6] text-gray-700">
                {{ $about['description'] }}
            </p>

            {{-- Tombol tetap hardcoded --}}
            <a
                href="{{ url('/tentang-kami') }}"
                class="mt-5 inline-flex items-center gap-2 rounded-full bg-brand-navy px-5 py-3 text-xs font-semibold text-white no-underline transition-colors duration-200 hover:bg-brand-gold hover:text-brand-navy sm:text-sm"
            >
                Kenali Kami Lebih Dekat
                <span aria-hidden="true">→</span>
            </a>
        </div>

        {{-- Konten kanan --}}
        <div class="grid min-w-0 grid-cols-2 gap-3">

            {{-- Statistik bidang usaha --}}
            <div class="col-span-2 flex items-center gap-4 rounded-2xl bg-gradient-to-r from-[#0B1B4D] to-[#1E3A8A] px-4 py-4 text-white shadow-[0_8px_20px_rgba(11,27,77,0.25)] sm:gap-5 sm:px-6 sm:py-5">

                <span class="shrink-0 text-[clamp(2.5rem,5vw,4.5rem)] font-extrabold leading-none text-[#F5C518]">
                    {{ $about['business_count'] }}
                </span>

                <p class="m-0 max-w-sm text-[clamp(0.72rem,1.05vw,1rem)] leading-relaxed text-white/90">
                    {{ $about['business_summary'] }}
                </p>
            </div>

            {{-- Kartu keunggulan --}}
            @foreach ($about['advantages'] as $advantage)
                <div
                    @class([
                        'flex min-w-0 flex-col gap-2 rounded-2xl p-4 shadow-[0_6px_16px_rgba(11,27,77,0.10)] sm:p-5',
                        'border border-white bg-[#F5F8FF] text-brand-navy' => $advantage['type'] === 'light',
                        'bg-gradient-to-br from-[#F3D57A] to-[#D4A62A] text-brand-navy' => $advantage['type'] === 'gold',
                    ])
                >

                    {{-- Ikon keunggulan --}}
                    @if ($advantage['type'] === 'light')
                        <svg
                            class="h-5 w-5 shrink-0 text-[#1E3A8A] sm:h-6 sm:w-6"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path d="M12 3l7 3v5c0 4.5-3 8.5-7 10-4-1.5-7-5.5-7-10V6l7-3z" />
                            <path d="M9 12l2 2 4-4" />
                        </svg>
                    @else
                        <svg
                            class="h-5 w-5 shrink-0 text-brand-navy sm:h-6 sm:w-6"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <circle cx="12" cy="12" r="9" />
                            <path d="M3 12h18" />
                            <path d="M12 3c2.5 2.5 3.8 5.5 3.8 9S14.5 18.5 12 21c-2.5-2.5-3.8-5.5-3.8-9S9.5 5.5 12 3z" />
                        </svg>
                    @endif

                    <div class="min-w-0">
                        <h3 class="m-0 text-sm font-bold leading-tight sm:text-base">
                            {{ $advantage['title'] }}
                        </h3>

                        @if (!empty($advantage['description']))
                            <p class="mt-2 block w-full text-xs leading-relaxed text-current opacity-80 sm:text-sm">
                                {{ $advantage['description'] }}
                            </p>
                        @endif
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</section>
