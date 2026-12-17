
@extends('layouts.admin')

@section('title', 'Pengaturan Beranda')

@section('content')
    <div class="space-y-6">
        <x-admin.page-header
            title="Pengaturan Halaman Beranda"
            description="Kelola tampilan bagian utama halaman Beranda website."
        />

       

        {{-- Notifikasi Gagal --}}
        @if (session('error'))
            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        {{-- Validasi Error --}}
        @if ($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <p class="font-semibold">Periksa kembali isian berikut:</p>

                <ul class="mt-2 list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route('admin.home-page-settings.update') }}"
            method="POST"
            enctype="multipart/form-data"
            class="space-y-6"
        >
            @csrf
            @method('PUT')

            {{-- ==========================================
                HERO CONTENT
            =========================================== --}}
            <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <div class="mb-5">
                    <h2 class="text-base font-semibold text-gray-900">
                        Konten Hero
                    </h2>

                    <p class="mt-1 text-sm text-gray-500">
                        Atur kategori, judul, deskripsi, dan gambar utama pada halaman Beranda.
                    </p>
                </div>

                <div class="space-y-5">

                    {{-- Kategori Hero --}}
                    <div>
                        <label
                            for="hero_category"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Kategori Hero
                        </label>

                        <input
                            type="text"
                            id="hero_category"
                            name="hero_category"
                            value="{{ old('hero_category', $settings?->hero_category) }}"
                            placeholder="Contoh: Perdagangan · Platform Digital · Konsultasi"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:ring-brand-navy"
                        >

                        @error('hero_category')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Judul Hero --}}
                    <div>
                        <label
                            for="hero_title"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Judul Hero
                        </label>

                        <textarea
                            id="hero_title"
                            name="hero_title"
                            rows="3"
                            placeholder="Masukkan judul utama Beranda"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:ring-brand-navy"
                        >{{ old('hero_title', $settings?->hero_title) }}</textarea>

                        @error('hero_title')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror

                        {{-- Pengaturan Styling Judul --}}
                        <x-admin.hero-title-settings
                            title-input-id="hero_title"
                            :size="$settings?->hero_title_size ?? 64"
                            :alignment="$settings?->hero_title_alignment ?? 'left'"
                            :first-color="$settings?->hero_title_color ?? '#FFFFFF'"
                            :second-color="$settings?->hero_title_accent_color ?? '#F5C518'"
                            :segments="$settings?->hero_title_color_segments ?? []"
                        />
                    </div>

                    {{-- Deskripsi Hero --}}
                    <div>
                        <label
                            for="hero_description"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Deskripsi Hero
                        </label>

                        <textarea
                            id="hero_description"
                            name="hero_description"
                            rows="4"
                            placeholder="Masukkan deskripsi singkat perusahaan"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:ring-brand-navy"
                        >{{ old('hero_description', $settings?->hero_description) }}</textarea>

                        @error('hero_description')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Gambar Background Hero --}}
                    <div>
                        <label
                            for="hero_image"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Gambar Background Hero
                        </label>

                        @if ($settings?->hero_image)
                            <div class="mb-3">
                                <p class="mb-2 text-xs text-gray-500">
                                    Gambar saat ini:
                                </p>

                                <img
                                    src="{{ asset('storage/' . $settings->hero_image) }}"
                                    alt="Gambar Hero saat ini"
                                    class="h-48 w-full rounded-lg border border-gray-200 object-cover"
                                >
                            </div>
                        @endif

                        <input
                            type="file"
                            id="hero_image"
                            name="hero_image"
                            accept=".jpg,.jpeg,.png,.webp"
                            class="block w-full rounded-lg border border-gray-300 text-sm text-gray-600 file:mr-4 file:border-0 file:bg-gray-100 file:px-4 file:py-3 file:text-sm file:font-medium file:text-gray-700 hover:file:bg-gray-200"
                        >

                        <p class="mt-2 text-xs text-gray-500">
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                            Kosongkan jika tidak ingin mengganti gambar.
                        </p>

                        @error('hero_image')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            {{-- ==========================================
                PENGATURAN BERANDA LAINNYA
                Sementara dipertahankan melalui hidden input
            =========================================== --}}

            <input
                type="hidden"
                name="about_visible"
                value="{{ old('about_visible', $settings?->about_visible ?? true) ? 1 : 0 }}"
            >

            <input
                type="hidden"
                name="services_visible"
                value="{{ old('services_visible', $settings?->services_visible ?? true) ? 1 : 0 }}"
            >

            <input
                type="hidden"
                name="gallery_visible"
                value="{{ old('gallery_visible', $settings?->gallery_visible ?? true) ? 1 : 0 }}"
            >

            <input
                type="hidden"
                name="service_count"
                value="{{ old('service_count', $settings?->service_count ?? 4) }}"
            >

            <input
                type="hidden"
                name="gallery_count"
                value="{{ old('gallery_count', $settings?->gallery_count ?? 8) }}"
            >

            {{-- ==========================================
                ACTION
            =========================================== --}}
            <div class="flex justify-end">
                <button
                    type="submit"
                    class="rounded-lg bg-brand-navy px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-900"
                >
                    Simpan Pengaturan Hero
                </button>
            </div>
        </form>
    </div>
@endsection
