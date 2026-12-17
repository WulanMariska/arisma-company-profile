
@extends('layouts.admin')

@section('content')

    <x-admin.page-header
        title="Tambah Layanan dan Produk"
        description="Kelola informasi utama dan seluruh konten detail layanan atau produk."
    />

    <form
        action="{{ route('admin.services.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="mx-auto w-full max-w-5xl space-y-6"
    >
        @csrf

        {{-- 01 INFORMASI UTAMA --}}
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-lg font-bold text-brand-navy">01. Informasi Utama</h2>
            <p class="mt-1 text-sm text-gray-500">Informasi dasar produk atau layanan.</p>

            <div class="mt-6 grid grid-cols-1 gap-5 md:grid-cols-2">

                {{-- NAMA LAYANAN / PRODUK --}}
                <div class="md:col-span-2">
                    <label for="title" class="mb-2 block text-sm font-medium text-gray-700">
                        Nama Layanan / Produk *
                    </label>

                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title') }}"
                        placeholder="Contoh: Telekomunikasi"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                    >

                    @error('title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- PENGATURAN STYLING JUDUL HERO --}}
                <div class="md:col-span-2">
                    <x-admin.hero-title-settings
                        title-input-id="title"
                        :size="old('hero_title_size', 48)"
                        :alignment="old('hero_title_alignment', 'left')"
                        :first-color="old('hero_title_color', '#FFFFFF')"
                        :second-color="old('hero_title_accent_color', '#18366F')"
                        :segments="old('hero_title_color_segments', [])"
                    />
                </div>

                {{-- SLUG --}}
                <div>
                    <label for="slug" class="mb-2 block text-sm font-medium text-gray-700">
                        Slug *
                    </label>

                    <input
                        type="text"
                        id="slug"
                        name="slug"
                        value="{{ old('slug') }}"
                        placeholder="telekomunikasi"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                    >

                    @error('slug')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- KATEGORI --}}
                <div>
                    <label for="type" class="mb-2 block text-sm font-medium text-gray-700">
                        Kategori *
                    </label>

                    <select
                        id="type"
                        name="type"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                    >
                        <option value="">Pilih kategori</option>
                        <option value="product" @selected(old('type') === 'product')>Produk</option>
                        <option value="service" @selected(old('type') === 'service')>Layanan</option>
                    </select>

                    @error('type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- URUTAN TAMPILAN --}}
                <div>
                    <label for="sort_order" class="mb-2 block text-sm font-medium text-gray-700">
                        Urutan Tampilan *
                    </label>

                    <input
                        type="number"
                        id="sort_order"
                        name="sort_order"
                        value="{{ old('sort_order', 0) }}"
                        min="0"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                    >

                    @error('sort_order')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- GAMBAR --}}
                <div class="md:col-span-2">
                    <label for="image" class="mb-2 block text-sm font-medium text-gray-700">
                        Gambar
                    </label>

                    <input
                        type="file"
                        id="image"
                        name="image"
                        accept=".jpg,.jpeg,.png,.webp"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                    >

                    <p class="mt-1 text-xs text-gray-500">
                        JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                    </p>

                    @error('image')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- DESKRIPSI SINGKAT --}}
                <div class="md:col-span-2">
                    <label for="description" class="mb-2 block text-sm font-medium text-gray-700">
                        Deskripsi Singkat
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                    >{{ old('description') }}</textarea>

                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- STATUS AKTIF --}}
                <div class="md:col-span-2">
                    <input type="hidden" name="is_active" value="0">

                    <label class="flex cursor-pointer items-center gap-3">
                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            @checked(old('is_active', '1') == '1')
                            class="h-4 w-4 rounded border-gray-300 text-brand-navy"
                        >

                        <span class="text-sm font-medium text-gray-700">
                            Aktifkan layanan atau produk
                        </span>
                    </label>

                    @error('is_active')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>

        {{-- 02 DESKRIPSI LAYANAN --}}
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-lg font-bold text-brand-navy">02. Deskripsi Layanan</h2>
            <p class="mt-1 text-sm text-gray-500">Konten utama pada halaman detail.</p>

            <div class="mt-6 space-y-5">
                <div>
                    <label for="content_title" class="mb-2 block text-sm font-medium text-gray-700">
                        Judul Deskripsi *
                    </label>

                    <input
                        type="text"
                        id="content_title"
                        name="content_title"
                        value="{{ old('content_title') }}"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                    >

                    @error('content_title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="content_description" class="mb-2 block text-sm font-medium text-gray-700">
                        Deskripsi
                    </label>

                    <textarea
                        id="content_description"
                        name="content_description"
                        rows="5"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                    >{{ old('content_description') }}</textarea>

                    @error('content_description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- 03 KOMITMEN --}}
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-lg font-bold text-brand-navy">
                03. Komitmen Kualitas & Pengadaan
            </h2>

            <div class="mt-6 space-y-5">
                <div>
                    <label for="commitment_title" class="mb-2 block text-sm font-medium text-gray-700">
                        Judul Komitmen
                    </label>

                    <input
                        type="text"
                        id="commitment_title"
                        name="commitment_title"
                        value="{{ old('commitment_title') }}"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                    >

                    @error('commitment_title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="commitment_description" class="mb-2 block text-sm font-medium text-gray-700">
                        Deskripsi Komitmen
                    </label>

                    <textarea
                        id="commitment_description"
                        name="commitment_description"
                        rows="5"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                    >{{ old('commitment_description') }}</textarea>

                    @error('commitment_description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- 04 CAKUPAN --}}
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-lg font-bold text-brand-navy">
                04. Cakupan Pengadaan & Pasokan
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Atur judul, subjudul, dan enam card cakupan.
            </p>

            <div class="mt-6 space-y-5">
                <div>
                    <label for="coverage_title" class="mb-2 block text-sm font-medium text-gray-700">
                        Judul Cakupan *
                    </label>

                    <input
                        type="text"
                        id="coverage_title"
                        name="coverage_title"
                        value="{{ old('coverage_title') }}"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                    >

                    @error('coverage_title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="coverage_description" class="mb-2 block text-sm font-medium text-gray-700">
                        Subjudul Cakupan
                    </label>

                    <textarea
                        id="coverage_description"
                        name="coverage_description"
                        rows="3"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                    >{{ old('coverage_description') }}</textarea>

                    @error('coverage_description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- PETUNJUK POSISI CARD --}}
            <div class="mt-8 rounded-xl border border-blue-100 bg-blue-50 p-4">
                <h3 class="font-semibold text-blue-900">Petunjuk Posisi Enam Card</h3>

                <p class="mt-1 text-xs text-blue-800">
                    Card akan ditampilkan dalam dua kolom pada halaman website.
                </p>

                <div class="mt-4 grid grid-cols-2 gap-2">
                    @foreach ([
                        1 => 'Baris 1 - Kiri',
                        2 => 'Baris 1 - Kanan',
                        3 => 'Baris 2 - Kiri',
                        4 => 'Baris 2 - Kanan',
                        5 => 'Baris 3 - Kiri',
                        6 => 'Baris 3 - Kanan',
                    ] as $position => $description)
                        <div class="rounded-lg border border-blue-100 bg-white p-3 text-center">
                            <p class="text-xs font-bold text-blue-900">
                                Posisi {{ $position }}
                            </p>

                            <p class="mt-1 text-xs text-gray-600">{{ $description }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- ENAM CARD CAKUPAN --}}
            <div class="mt-8 space-y-5">
                <h3 class="font-semibold text-gray-800">Enam Card Cakupan</h3>

                @for ($i = 0; $i < 6; $i++)
                    <div class="rounded-xl border border-gray-200 bg-gray-50 p-5">
                        <div class="mb-4 flex items-center justify-between gap-3">
                            <h4 class="font-semibold text-gray-800">
                                Card {{ $i + 1 }}
                            </h4>

                            <span class="rounded-full bg-blue-100 px-3 py-1 text-center text-xs font-semibold text-blue-700">
                                @switch($i + 1)
                                    @case(1) Posisi 1 - Kiri @break
                                    @case(2) Posisi 2 - Kanan @break
                                    @case(3) Posisi 3 - Kiri @break
                                    @case(4) Posisi 4 - Kanan @break
                                    @case(5) Posisi 5 - Kiri @break
                                    @case(6) Posisi 6 - Kanan @break
                                @endswitch
                            </span>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">
                                Deskripsi Card *
                            </label>

                            <textarea
                                name="items[{{ $i }}][description]"
                                rows="3"
                                required
                                placeholder="Masukkan deskripsi cakupan..."
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm"
                            >{{ old("items.$i.description") }}</textarea>

                            @error("items.$i.description")
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <input
                            type="hidden"
                            name="items[{{ $i }}][sort_order]"
                            value="{{ $i + 1 }}"
                        >

                        <input
                            type="hidden"
                            name="items[{{ $i }}][is_active]"
                            value="1"
                        >
                    </div>
                @endfor
            </div>
        </div>

      
            {{-- TOMBOL AKSI --}}
        <div class="flex flex-col items-center gap-3 border-t border-gray-200 pt-6">

            <button
                type="submit"
                class="w-full max-w-xs rounded-lg bg-brand-navy px-5 py-3 text-center text-sm font-bold text-white shadow-sm transition hover:bg-blue-950"
            >
                Simpan Layanan dan Detail
            </button>

            <a
                href="{{ route('admin.service-details.index') }}"
                class="w-full max-w-xs rounded-lg border border-gray-300 px-5 py-2.5 text-center text-sm font-semibold text-gray-600 transition hover:bg-gray-50"
            >
                Batal
            </a>

        </div>
    </form>

@endsection
