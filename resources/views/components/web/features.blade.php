
{{-- Props: features (daftar keunggulan perusahaan) --}}
@props([
    'features' => [],
])

<section class="relative z-30 mx-auto -mt-8 -translate-y-20 w-full max-w-6xl px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-2 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-md sm:grid-cols-4">

        @foreach ($features as $index => $feature)
            <article @class([
                'flex min-h-[82px] items-center gap-3 px-4 py-4 sm:min-h-[96px] sm:gap-4 sm:px-5 sm:py-4',
                'border-r border-gray-200' => $index % 2 === 0,
                'sm:border-r' => $index < 3,
                'sm:border-r-0' => $index === 3,
                'border-b border-gray-200 sm:border-b-0' => $index < 2,
            ])>

                {{-- Ikon --}}
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-navy text-brand-gold sm:h-11 sm:w-11">
                    @switch($feature['icon'] ?? 'shield-check')

                        @case('shield-check')
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="h-[18px] w-[18px]">
                                <path d="M12 3 4.5 6v5.5c0 4.5 3.2 7.5 7.5 9.5 4.3-2 7.5-5 7.5-9.5V6L12 3Z"/>
                                <path d="m9 12 2 2 4-4"/>
                            </svg>
                            @break

                        @case('tag')
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="h-[18px] w-[18px]">
                                <path d="m20.5 13.5-7 7-11-11v-7h7l11 11Z"/>
                                <circle cx="7.5" cy="7.5" r="1"/>
                            </svg>
                            @break

                        @case('briefcase')
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="h-[18px] w-[18px]">
                                <rect x="3" y="7" width="18" height="13" rx="2"/>
                                <path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 12h18M10 12v2h4v-2"/>
                            </svg>
                            @break

                        @case('headset')
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="h-[18px] w-[18px]">
                                <path d="M3 13v-2a9 9 0 0 1 18 0v2"/>
                                <rect x="3" y="12" width="4" height="7" rx="2"/>
                                <rect x="17" y="12" width="4" height="7" rx="2"/>
                                <path d="M17 19a5 5 0 0 1-5 3h-2"/>
                            </svg>
                            @break

                        @default
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="h-[18px] w-[18px]">
                                <path d="M12 3 4.5 6v5.5c0 4.5 3.2 7.5 7.5 9.5 4.3-2 7.5-5 7.5-9.5V6L12 3Z"/>
                                <path d="m9 12 2 2 4-4"/>
                            </svg>
                    @endswitch
                </div>

                {{-- Teks --}}
                <div class="min-w-0">
                    <h2 class="text-xs font-bold leading-tight text-brand-navy sm:text-sm">
                        {{ $feature['title'] }}
                    </h2>

                    <p class="mt-1 text-[10px] leading-snug text-gray-500 sm:text-xs">
                        {{ $feature['description'] }}
                    </p>
                </div>

            </article>
        @endforeach

    </div>
</section>
