
@php
    $heroTitleSize = old('hero_title_size', $content->hero_title_size ?? 48);

    $heroTitleAlignment = old(
        'hero_title_alignment',
        $content->hero_title_alignment ?? 'left'
    );

    $heroTitleColor = old(
        'hero_title_color',
        $content->hero_title_color ?? '#FFFFFF'
    );

    $heroTitleAccentColor = old(
        'hero_title_accent_color',
        $content->hero_title_accent_color ?? '#18366F'
    );

    $heroTitleColorSegments = old(
        'hero_title_color_segments',
        $content->hero_title_color_segments ?? []
    );

    if (is_string($heroTitleColorSegments)) {
        $decodedSegments = json_decode($heroTitleColorSegments, true);

        $heroTitleColorSegments = is_array($decodedSegments)
            ? $decodedSegments
            : [];
    }

    if (! is_array($heroTitleColorSegments)) {
        $heroTitleColorSegments = [];
    }

    $heroTitleColors = [
        '#FFFFFF', '#000000', '#1F2937', '#374151',
        '#6B7280', '#18366F', '#2563EB', '#0EA5E9',
        '#16A34A', '#EAB308', '#EA580C', '#DC2626',
        '#9333EA', '#EC4899',
    ];
@endphp

<div
    class="mt-4 space-y-4"
    x-data="{
        openFirst: false,
        openSecond: false,

        colorFirst: @js($heroTitleColor),
        colorSecond: @js($heroTitleAccentColor),
        colors: @js($heroTitleColors),

        segments: @js($heroTitleColorSegments),

        selectedStart: 0,
        selectedEnd: 0,
        selectedText: '',

        titleInput: null,
        selectionHandler: null,

        init() {
            this.$nextTick(() => {
                this.titleInput = document.getElementById('title');

                if (!this.titleInput) {
                    return;
                }

                this.selectionHandler = () => {
                    this.captureSelection();
                };

                this.titleInput.addEventListener(
                    'mouseup',
                    this.selectionHandler
                );

                this.titleInput.addEventListener(
                    'pointerup',
                    this.selectionHandler
                );

                this.titleInput.addEventListener(
                    'keyup',
                    this.selectionHandler
                );

                this.titleInput.addEventListener(
                    'select',
                    this.selectionHandler
                );
            });
        },

        captureSelection() {
            if (!this.titleInput) {
                return;
            }

            const start = this.titleInput.selectionStart;
            const end = this.titleInput.selectionEnd;

            if (start === null || end === null) {
                return;
            }

            this.selectedStart = start;
            this.selectedEnd = end;

            this.selectedText = start < end
                ? this.titleInput.value.substring(start, end)
                : '';
        },

        applyColor(colorType) {
            if (!this.titleInput) {
                return;
            }

            this.captureSelection();

            const start = this.selectedStart;
            const end = this.selectedEnd;

            if (start >= end || !this.selectedText) {
                return;
            }

            const updated = [];

            this.segments.forEach(segment => {
                const segmentStart = Number(segment.start);
                const segmentEnd = Number(segment.end);

                if (
                    segmentEnd <= start ||
                    segmentStart >= end
                ) {
                    updated.push({
                        start: segmentStart,
                        end: segmentEnd,
                        color: segment.color
                    });

                    return;
                }

                if (segmentStart < start) {
                    updated.push({
                        start: segmentStart,
                        end: start,
                        color: segment.color
                    });
                }

                if (segmentEnd > end) {
                    updated.push({
                        start: end,
                        end: segmentEnd,
                        color: segment.color
                    });
                }
            });

            updated.push({
                start: start,
                end: end,
                color: colorType
            });

            updated.sort((a, b) => a.start - b.start);

            const merged = [];

            updated.forEach(segment => {
                const previous = merged[merged.length - 1];

                if (
                    previous &&
                    previous.end === segment.start &&
                    previous.color === segment.color
                ) {
                    previous.end = segment.end;
                } else {
                    merged.push({ ...segment });
                }
            });

            this.segments = merged;
        },

        removeFormatting() {
            this.segments = [];
            this.selectedStart = 0;
            this.selectedEnd = 0;
            this.selectedText = '';
        },

        destroy() {
            if (this.titleInput && this.selectionHandler) {
                this.titleInput.removeEventListener(
                    'mouseup',
                    this.selectionHandler
                );

                this.titleInput.removeEventListener(
                    'pointerup',
                    this.selectionHandler
                );

                this.titleInput.removeEventListener(
                    'keyup',
                    this.selectionHandler
                );

                this.titleInput.removeEventListener(
                    'select',
                    this.selectionHandler
                );
            }
        }
    }"
    @click.outside="openFirst = false; openSecond = false"
