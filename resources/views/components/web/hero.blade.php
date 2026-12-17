
@props(['hero' => []])

@php
    $heroTitle = $hero['title'] ?? 'Solusi cerdas
untuk bisnis yang
bertumbuh';

    $firstColor = $hero['title_color'] ?? '#FFFFFF';
    $secondColor = $hero['title_accent_color'] ?? '#F5C518';

    $titleSize = $hero['title_size'] ?? 64;
    $titleAlignment = $hero['title_alignment'] ?? 'left';

    $titleSegments = $hero['title_color_segments'] ?? [];

    $titleLines = preg_split('/\r\n|\r|\n/', $heroTitle);
    $heroTitleHtml = '';
    $characterPosition = 0;

    foreach ($titleLines as $lineIndex => $line) {
        $characters = mb_str_split($line);
        $currentColor = null;
        $currentText = '';

        foreach ($characters as $character) {
            $color = $lineIndex === 0 ? $firstColor : $secondColor;

            foreach ($titleSegments as $segment) {
                $start = $segment['start'] ?? -1;
                $end = $segment['end'] ?? -1;
                $segmentColor = $segment['color'] ?? null;

                if (
                    $characterPosition >= $start
                    && $characterPosition < $end
                ) {
                    $color = $segmentColor === 'second'
                        ? $secondColor
                        : $firstColor;

                    break;
                }
            }

            if ($currentColor !== $color) {
                if ($currentText !== '') {
                    $heroTitleHtml .= '<span style="color: ' . e($currentColor) . ';">'
                        . e($currentText)
                        . '</span>';
                }

                $currentText = $character;
                $currentColor = $color;
            } else {
                $currentText .= $character;
            }

            $characterPosition++;
        }

        if ($currentText !== '') {
            $heroTitleHtml .= '<span style="color: ' . e($currentColor) . ';">'
                . e($currentText)
                . '</span>';
        }

        if ($lineIndex < count($titleLines) - 1) {
            $heroTitleHtml .= '<br>';
            $characterPosition++;
        }
    }
@endphp

<section
    id="home"
    class="relative isolate min-h-[680px] overflow-hidden bg-brand-navy font-brand sm:min-h-[740px] lg:min-h-[min(840px,100svh)]"
>
    {{-- Gambar Background Hero --}}
    <img
        src="{{ $hero['image'] ?? asset('images/hero beranda.jpeg') }}"
        alt=""
        fetchpriority="high"
        decoding="async"
        class="absolute inset-0 -z-20 h-full w-full object-cover object-center"
    >

    {{-- Overlay --}}
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-brand-navy/70 via-brand-navy/15 to-transparent"></div>
    <div class="absolute inset-x-0 top-0 -z-10 h-32 bg-gradient-to-b from-brand-navy/40 to-transparent"></div>

    {{-- Konten Hero --}}
    <div class="relative z-10 mx-auto flex max-w-7xl items-center px-5 pb-20 pt-20 sm:min-h-[640px] sm:px-8 sm:pb-24 sm:pt-24 lg:min-h-[720px] lg:px-12 lg:pb-28 lg:pt-24">
        <div class="w-full max-w-[600px]">

            {{-- Kategori --}}
            @if (!empty($hero['category']))
                <span class="inline-flex items-center gap-2 rounded-full border border-brand-gold bg-brand-navy/40 px-3 py-1.5 text-2xs font-semibold text-white backdrop-blur-sm sm:text-xs">
                    <span class="h-1.5 w-1.5 rounded-full bg-brand-gold"></span>
                    {{ $hero['category'] }}
                </span>
            @endif

            {{-- Judul --}}
            <h1
                class="mt-6 font-bold leading-[1.15] tracking-tight drop-shadow-lg"
                style="
                    font-size: clamp(2rem, {{ $titleSize }}px, 7rem);
                    text-align: {{ $titleAlignment }};
                "
            >
                {!! $heroTitleHtml !!}
            </h1>

            {{-- Deskripsi --}}
            @if (!empty($hero['description']))
                <p class="mt-2 max-w-[500px] text-xs leading-relaxed text-white drop-shadow-md sm:text-sm lg:text-base">
                    {{ $hero['description'] }}
                </p>
            @endif

            {{-- Tombol --}}
            <div class="mt-7 mb-12 flex flex-wrap items-center gap-4 sm:mb-14">
                <a
                    href="{{ url('/layanan') }}"
                    class="inline-flex items-center gap-2 rounded-full bg-brand-gold px-5 py-3 text-2xs font-bold text-brand-navy shadow-lg transition hover:brightness-110 sm:px-6 sm:text-xs"
                >
                    Jelajahi Layanan
                    <span aria-hidden="true">→</span>
                </a>

                <a
                    href="{{ url('/kontak') }}"
                    class="inline-flex items-center rounded-full border border-white/40 bg-white/10 px-5 py-3 text-2xs font-semibold text-white backdrop-blur-sm transition hover:bg-white/20 sm:px-6 sm:text-xs"
                >
                    Hubungi Kami
                </a>
            </div>
        </div>
    </div>
</section>
