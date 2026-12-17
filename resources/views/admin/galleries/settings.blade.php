
@extends('layouts.admin')

@section('title', 'Pengaturan Hero Galeri')

@section('content')
<div class="space-y-6">

    {{-- NOTIFIKASI BERHASIL --}}
   

    {{-- HEADER --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Pengaturan Hero Galeri
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Atur tampilan judul, deskripsi, dan gambar Hero pada halaman Galeri.
        </p>
    </div>

    <form
        action="{{ route('admin.galleries.settings.update') }}"
        method="POST"
        enctype="multipart/form-data"
        class="space-y-6"
    >
        @csrf
        @method('PUT')

        <div class="space-y-6 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

            {{-- JUDUL HERO --}}
            <div>
                <label for="hero_title" class="mb-2 block text-sm font-semibold text-gray-700">
                    Judul Hero
                </label>

                <input
                    type="text"
                    id="hero_title"
                    name="hero_title"
                    value="{{ old('hero_title', $settings?->hero_title) }}"
                    placeholder="Masukkan judul Hero Galeri"
                    required
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm text-gray-700 focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                >

                @error('hero_title')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- STYLING JUDUL HERO --}}
            <div class="space-y-5 rounded-xl border border-gray-200 bg-gray-50 p-5">
                <div>
                    <h3 class="text-sm font-bold text-gray-800">
                        Styling Judul Hero
                    </h3>
                    <p class="mt-1 text-xs text-gray-500">
                        Atur ukuran, posisi, dan warna judul Hero.
                    </p>
                </div>

                <x-admin.hero-title-settings
                    title-input-id="hero_title"
                    :size="old('hero_title_size', 48)"
                    :alignment="old('hero_title_alignment', 'left')"
                    :first-color="old('hero_title_color', '#FFFFFF')"
                    :second-color="old('hero_title_accent_color', '#18366F')"
                    :segments="old('hero_title_color_segments', [])"
                />
            </div>

            {{-- DESKRIPSI HERO --}}
            <div>
                <label for="hero_description" class="mb-2 block text-sm font-semibold text-gray-700">
                    Deskripsi Hero
                </label>

                <textarea
                    id="hero_description"
                    name="hero_description"
                    rows="4"
                    placeholder="Masukkan deskripsi Hero Galeri"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm text-gray-700 focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                >{{ old('hero_description', $settings?->hero_description) }}</textarea>

                @error('hero_description')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- GAMBAR HERO --}}
            <div>
                <label for="hero_image" class="mb-2 block text-sm font-semibold text-gray-700">
                    Gambar Hero
                </label>

                @if ($settings?->hero_image)
                    <div class="mb-4">
                        <p class="mb-2 text-xs font-medium text-gray-500">
                            Gambar saat ini
                        </p>

                        <img
                            src="{{ asset('storage/' . $settings->hero_image) }}"
                            alt="Gambar Hero Galeri"
                            class="h-52 w-full rounded-lg border border-gray-200 object-cover"
                        >
                    </div>
                @endif

                <input
                    type="file"
                    id="hero_image"
                    name="hero_image"
                    accept="image/jpeg,image/png,image/webp"
                    class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-700 file:mr-4 file:rounded-md file:border-0 file:bg-blue-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-blue-700 hover:file:bg-blue-100"
                >

                <p class="mt-2 text-xs text-gray-500">
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                </p>

                @error('hero_image')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

        </div>

        {{-- TOMBOL AKSI --}}
        <div class="flex justify-end gap-3">
            <a
                href="{{ route('admin.galleries.index') }}"
                class="rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50"
            >
                Kembali
            </a>

            <button
                type="submit"
                class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
            >
                Simpan Perubahan
            </button>
        </div>

    </form>
</div>
@endsection
