
@extends('layouts.admin')

@section('title', 'Edit Foto Galeri')

@section('content')

<div class="space-y-6">

    {{-- HEADER --}}
    <x-admin.page-header
        title="Edit Foto Galeri"
        description="Perbarui informasi dan dokumentasi foto galeri perusahaan."
    />

     
  

    {{-- VALIDATION ERROR --}}
    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="mb-2 font-semibold">Periksa kembali data berikut:</p>
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM EDIT --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

        <div class="mb-7">
            <h2 class="text-xl font-bold text-brand-navy">
                01. Informasi Foto Galeri
            </h2>

            <p class="mt-2 text-sm text-gray-500">
                Perbarui informasi foto yang telah tersimpan.
            </p>
        </div>

        <form
            action="{{ route('admin.galleries.update', $gallery) }}"
            method="POST"
            enctype="multipart/form-data"
            class="space-y-6"
        >
            @csrf
            @method('PUT')

            {{-- JUDUL FOTO --}}
            <div>
                <label for="title" class="mb-2 block text-sm font-medium text-gray-700">
                    Judul Foto *
                </label>

                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title', $gallery->title) }}"
                    required
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                >

                @error('title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- DESKRIPSI --}}
            <div>
                <label for="description" class="mb-2 block text-sm font-medium text-gray-700">
                    Deskripsi Foto
                </label>

                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                >{{ old('description', $gallery->description) }}</textarea>

                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- KATEGORI --}}
            <div>
                <label for="category" class="mb-2 block text-sm font-medium text-gray-700">
                    Kategori
                </label>

                <input
                    type="text"
                    id="category"
                    name="category"
                    value="{{ old('category', $gallery->category) }}"
                    placeholder="Contoh: Kegiatan, Proyek, Dokumentasi"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                >

                @error('category')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- GAMBAR LAMA --}}
            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Gambar Saat Ini
                </label>

                @if ($gallery->image)
                    <div class="mb-4">
                        <img
                            src="{{ asset('storage/' . $gallery->image) }}"
                            alt="{{ $gallery->title }}"
                            class="h-40 w-48 rounded-xl border border-gray-200 object-cover"
                        >
                    </div>
                @else
                    <p class="mb-4 text-sm text-gray-500">
                        Belum ada gambar.
                    </p>
                @endif
            </div>

            {{-- GANTI GAMBAR --}}
            <div>
                <label for="image" class="mb-2 block text-sm font-medium text-gray-700">
                    Ganti Gambar
                </label>

                <input
                    type="file"
                    id="image"
                    name="image"
                    accept=".jpg,.jpeg,.png,.webp"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm"
                >

                <p class="mt-2 text-xs text-gray-500">
                    Kosongkan jika tidak ingin mengganti gambar.
                    Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                </p>

                @error('image')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- STATUS --}}
            <div>
                <input type="hidden" name="is_active" value="0">

                <label class="flex cursor-pointer items-center gap-3">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        @checked(old('is_active', $gallery->is_active ? '1' : '0') == '1')
                        class="h-4 w-4 rounded border-gray-300 text-brand-navy focus:ring-blue-500"
                    >

                    <span class="text-sm font-medium text-gray-700">
                        Tampilkan foto di halaman publik
                    </span>
                </label>
            </div>

            {{-- BUTTON --}}
            <div class="flex justify-end gap-3 border-t border-gray-100 pt-6">

                <a
                    href="{{ route('admin.galleries.index') }}"
                    class="rounded-xl border border-gray-300 px-6 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-50"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="rounded-xl bg-brand-navy px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-950"
                >
                    Simpan Perubahan
                </button>

            </div>

        </form>
    </div>

</div>

@endsection
