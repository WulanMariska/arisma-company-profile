
@extends('layouts.admin')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Pengaturan Card Permintaan Harga
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Atur teks dan tautan Card Permintaan Harga pada halaman detail produk dan layanan.
        </p>
    </div>

  
    <form
        action="{{ route('admin.price-request-settings.update') }}"
        method="POST"
        class="space-y-6 rounded-xl border border-gray-200 bg-white p-6 shadow-sm"
    >
        @csrf
        @method('PUT')

        <div>
            <h2 class="text-lg font-bold text-gray-800">
                Konten Card
            </h2>
            <p class="mt-1 text-xs text-gray-500">
                Atur tulisan yang ditampilkan pada card permintaan harga.
            </p>
        </div>

        <div>
            <label for="label" class="mb-2 block text-sm font-semibold text-gray-700">
                Label
            </label>
            <input
                type="text"
                id="label"
                name="label"
                value="{{ old('label', $settings->label) }}"
                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:ring-brand-navy"
                required
            >
            @error('label')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="title" class="mb-2 block text-sm font-semibold text-gray-700">
                Judul Card
            </label>
            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title', $settings->title) }}"
                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:ring-brand-navy"
                required
            >
            @error('title')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="description" class="mb-2 block text-sm font-semibold text-gray-700">
                Deskripsi
            </label>
            <textarea
                id="description"
                name="description"
                rows="4"
                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:ring-brand-navy"
                required
            >{{ old('description', $settings->description) }}</textarea>
            @error('description')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="border-t border-gray-200 pt-6">
            <h2 class="text-lg font-bold text-gray-800">
                Tombol Utama
            </h2>
        </div>

        <div>
            <label for="primary_button_text" class="mb-2 block text-sm font-semibold text-gray-700">
                Teks Tombol Utama
            </label>
            <input
                type="text"
                id="primary_button_text"
                name="primary_button_text"
                value="{{ old('primary_button_text', $settings->primary_button_text) }}"
                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                required
            >
            @error('primary_button_text')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="primary_button_link" class="mb-2 block text-sm font-semibold text-gray-700">
                Link Tombol Utama
            </label>
            <input
                type="text"
                id="primary_button_link"
                name="primary_button_link"
                value="{{ old('primary_button_link', $settings->primary_button_link) }}"
                placeholder="/kontak atau https://wa.me/628..."
                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                required
            >
            @error('primary_button_link')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="border-t border-gray-200 pt-6">
            <h2 class="text-lg font-bold text-gray-800">
                Tombol Kedua
            </h2>
        </div>

        <div>
            <label for="secondary_button_text" class="mb-2 block text-sm font-semibold text-gray-700">
                Teks Tombol Kedua
            </label>
            <input
                type="text"
                id="secondary_button_text"
                name="secondary_button_text"
                value="{{ old('secondary_button_text', $settings->secondary_button_text) }}"
                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                required
            >
            @error('secondary_button_text')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="secondary_button_link" class="mb-2 block text-sm font-semibold text-gray-700">
                Link Tombol Kedua
            </label>
            <input
                type="text"
                id="secondary_button_link"
                name="secondary_button_link"
                value="{{ old('secondary_button_link', $settings->secondary_button_link) }}"
                placeholder="/kontak"
                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                required
            >
            @error('secondary_button_link')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end border-t border-gray-200 pt-5">
            <button
                type="submit"
                class="rounded-lg bg-brand-navy px-6 py-3 text-sm font-bold text-white transition hover:opacity-90"
            >
                Simpan Pengaturan
            </button>
        </div>

    </form>
</div>
@endsection
