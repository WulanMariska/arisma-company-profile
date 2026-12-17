
{{-- Props: hero, gallery --}}
@props([
    'hero' => [],
    'gallery' => [],
])

@php
    $heroTitle = $hero['title'] ?? 'Jejak Kerja & Layanan, Produk Kami';
    $heroColor = $hero['title_color'] ?? '#FFFFFF';
    $heroAccentColor = $hero['title_accent_color'] ?? '#18366F';
    $heroSegments = $hero['title_color_segments'] ?? [];

    $heroTitleSize = $hero['title_size'] ?? 48;
    $heroAlignment = $hero['title_alignment'] ?? 'left';

    $alignmentClass = match ($heroAlignment) {
        'center' => 'text-center',
        'right' => 'text-right',
        'justify' => 'text-justify',
        default => 'text-left',
    };

    // Susun bagian judul berdasarkan rentang warna yang dipilih di CMS.
    $titleParts = [];
    $cursor = 0;

    foreach ($heroSegments as $segment) {
        $start = max(0, (int) ($segment['start'] ?? 0));
        $end = min(mb_strlen($heroTitle), (int) ($segment['end'] ?? 0));

        if ($start < $cursor || $end <= $start) {
            continue;
        }

        if ($start > $cursor) {
            $titleParts[] = [
                'text' => mb_substr($heroTitle, $cursor, $start - $cursor),
                'color' => $heroColor,
            ];
        }

        $selectedColor = $segment['color'] ?? $heroAccentColor;

        if ($selectedColor === 'first') {
            $selectedColor = $heroColor;
        } elseif ($selectedColor === 'second') {
            $selectedColor = $heroAccentColor;
        }

        // Warna pilihan harus berupa kode HEX.
        if (! preg_match('/^#[0-9A-Fa-f]{6}$/', $selectedColor)) {
            $selectedColor = $heroAccentColor;
        }

        $titleParts[] = [
            'text' => mb_substr($heroTitle, $start, $end - $start),
            'color' => $selectedColor,
        ];

        $cursor = $end;
    }

    if ($cursor < mb_strlen($heroTitle)) {
        $titleParts[] = [
            'text' => mb_substr($heroTitle, $cursor),
            'color' => $heroColor,
        ];
    }

    if (empty($titleParts)) {
        $titleParts[] = [
            'text' => $heroTitle,
            'color' => $heroColor,
        ];
    }
@endphp

<div
    x-data="{
        open: false,
        activeIndex: 0,
        items: @js(array_map(fn ($item) => [
            ...$item,
            'src' => $item['image'],
        ], $gallery)),

        showImage(index) {
            this.activeIndex = index;
            this.open = true;
            document.body.style.overflow = 'hidden';
        },

        closeImage() {
            this.open = false;
            document.body.style.overflow = '';
        },

        nextImage() {
            if (!this.items.length) return;
            this.activeIndex = (this.activeIndex + 1) % this.items.length;
        },

        previousImage() {
            if (!this.items.length) return;
            this.activeIndex = (this.activeIndex - 1 + this.items.length) % this.items.length;
        }
    }"
    @keydown.escape.window="closeImage()"
    @keydown.arrow-right.window="if (open) nextImage()"
    @keydown.arrow-left.window="if (open) previousImage()"
    class="bg-[#D9DCE2] font-brand"
