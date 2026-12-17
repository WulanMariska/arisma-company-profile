
<div class="rounded-xl border border-gray-200 bg-white p-6">
    <h3 class="mb-2 text-lg font-semibold text-gray-800">
        Pengaturan Warna Tulisan
    </h3>

    <p class="mb-6 text-sm text-gray-500">
        Klik kotak warna untuk memilih warna tulisan sesuai desain website.
    </p>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">

        {{-- Hero --}}
    @if ($showHeroTitleColors ?? true)
        <div>
            <label for="hero_title_color" class="block text-sm font-medium text-gray-700">
                Warna Judul Hero
            </label>
            <input
                type="color"
                id="hero_title_color"
                name="hero_title_color"
                value="{{ old('hero_title_color', $content->hero_title_color ?? '#FFFFFF') }}"
                class="mt-2 h-11 w-full cursor-pointer rounded-lg border border-gray-300 p-1"
            >
        </div>

        <div>
            <label for="hero_title_accent_color" class="block text-sm font-medium text-gray-700">
                Warna Aksen Judul Hero
            </label>
            <input
                type="color"
                id="hero_title_accent_color"
                name="hero_title_accent_color"
                value="{{ old('hero_title_accent_color', $content->hero_title_accent_color ?? '#18366F') }}"
                class="mt-2 h-11 w-full cursor-pointer rounded-lg border border-gray-300 p-1"
            >
        </div>
    @endif

        {{-- Deskripsi Layanan --}}
        <div>
            <label for="content_title_color" class="block text-sm font-medium text-gray-700">
                Warna Judul Deskripsi
            </label>
            <input
                type="color"
                id="content_title_color"
                name="content_title_color"
                value="{{ old('content_title_color', $content->content_title_color ?? '#111827') }}"
                class="mt-2 h-11 w-full cursor-pointer rounded-lg border border-gray-300 p-1"
            >
        </div>

        <div>
            <label for="content_text_color" class="block text-sm font-medium text-gray-700">
                Warna Isi Deskripsi
            </label>
            <input
                type="color"
                id="content_text_color"
                name="content_text_color"
                value="{{ old('content_text_color', $content->content_text_color ?? '#4B5563') }}"
                class="mt-2 h-11 w-full cursor-pointer rounded-lg border border-gray-300 p-1"
            >
        </div>

        {{-- Komitmen --}}
        <div>
            <label for="commitment_title_color" class="block text-sm font-medium text-gray-700">
                Warna Judul Komitmen
            </label>
            <input
                type="color"
                id="commitment_title_color"
                name="commitment_title_color"
                value="{{ old('commitment_title_color', $content->commitment_title_color ?? '#111827') }}"
                class="mt-2 h-11 w-full cursor-pointer rounded-lg border border-gray-300 p-1"
            >
        </div>

        <div>
            <label for="commitment_text_color" class="block text-sm font-medium text-gray-700">
                Warna Isi Komitmen
            </label>
            <input
                type="color"
                id="commitment_text_color"
                name="commitment_text_color"
                value="{{ old('commitment_text_color', $content->commitment_text_color ?? '#4B5563') }}"
                class="mt-2 h-11 w-full cursor-pointer rounded-lg border border-gray-300 p-1"
            >
        </div>

        {{-- Cakupan --}}
        <div>
            <label for="coverage_title_color" class="block text-sm font-medium text-gray-700">
                Warna Judul Cakupan
            </label>
            <input
                type="color"
                id="coverage_title_color"
                name="coverage_title_color"
                value="{{ old('coverage_title_color', $content->coverage_title_color ?? '#18366F') }}"
                class="mt-2 h-11 w-full cursor-pointer rounded-lg border border-gray-300 p-1"
            >
        </div>

        <div>
            <label for="coverage_subtitle_color" class="block text-sm font-medium text-gray-700">
                Warna Subjudul Cakupan
            </label>
            <input
                type="color"
                id="coverage_subtitle_color"
                name="coverage_subtitle_color"
                value="{{ old('coverage_subtitle_color', $content->coverage_subtitle_color ?? '#6B7280') }}"
                class="mt-2 h-11 w-full cursor-pointer rounded-lg border border-gray-300 p-1"
            >
        </div>

        {{-- Card --}}
        <div>
            <label for="card_text_color" class="block text-sm font-medium text-gray-700">
                Warna Tulisan Card
            </label>
            <input
                type="color"
                id="card_text_color"
                name="card_text_color"
                value="{{ old('card_text_color', $content->card_text_color ?? '#374151') }}"
                class="mt-2 h-11 w-full cursor-pointer rounded-lg border border-gray-300 p-1"
            >
        </div>

    </div>
</div>