>
    {{-- UKURAN, PERATAAN, DAN WARNA --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-[120px_160px_1fr_1fr] sm:items-end">

        {{-- Ukuran --}}
        <div>
            <label
                for="hero_title_size"
                class="mb-2 block text-sm font-medium text-gray-700"
            >
                Ukuran (px)
            </label>

            <input
                type="number"
                id="hero_title_size"
                name="hero_title_size"
                min="16"
                max="100"
                value="{{ $heroTitleSize }}"
                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm"
            >

            @error('hero_title_size')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Perataan --}}
        <div>
            <label
                for="hero_title_alignment"
                class="mb-2 block text-sm font-medium text-gray-700"
            >
                Perataan
            </label>

            <select
                id="hero_title_alignment"
                name="hero_title_alignment"
                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm"
            >
                <option value="left" @selected($heroTitleAlignment === 'left')>
                    Rata Kiri
                </option>

                <option value="center" @selected($heroTitleAlignment === 'center')>
                    Rata Tengah
                </option>

                <option value="right" @selected($heroTitleAlignment === 'right')>
                    Rata Kanan
                </option>

                <option value="justify" @selected($heroTitleAlignment === 'justify')>
                    Rata Kiri-Kanan
                </option>
            </select>

            @error('hero_title_alignment')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Warna 1 --}}
        <div class="relative">
            <span class="mb-2 block text-sm font-medium text-gray-700">
                Warna Tulisan 1
            </span>

            <input
                type="hidden"
                name="hero_title_color"
                :value="colorFirst"
            >

            <button
                type="button"
                @click="openFirst = !openFirst; openSecond = false"
                class="flex h-[42px] w-12 items-center justify-center rounded-md border border-gray-300 bg-white hover:bg-gray-50"
                aria-label="Pilih warna tulisan pertama"
            >
                <span class="flex h-8 w-8 flex-col items-center justify-center">
                    <span class="text-xl font-bold leading-5 text-gray-800">
                        A
                    </span>

                    <span
                        class="mt-0.5 h-1 w-6 rounded-sm"
                        :style="{ backgroundColor: colorFirst }"
                    ></span>
                </span>
            </button>

            <div
                x-cloak
                x-show="openFirst"
                x-transition
                class="absolute bottom-12 left-0 z-50 w-64 rounded-lg border border-gray-200 bg-white p-3 shadow-xl"
            >
                <p class="mb-3 text-xs font-semibold text-gray-700">
                    Warna Tema
                </p>

                <div class="grid grid-cols-7 gap-2">
                    <template x-for="itemColor in colors" :key="itemColor">
                        <button
                            type="button"
                            @mousedown.prevent
                            @click="colorFirst = itemColor; openFirst = false"
                            class="h-7 w-7 rounded border border-gray-300"
                            :style="{ backgroundColor: itemColor }"
                            :title="itemColor"
                        ></button>
                    </template>
                </div>

                <div class="mt-3 border-t border-gray-200 pt-3">
                    <label class="flex cursor-pointer items-center justify-between text-xs text-gray-700">
                        Warna lainnya

                        <input
                            type="color"
                            x-model="colorFirst"
                            class="h-8 w-10 cursor-pointer border-0 bg-transparent"
                        >
                    </label>
                </div>
            </div>

            @error('hero_title_color')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Warna 2 --}}
        <div class="relative">
            <span class="mb-2 block text-sm font-medium text-gray-700">
                Warna Tulisan 2
            </span>

            <input
                type="hidden"
                name="hero_title_accent_color"
                :value="colorSecond"
            >

            <button
                type="button"
                @click="openSecond = !openSecond; openFirst = false"
                class="flex h-[42px] w-12 items-center justify-center rounded-md border border-gray-300 bg-white hover:bg-gray-50"
                aria-label="Pilih warna tulisan kedua"
            >
                <span class="flex h-8 w-8 flex-col items-center justify-center">
                    <span class="text-xl font-bold leading-5 text-gray-800">
                        A
                    </span>

                    <span
                        class="mt-0.5 h-1 w-6 rounded-sm"
                        :style="{ backgroundColor: colorSecond }"
                    ></span>
                </span>
            </button>

            <div
                x-cloak
                x-show="openSecond"
                x-transition
                class="absolute bottom-12 left-0 z-50 w-64 rounded-lg border border-gray-200 bg-white p-3 shadow-xl"
            >
                <p class="mb-3 text-xs font-semibold text-gray-700">
                    Warna Tema
                </p>

                <div class="grid grid-cols-7 gap-2">
                    <template x-for="itemColor in colors" :key="itemColor">
                        <button
                            type="button"
                            @mousedown.prevent
                            @click="colorSecond = itemColor; openSecond = false"
                            class="h-7 w-7 rounded border border-gray-300"
                            :style="{ backgroundColor: itemColor }"
                            :title="itemColor"
                        ></button>
                    </template>
                </div>

                <div class="mt-3 border-t border-gray-200 pt-3">
                    <label class="flex cursor-pointer items-center justify-between text-xs text-gray-700">
                        Warna lainnya

                        <input
                            type="color"
                            x-model="colorSecond"
                            class="h-8 w-10 cursor-pointer border-0 bg-transparent"
                        >
                    </label>
                </div>
            </div>

            @error('hero_title_accent_color')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- PEMILIHAN KATA --}}
    <div class="rounded-lg border border-blue-200 bg-blue-50 p-4">
        <h3 class="text-sm font-semibold text-gray-800">
            Atur Warna Kata pada Judul
        </h3>

        <p class="mt-1 text-xs leading-relaxed text-gray-600">
            Blok kata pada kolom Nama Layanan / Produk di atas,
            kemudian pilih warna yang ingin diterapkan.
        </p>

        <div class="mt-3 flex flex-wrap items-center gap-2">
            <button
                type="button"
                @mousedown.prevent
                @click="applyColor('first')"
                class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-xs font-semibold text-gray-800 hover:bg-gray-100"
            >
                Terapkan Warna 1
            </button>

            <button
                type="button"
                @mousedown.prevent
                @click="applyColor('second')"
                class="rounded-lg bg-brand-navy px-3 py-2 text-xs font-semibold text-white hover:bg-blue-950"
            >
                Terapkan Warna 2
            </button>

            <button
                type="button"
                @mousedown.prevent
                @click="removeFormatting()"
                class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-100"
            >
                Reset Warna Kata
            </button>
        </div>

        <p class="mt-3 text-xs text-gray-600">
            Kata yang dipilih:
            <strong
                x-text="selectedText || 'Belum ada kata yang dipilih'"
            ></strong>
        </p>

        <input
            type="hidden"
            name="hero_title_color_segments"
            :value="JSON.stringify(segments)"
        >

        @error('hero_title_color_segments')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>