>
    {{-- 1. HERO GALERI --}}
    <section
        class="relative isolate min-h-[620px] overflow-hidden bg-brand-navy sm:min-h-[680px] lg:min-h-[min(760px,100svh)]"
    >
        @if (!empty($hero['image']))
            <img
                src="{{ $hero['image'] }}"
                alt="Aktivitas dan kerja sama PT. Arisma Smart Solution"
                fetchpriority="high"
                decoding="async"
                class="absolute inset-0 -z-20 h-full w-full object-cover object-center"
            >
        @endif

        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#0B1A44]/90 via-[#0B1A44]/40 to-transparent"></div>

        <div class="absolute inset-x-0 top-0 -z-10 h-32 bg-gradient-to-b from-brand-navy/40 to-transparent"></div>

        <div class="relative z-10 mx-auto flex min-h-[620px] max-w-7xl items-center px-5 pb-20 pt-28 sm:min-h-[680px] sm:px-8 lg:min-h-[min(760px,100svh)] lg:px-12">
            <div class="w-full max-w-[600px] {{ $alignmentClass }}">

                <span class="inline-flex items-center gap-2 rounded-full border border-brand-gold bg-brand-navy/40 px-3 py-1.5 text-2xs font-semibold text-white backdrop-blur-sm sm:text-xs">
                    <span class="h-1.5 w-1.5 rounded-full bg-brand-gold"></span>
                    8 Bidang Usaha Terdaftar
                </span>

                <h1
                    class="mt-6 font-bold leading-[1.15] tracking-tight drop-shadow-lg"
                    style="font-size: clamp(1.5rem, 5vw, {{ $heroTitleSize }}px);"
                >
                    @foreach ($titleParts as $part)
                        <span style="color: {{ $part['color'] }};">{{ $part['text'] }}</span>
                    @endforeach
                </h1>

                @if (!empty($hero['description']))
                    <p class="mt-4 max-w-[500px] text-sm leading-relaxed text-white/90 drop-shadow-md sm:text-base {{ $alignmentClass }} {{ $heroAlignment === 'center' ? 'mx-auto' : '' }}">
                        {{ $hero['description'] }}
                    </p>
                @endif

                <div class="mt-7">
                    <a
                        href="{{ url('/kontak') }}"
                        class="inline-flex items-center gap-2 rounded-full bg-brand-gold px-6 py-3 text-xs font-bold text-brand-navy shadow-lg transition hover:brightness-110 sm:text-sm"
                    >
                        Minta Penawaran
                        <span aria-hidden="true">→</span>
                    </a>
                </div>

            </div>
        </div>
    </section>

    {{-- 2. GALERI GAMBAR --}}
    <section class="bg-[#D9DCE2] px-5 py-12 sm:px-8 sm:py-14 lg:px-12 lg:py-16">
        <div class="mx-auto max-w-7xl">

            <h2 class="mb-10 text-2xl font-extrabold text-brand-navy sm:text-3xl">
                Galeri <span class="text-[#C69A22]">Kami</span>
            </h2>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6">

                @foreach ($gallery as $item)
                    <button
                        type="button"
                        @click="showImage({{ $loop->index }})"
                        class="group relative aspect-[4/3] w-full overflow-hidden rounded-xl bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl {{ $loop->remaining === 1 ? 'lg:col-start-2' : '' }}"
                        aria-label="Lihat {{ $item['title'] }}"
                    >
                        <img
                            src="{{ $item['image'] }}"
                            alt="{{ $item['title'] }}"
                            loading="lazy"
                            class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                        >

                        <div class="absolute inset-0 flex items-center justify-center bg-brand-navy/0 transition duration-300 group-hover:bg-brand-navy/45">
                            <span class="translate-y-3 rounded-full bg-white/95 px-5 py-2 text-xs font-bold text-brand-navy opacity-0 transition duration-300 group-hover:translate-y-0 group-hover:opacity-100">
                                Lihat Gambar
                            </span>
                        </div>
                    </button>
                @endforeach

            </div>
        </div>
    </section>

    {{-- 3. POPUP / LIGHTBOX --}}
    <div
        x-cloak
        x-show="open"
        x-transition.opacity.duration.200ms
        @click.self="closeImage()"
        class="fixed inset-0 z-[100] flex items-center justify-center bg-black/85 px-4 py-8 backdrop-blur-sm"
        role="dialog"
        aria-modal="true"
        aria-label="Detail gambar galeri"
    >
        <div
            x-show="open"
            x-transition.scale.duration.200ms
            class="relative w-full max-w-4xl overflow-hidden rounded-2xl bg-white shadow-2xl"
        >
            {{-- Tombol tutup --}}
            <button
                type="button"
                @click="closeImage()"
                class="absolute right-3 top-3 z-20 flex h-10 w-10 items-center justify-center rounded-full bg-black/60 text-2xl text-white transition hover:bg-black"
                aria-label="Tutup gambar"
            >
                &times;
            </button>

            {{-- Gambar besar --}}
            <div class="relative flex min-h-[250px] items-center justify-center bg-[#10182B] sm:min-h-[400px]">
                <img
                    :src="items[activeIndex].src"
                    :alt="items[activeIndex].title"
                    class="max-h-[65vh] w-full object-contain"
                >

                {{-- Sebelumnya --}}
                <button
                    type="button"
                    @click="previousImage()"
                    class="absolute left-3 flex h-10 w-10 items-center justify-center rounded-full bg-white/90 text-2xl font-bold text-brand-navy shadow transition hover:bg-brand-gold"
                    aria-label="Gambar sebelumnya"
                >
                    ‹
                </button>

                {{-- Berikutnya --}}
                <button
                    type="button"
                    @click="nextImage()"
                    class="absolute right-3 flex h-10 w-10 items-center justify-center rounded-full bg-white/90 text-2xl font-bold text-brand-navy shadow transition hover:bg-brand-gold"
                    aria-label="Gambar berikutnya"
                >
                    ›
                </button>
            </div>

            {{-- Judul dan deskripsi --}}
            <div class="p-5 sm:p-7">
                <h3
                    class="text-lg font-extrabold text-brand-navy sm:text-xl"
                    x-text="items[activeIndex].title"
                ></h3>

                <p
                    class="mt-2 text-sm leading-relaxed text-gray-600"
                    x-text="items[activeIndex].description"
                ></p>

                <p class="mt-4 text-xs font-semibold text-gray-400">
                    <span x-text="activeIndex + 1"></span>
                    /
                    <span x-text="items.length"></span>
                </p>
            </div>
        </div>
    </div>
</div>
