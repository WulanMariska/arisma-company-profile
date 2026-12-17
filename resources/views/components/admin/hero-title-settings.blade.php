
{{-- Props: titleInputId, size, alignment, firstColor, secondColor, segments --}}
@props([
    'titleInputId' => 'title',
    'size' => 48,
    'alignment' => 'left',
    'firstColor' => '#FFFFFF',
    'secondColor' => '#18366F',
    'segments' => [],
])

<div
    class="mt-4 space-y-4"
    x-data="heroTitleSettings({
        titleInputId: @js($titleInputId),
        firstColor: @js(old('hero_title_color', $firstColor)),
        secondColor: @js(old('hero_title_accent_color', $secondColor)),
        segments: @js(old('hero_title_color_segments', $segments)),
    })"
>
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-[120px_160px_1fr_1fr] sm:items-end">
        {{-- Ukuran Judul --}}
        <div>
            <label for="hero_title_size" class="mb-2 block text-sm font-medium text-gray-700">
                Ukuran (px)
            </label>

            <input
                type="number"
                id="hero_title_size"
                name="hero_title_size"
                min="16"
                max="120"
                value="{{ old('hero_title_size', $size) }}"
                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm"
            >

            @error('hero_title_size')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Perataan Judul --}}
        <div>
            <label for="hero_title_alignment" class="mb-2 block text-sm font-medium text-gray-700">
                Perataan
            </label>

            <select
                id="hero_title_alignment"
                name="hero_title_alignment"
                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm"
            >
                <option value="left" @selected(old('hero_title_alignment', $alignment) === 'left')>
                    Kiri
                </option>
                <option value="center" @selected(old('hero_title_alignment', $alignment) === 'center')>
                    Tengah
                </option>
                <option value="right" @selected(old('hero_title_alignment', $alignment) === 'right')>
                    Kanan
                </option>
                <option value="justify" @selected(old('hero_title_alignment', $alignment) === 'justify')>
                    Rata Kiri-Kanan
                </option>
            </select>

            @error('hero_title_alignment')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Warna Tulisan 1 --}}
        <div class="relative">
            <label class="mb-2 block text-sm font-medium text-gray-700">
                Warna Tulisan 1
            </label>

            <input type="hidden" name="hero_title_color" :value="colorFirst">

            <button
                type="button"
                @click="openFirst = !openFirst; openSecond = false"
                class="flex h-[42px] w-12 items-center justify-center rounded-md border border-gray-300 bg-white"
                aria-label="Pilih warna tulisan pertama"
            >
                <span class="flex flex-col items-center">
                    <span class="text-xl font-bold leading-5 text-gray-800">A</span>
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
                <p class="mb-3 text-xs font-semibold text-gray-700">Warna Tema</p>

                <div class="grid grid-cols-7 gap-2">
                    <template x-for="color in colors" :key="color">
                        <button
                            type="button"
                            @mousedown.prevent
                            @click="colorFirst = color; openFirst = false"
                            class="h-7 w-7 rounded border border-gray-300"
                            :style="{ backgroundColor: color }"
                            :title="color"
                        ></button>
                    </template>
                </div>

                <div class="mt-3 border-t border-gray-200 pt-3">
                    <label class="flex items-center justify-between text-xs text-gray-700">
                        Warna lainnya
                        <input
                            type="color"
                            x-model="colorFirst"
                            class="h-8 w-10 cursor-pointer"
                        >
                    </label>
                </div>
            </div>

            @error('hero_title_color')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Warna Tulisan 2 --}}
        <div class="relative">
            <label class="mb-2 block text-sm font-medium text-gray-700">
                Warna Tulisan 2
            </label>

            <input
                type="hidden"
                name="hero_title_accent_color"
                :value="colorSecond"
            >

            <button
                type="button"
                @click="openSecond = !openSecond; openFirst = false"
                class="flex h-[42px] w-12 items-center justify-center rounded-md border border-gray-300 bg-white"
                aria-label="Pilih warna tulisan kedua"
            >
                <span class="flex flex-col items-center">
                    <span class="text-xl font-bold leading-5 text-gray-800">A</span>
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
                <p class="mb-3 text-xs font-semibold text-gray-700">Warna Tema</p>

                <div class="grid grid-cols-7 gap-2">
                    <template x-for="color in colors" :key="color">
                        <button
                            type="button"
                            @mousedown.prevent
                            @click="colorSecond = color; openSecond = false"
                            class="h-7 w-7 rounded border border-gray-300"
                            :style="{ backgroundColor: color }"
                            :title="color"
                        ></button>
                    </template>
                </div>

                <div class="mt-3 border-t border-gray-200 pt-3">
                    <label class="flex items-center justify-between text-xs text-gray-700">
                        Warna lainnya
                        <input
                            type="color"
                            x-model="colorSecond"
                            class="h-8 w-10 cursor-pointer"
                        >
                    </label>
                </div>
            </div>

            @error('hero_title_accent_color')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- Pengaturan Warna Kata --}}
    <div class="rounded-lg border border-blue-200 bg-blue-50 p-4">
        <h3 class="text-sm font-semibold text-gray-800">
            Atur Warna Kata pada Judul
        </h3>

        <p class="mt-1 text-xs leading-relaxed text-gray-600">
            Blok kata pada kolom judul, kemudian pilih warna yang ingin diterapkan.
        </p>

        <div class="mt-3 flex flex-wrap items-center gap-2">
            <button
                type="button"
                @mousedown.prevent
                @click="applyColor('first')"
                class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-xs font-semibold text-gray-800"
            >
                Terapkan Warna 1
            </button>

            <button
                type="button"
                @mousedown.prevent
                @click="applyColor('second')"
                class="rounded-lg bg-brand-navy px-3 py-2 text-xs font-semibold text-white"
            >
                Terapkan Warna 2
            </button>

            <button
                type="button"
                @mousedown.prevent
                @click="removeFormatting()"
                class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-xs font-semibold text-gray-600"
            >
                Reset Warna Kata
            </button>
        </div>

        <p class="mt-3 text-xs text-gray-600">
            Kata yang dipilih:
            <strong x-text="selectedText || 'Belum ada kata yang dipilih'"></strong>
        </p>

        <input
            type="hidden"
            name="hero_title_color_segments"
            :value="JSON.stringify(segments)"
        >
    </div>
</div>
