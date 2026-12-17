
@extends('layouts.admin')

@section('content')

    <x-admin.page-header
        title="Edit Layanan dan Produk"
        description="Kelola informasi utama dan seluruh konten detail layanan atau produk."
    />

    <form
        action="{{ route('admin.service-details.update', $service) }}"
        method="POST"
        enctype="multipart/form-data"
        class="mx-auto max-w-5xl space-y-6"
    >
        @csrf
        @method('PUT')

        {{-- 01 INFORMASI UTAMA --}}
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-lg font-bold text-brand-navy">01. Informasi Utama</h2>
            <p class="mt-1 text-sm text-gray-500">Informasi dasar produk atau layanan.</p>

            <div class="mt-6 grid grid-cols-1 gap-5 md:grid-cols-2">

                <div>
                    <label for="title" class="mb-2 block text-sm font-medium text-gray-700">
                        Nama Layanan / Produk *
                    </label>

                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title', $service->title) }}"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                    >

                   <x-admin.hero-title-settings
                        title-input-id="title"
                        :size="$content?->hero_title_size ?? 48"
                        :alignment="$content?->hero_title_alignment ?? 'left'"
                        :first-color="$content?->hero_title_color ?? '#FFFFFF'"
                        :second-color="$content?->hero_title_accent_color ?? '#18366F'"
                        :segments="$content?->hero_title_color_segments ?? []"
                    />

                    @error('title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="slug" class="mb-2 block text-sm font-medium text-gray-700">Slug *</label>
                    <input
                        type="text"
                        id="slug"
                        name="slug"
                        value="{{ old('slug', $service->slug) }}"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                    >
                    @error('slug')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="type" class="mb-2 block text-sm font-medium text-gray-700">Kategori *</label>
                    <select
                        id="type"
                        name="type"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                    >
                        <option value="service" @selected(old('type', $service->type) === 'service')>
                            Layanan
                        </option>
                        <option value="product" @selected(old('type', $service->type) === 'product')>
                            Produk
                        </option>
                    </select>
                    @error('type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="sort_order" class="mb-2 block text-sm font-medium text-gray-700">
                        Urutan Tampilan *
                    </label>
                    <input
                        type="number"
                        id="sort_order"
                        name="sort_order"
                        min="0"
                        value="{{ old('sort_order', $service->sort_order) }}"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                    >
                    @error('sort_order')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="description" class="mb-2 block text-sm font-medium text-gray-700">
                        Deskripsi Singkat
                    </label>
                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                    >{{ old('description', $service->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="image" class="mb-2 block text-sm font-medium text-gray-700">
                        Gambar
                    </label>

                    @if ($service->image)
                        <img
                            src="{{ asset('storage/' . $service->image) }}"
                            alt="{{ $service->title }}"
                            class="mb-3 h-40 w-auto rounded-lg border border-gray-200 object-cover"
                        >
                    @endif

                    <input
                        type="file"
                        id="image"
                        name="image"
                        accept=".jpg,.jpeg,.png,.webp"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                    >
                    <p class="mt-1 text-xs text-gray-500">
                        Kosongkan jika tidak ingin mengganti gambar. Maksimal 2 MB.
                    </p>
                    @error('image')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="is_active" class="mb-2 block text-sm font-medium text-gray-700">
                        Status
                    </label>
                    <select
                        id="is_active"
                        name="is_active"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                    >
                        <option value="1" @selected((string) old('is_active', (int) $service->is_active) === '1')>
                            Aktif
                        </option>
                        <option value="0" @selected((string) old('is_active', (int) $service->is_active) === '0')>
                            Nonaktif
                        </option>
                    </select>
                    @error('is_active')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>

        {{-- 02 DESKRIPSI LAYANAN --}}
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-lg font-bold text-brand-navy">02. Deskripsi Layanan</h2>

            <div class="mt-6 space-y-5">
                <div>
                    <label for="content_title" class="mb-2 block text-sm font-medium text-gray-700">
                        Judul Deskripsi *
                    </label>
                    <input
                        type="text"
                        id="content_title"
                        name="content_title"
                        value="{{ old('content_title', $content?->content_title) }}"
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
                    >{{ old('content_description', $content?->content_description) }}</textarea>
                    @error('content_description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- 03 KOMITMEN --}}
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-lg font-bold text-brand-navy">03. Komitmen Kualitas & Pengadaan</h2>

            <div class="mt-6 space-y-5">
                <div>
                    <label for="commitment_title" class="mb-2 block text-sm font-medium text-gray-700">
                        Judul Komitmen
                    </label>
                    <input
                        type="text"
                        id="commitment_title"
                        name="commitment_title"
                        value="{{ old('commitment_title', $content?->commitment_title) }}"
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
                    >{{ old('commitment_description', $content?->commitment_description) }}</textarea>
                    @error('commitment_description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- 04 CAKUPAN --}}
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-lg font-bold text-brand-navy">04. Cakupan Pengadaan & Pasokan</h2>

            <div class="mt-6 space-y-5">
                <div>
                    <label for="coverage_title" class="mb-2 block text-sm font-medium text-gray-700">
                        Judul Cakupan *
                    </label>
                    <input
                        type="text"
                        id="coverage_title"
                        name="coverage_title"
                        value="{{ old('coverage_title', $content?->coverage_title) }}"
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
                    >{{ old('coverage_description', $content?->coverage_description) }}</textarea>
                    @error('coverage_description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- ENAM CARD --}}
            <div class="mt-8 space-y-5">
                <div>
                    <h3 class="font-semibold text-gray-800">Pengaturan Enam Card</h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Ubah deskripsi, status, dan posisi masing-masing card.
                    </p>
                </div>

                @for ($i = 0; $i < 6; $i++)
                    @php
                        $item = $items->firstWhere('sort_order', $i + 1);
                    @endphp

                    <div class="rounded-xl border border-gray-200 bg-gray-50 p-5">
                        <div class="mb-4 flex items-center justify-between">
                            <h4 class="font-semibold text-gray-800">
                                Card {{ $i + 1 }}
                            </h4>

                            <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                                Posisi {{ $i + 1 }}
                            </span>
                        </div>

                        @if ($item)
                            <input
                                type="hidden"
                                name="items[{{ $i }}][id]"
                                value="{{ $item->id }}"
                            >
                        @endif

                        <div class="space-y-4">
                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700">
                                    Deskripsi Card *
                                </label>

                                <textarea
                                    name="items[{{ $i }}][description]"
                                    rows="3"
                                    required
                                    class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm"
                                >{{ old("items.$i.description", $item?->description ?? $item?->title) }}</textarea>

                                @error("items.$i.description")
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700">
                                    Posisi Tampilan *
                                </label>

                                <select
                                    name="items[{{ $i }}][sort_order]"
                                    required
                                    class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm"
                                >
                                    @for ($position = 1; $position <= 6; $position++)
                                        <option
                                            value="{{ $position }}"
                                            @selected((int) old("items.$i.sort_order", $item?->sort_order ?? $i + 1) === $position)
                                        >
                                            Posisi {{ $position }}
                                        </option>
                                    @endfor
                                </select>

                                @error("items.$i.sort_order")
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <input
                                    type="hidden"
                                    name="items[{{ $i }}][is_active]"
                                    value="0"
                                >

                                <label class="flex items-center gap-3">
                                    <input
                                        type="checkbox"
                                        name="items[{{ $i }}][is_active]"
                                        value="1"
                                        @checked((string) old("items.$i.is_active", $item ? (int) $item->is_active : 1) === '1')
                                        class="h-4 w-4 rounded border-gray-300 text-brand-navy"
                                    >

                                    <span class="text-sm font-medium text-gray-700">
                                        Aktifkan card
                                    </span>
                                </label>
                            </div>
                        </div>
                    </div>
                @endfor
            </div>
        </div>

        {{-- TOMBOL --}}
        <div class="flex flex-col-reverse gap-3 border-t border-gray-200 pt-6 sm:flex-row sm:justify-end">
            <a
                href="{{ route('admin.service-details.index') }}"
                class="rounded-lg border border-gray-300 px-5 py-3 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50"
            >
                Batal
            </a>

            <button
                type="submit"
                class="rounded-lg bg-brand-navy px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-950"
            >
                Simpan Perubahan
            </button>
        </div>

    </form>

@endsection
