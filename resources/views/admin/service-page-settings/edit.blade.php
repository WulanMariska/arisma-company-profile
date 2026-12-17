
@extends('layouts.admin')

@section('content')

    <x-admin.page-header
        title="Pengaturan Halaman Layanan"
        description="Atur tampilan Hero pada halaman Layanan dan Produk website."
    />

    <div class="mx-auto max-w-4xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

        <form
            action="{{ route('admin.service-page-settings.update') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            <div class="space-y-6">

                {{-- Judul Hero --}}
                <div>
                    <label for="hero_title" class="mb-2 block text-sm font-medium text-gray-700">
                        Judul Hero <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="hero_title"
                        name="hero_title"
                        value="{{ old('hero_title', $settings?->hero_title) }}"
                        placeholder="Masukkan judul Hero..."
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                    >

                    @error('hero_title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                    {{-- Pengaturan Tampilan Judul Hero --}}
                        <x-admin.hero-title-settings
                            title-input-id="hero_title"
                            :size="$settings?->hero_title_size ?? 48"
                            :alignment="$settings?->hero_title_alignment ?? 'left'"
                            :first-color="$settings?->hero_title_color ?? '#FFFFFF'"
                            :second-color="$settings?->hero_title_accent_color ?? '#18366F'"
                            :segments="$settings?->hero_title_color_segments ?? []"
                        />
                </div>

                {{-- Deskripsi Hero --}}
                <div>
                    <label for="hero_description" class="mb-2 block text-sm font-medium text-gray-700">
                        Deskripsi Hero
                    </label>

                    <textarea
                        id="hero_description"
                        name="hero_description"
                        rows="5"
                        placeholder="Masukkan deskripsi Hero..."
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                    >{{ old('hero_description', $settings?->hero_description) }}</textarea>

                    @error('hero_description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Gambar Hero --}}
                <div>
                    <label for="hero_image" class="mb-2 block text-sm font-medium text-gray-700">
                        Gambar Hero
                    </label>

                    @if ($settings?->hero_image)
                        <div class="mb-3">
                            <p class="mb-2 text-xs text-gray-500">Gambar saat ini:</p>
                            <img
                                src="{{ asset('storage/' . $settings->hero_image) }}"
                                alt="Gambar Hero"
                                class="h-48 w-full rounded-lg border border-gray-200 object-cover"
                            >
                        </div>
                    @endif

                    <input
                        type="file"
                        id="hero_image"
                        name="hero_image"
                        accept=".jpg,.jpeg,.png,.webp"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm file:mr-4 file:rounded-md file:border-0 file:bg-amber-50 file:px-4 file:py-2 file:font-medium file:text-amber-700"
                    >

                    <p class="mt-1 text-xs text-gray-500">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                        Kosongkan jika tidak ingin mengganti gambar.
                    </p>

                    @error('hero_image')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tombol Pertama --}}
                <div class="border-t border-gray-200 pt-6">
                    <h3 class="mb-4 text-base font-semibold text-gray-800">
                        Tombol Pertama
                    </h3>

                    <div class="space-y-4">
                        <div>
                            <label for="hero_button" class="mb-2 block text-sm font-medium text-gray-700">
                                Teks Tombol
                            </label>

                            <input
                                type="text"
                                id="hero_button"
                                name="hero_button"
                                value="{{ old('hero_button', $settings?->hero_button) }}"
                                placeholder="Contoh: Hubungi Kami"
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                            >

                            @error('hero_button')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="hero_link" class="mb-2 block text-sm font-medium text-gray-700">
                                Link Tombol
                            </label>

                            <input
                                type="text"
                                id="hero_link"
                                name="hero_link"
                                value="{{ old('hero_link', $settings?->hero_link) }}"
                                placeholder="Contoh: /kontak"
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                            >

                            @error('hero_link')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Tombol Kedua --}}
                <div class="border-t border-gray-200 pt-6">
                    <h3 class="mb-4 text-base font-semibold text-gray-800">
                        Tombol Kedua
                    </h3>

                    <div class="space-y-4">
                        <div>
                            <label for="hero_second_button" class="mb-2 block text-sm font-medium text-gray-700">
                                Teks Tombol
                            </label>

                            <input
                                type="text"
                                id="hero_second_button"
                                name="hero_second_button"
                                value="{{ old('hero_second_button', $settings?->hero_second_button) }}"
                                placeholder="Contoh: Lihat Produk"
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                            >

                            @error('hero_second_button')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="hero_second_link" class="mb-2 block text-sm font-medium text-gray-700">
                                Link Tombol
                            </label>

                            <input
                                type="text"
                                id="hero_second_link"
                                name="hero_second_link"
                                value="{{ old('hero_second_link', $settings?->hero_second_link) }}"
                                placeholder="Contoh: /layanan"
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                            >

                            @error('hero_second_link')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

            </div>

            {{-- Tombol Aksi --}}
            <div class="mt-8 flex flex-col-reverse gap-3 border-t border-gray-200 pt-6 sm:flex-row sm:justify-end">

                <a
                    href="{{ route('admin.dashboard') }}"
                    class="rounded-lg border border-gray-300 px-5 py-3 text-center text-sm font-semibold text-gray-600 transition hover:bg-gray-50"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="rounded-lg bg-brand-navy px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-950"
                >
                    Simpan Pengaturan
                </button>

            </div>

        </form>

    </div>

@endsection
