
@extends('layouts.admin')

@section('content')

    <x-admin.page-header
        title="Edit Layanan dan Produk"
        description="Perbarui informasi layanan atau produk perusahaan."
    />

    <div class="mx-auto max-w-4xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

        <form
            action="{{ route('admin.services.update', $service) }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            <div class="space-y-6">

                {{-- Nama --}}
                <div>
                    <label for="title" class="mb-2 block text-sm font-medium text-gray-700">
                        Nama Layanan / Produk <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title', $service->title) }}"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                    >

                    @error('title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Slug --}}
                <div>
                    <label for="slug" class="mb-2 block text-sm font-medium text-gray-700">
                        Slug <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="slug"
                        name="slug"
                        value="{{ old('slug', $service->slug) }}"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                    >

                    @error('slug')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Kategori --}}
                <div>
                    <label for="type" class="mb-2 block text-sm font-medium text-gray-700">
                        Kategori <span class="text-red-500">*</span>
                    </label>

                    <select
                        id="type"
                        name="type"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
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

                {{-- Gambar --}}
                <div>
                    <label for="image" class="mb-2 block text-sm font-medium text-gray-700">
                        Gambar
                    </label>

                    @if ($service->image)
                        <div class="mb-4">
                            <p class="mb-2 text-xs text-gray-500">Gambar saat ini:</p>

                            <img
                                src="{{ asset('storage/' . $service->image) }}"
                                alt="{{ $service->title }}"
                                class="h-36 w-48 rounded-lg border border-gray-200 object-cover"
                            >
                        </div>
                    @endif

                    <input
                        type="file"
                        id="image"
                        name="image"
                        accept=".jpg,.jpeg,.png,.webp"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm file:mr-4 file:rounded-md file:border-0 file:bg-amber-50 file:px-4 file:py-2 file:font-medium file:text-amber-700"
                    >

                    <p class="mt-1 text-xs text-gray-500">
                        Kosongkan jika tidak ingin mengganti gambar. Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </p>

                    @error('image')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label for="description" class="mb-2 block text-sm font-medium text-gray-700">
                        Deskripsi
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                    >{{ old('description', $service->description) }}</textarea>

                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Urutan --}}
                <div>
                    <label for="sort_order" class="mb-2 block text-sm font-medium text-gray-700">
                        Urutan Tampilan <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="number"
                        id="sort_order"
                        name="sort_order"
                        value="{{ old('sort_order', $service->sort_order) }}"
                        min="0"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                    >

                    @error('sort_order')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Status --}}
                <div>
                    <input type="hidden" name="is_active" value="0">

                    <label class="flex cursor-pointer items-center gap-3">
                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            @checked((string) old('is_active', (int) $service->is_active) === '1')
                            class="h-4 w-4 rounded border-gray-300 text-brand-navy focus:ring-brand-navy"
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

            {{-- Tombol --}}
            <div class="mt-8 flex flex-col-reverse gap-3 border-t border-gray-200 pt-6 sm:flex-row sm:justify-end">

                <a
                    href="{{ route('admin.services.index') }}"
                    class="rounded-lg border border-gray-300 px-5 py-3 text-center text-sm font-semibold text-gray-600 transition hover:bg-gray-50"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="rounded-lg bg-brand-navy px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-950"
                >
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

@endsection
