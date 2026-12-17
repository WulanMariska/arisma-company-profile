
@extends('layouts.admin')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-brand-navy">
            Pengaturan CTA
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Atur tampilan Call to Action yang ditampilkan pada seluruh halaman website.
        </p>
    </div>

    {{-- Notifikasi Berhasil --}}
   

    {{-- Notifikasi Validasi --}}
    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="mb-2 font-semibold">Terdapat kesalahan pada pengisian form:</p>
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form CTA --}}
    <form
        action="{{ route('admin.global-settings.cta.update') }}"
        method="POST"
        enctype="multipart/form-data"
        class="space-y-6"
    >
        @csrf
        @method('PUT')

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

            <div class="mb-6 border-b border-gray-200 pb-4">
                <h2 class="text-lg font-semibold text-brand-navy">
                    Konten CTA
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Kelola informasi dan tombol CTA pada website.
                </p>
            </div>

            <div class="space-y-5">

                {{-- Judul CTA --}}
                <div>
                    <label for="cta_title" class="mb-2 block text-sm font-medium text-gray-700">
                        Judul CTA
                    </label>

                    <input
                        type="text"
                        id="cta_title"
                        name="cta_title"
                        value="{{ old('cta_title', $settings->cta_title) }}"
                        placeholder="Masukkan judul CTA"
                        class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-brand-navy focus:outline-none focus:ring-2 focus:ring-brand-navy/20"
                    >

                    @error('cta_title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Deskripsi CTA --}}
                <div>
                    <label for="cta_description" class="mb-2 block text-sm font-medium text-gray-700">
                        Deskripsi CTA
                    </label>

                    <textarea
                        id="cta_description"
                        name="cta_description"
                        rows="4"
                        placeholder="Masukkan deskripsi CTA"
                        class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-brand-navy focus:outline-none focus:ring-2 focus:ring-brand-navy/20"
                    >{{ old('cta_description', $settings->cta_description) }}</textarea>

                    @error('cta_description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Teks Tombol CTA --}}
                <div>
                    <label for="cta_button" class="mb-2 block text-sm font-medium text-gray-700">
                        Teks Tombol CTA
                    </label>

                    <input
                        type="text"
                        id="cta_button"
                        name="cta_button"
                        value="{{ old('cta_button', $settings->cta_button) }}"
                        placeholder="Contoh: Hubungi Kami"
                        class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-brand-navy focus:outline-none focus:ring-2 focus:ring-brand-navy/20"
                    >

                    @error('cta_button')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Link Tombol CTA --}}
                <div>
                    <label for="cta_url" class="mb-2 block text-sm font-medium text-gray-700">
                        Link Tombol CTA
                    </label>

                    <input
                        type="text"
                        id="cta_url"
                        name="cta_url"
                        value="{{ old('cta_url', $settings->cta_url) }}"
                        placeholder="/kontak atau https://..."
                        class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-brand-navy focus:outline-none focus:ring-2 focus:ring-brand-navy/20"
                    >

                    @error('cta_url')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Gambar CTA --}}
                <div>
                    <label for="cta_image" class="mb-2 block text-sm font-medium text-gray-700">
                        Gambar CTA
                    </label>

                    <input
                        type="file"
                        id="cta_image"
                        name="cta_image"
                        accept="image/jpeg,image/png,image/webp"
                        class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-3 text-sm text-gray-700 shadow-sm file:mr-4 file:rounded-md file:border-0 file:bg-gray-100 file:px-4 file:py-2 file:text-sm file:font-medium file:text-gray-700 hover:file:bg-gray-200 focus:border-brand-navy focus:outline-none focus:ring-2 focus:ring-brand-navy/20"
                    >

                    <p class="mt-2 text-xs text-gray-500">
                        Format JPG, JPEG, PNG, atau WebP. Maksimal 2 MB.
                    </p>

                    @if ($settings->cta_image)
                        <div class="mt-4">
                            <p class="mb-2 text-sm font-medium text-gray-700">
                                Gambar CTA saat ini:
                            </p>

                            <img
                                src="{{ asset('storage/' . $settings->cta_image) }}"
                                alt="Gambar CTA"
                                class="h-40 max-w-full rounded-lg border border-gray-200 object-cover"
                            >
                        </div>
                    @endif

                    @error('cta_image')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Tombol Simpan --}}
        <div class="flex justify-end">
            <button
                type="submit"
                class="rounded-lg bg-brand-navy px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-brand-navy focus:ring-offset-2"
            >
                Simpan Pengaturan CTA
            </button>
        </div>

    </form>
</div>
@endsection
