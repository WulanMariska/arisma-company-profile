
@extends('layouts.admin')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Pengaturan Global
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Kelola tampilan CTA dan informasi Footer pada seluruh halaman website publik.
        </p>
    </div>

    {{-- Notifikasi --}}
   
    

    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            Terdapat kesalahan pada input. Silakan periksa kembali.
        </div>
    @endif

    <form
        action="{{ route('admin.global-settings.update') }}"
        method="POST"
        enctype="multipart/form-data"
        class="space-y-6"
    >
        @csrf
        @method('PUT')

        {{-- ================= CTA ================= --}}
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

            <div class="mb-6 border-b border-gray-200 pb-4">
                <h2 class="text-lg font-bold text-brand-navy">
                    Pengaturan CTA
                </h2>
                <p class="mt-1 text-xs text-gray-500">
                    Konten CTA yang ditampilkan secara global pada website publik.
                </p>
            </div>

            <div class="space-y-5">

                <div>
                    <label for="cta_title" class="mb-2 block text-sm font-semibold text-gray-700">
                        Judul CTA
                    </label>
                    <input
                        type="text"
                        id="cta_title"
                        name="cta_title"
                        value="{{ old('cta_title', $settings->cta_title) }}"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:ring-brand-navy"
                    >
                    @error('cta_title')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="cta_description" class="mb-2 block text-sm font-semibold text-gray-700">
                        Deskripsi CTA
                    </label>
                    <textarea
                        id="cta_description"
                        name="cta_description"
                        rows="4"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:ring-brand-navy"
                    >{{ old('cta_description', $settings->cta_description) }}</textarea>
                    @error('cta_description')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="cta_button" class="mb-2 block text-sm font-semibold text-gray-700">
                        Teks Tombol CTA
                    </label>
                    <input
                        type="text"
                        id="cta_button"
                        name="cta_button"
                        value="{{ old('cta_button', $settings->cta_button) }}"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                    >
                    @error('cta_button')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="cta_url" class="mb-2 block text-sm font-semibold text-gray-700">
                        Link Tombol CTA
                    </label>
                    <input
                        type="text"
                        id="cta_url"
                        name="cta_url"
                        value="{{ old('cta_url', $settings->cta_url) }}"
                        placeholder="/kontak atau https://wa.me/628..."
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                    >
                    @error('cta_url')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="cta_image" class="mb-2 block text-sm font-semibold text-gray-700">
                        Gambar CTA
                    </label>

                    @if ($settings->cta_image)
                        <div class="mb-3">
                            <img
                                src="{{ asset('storage/' . $settings->cta_image) }}"
                                alt="Gambar CTA saat ini"
                                class="h-36 w-auto rounded-lg border border-gray-200 object-cover"
                            >
                        </div>
                    @endif

                    <input
                        type="file"
                        id="cta_image"
                        name="cta_image"
                        accept="image/*"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                    >
                    <p class="mt-1 text-xs text-gray-500">
                        Format gambar: JPG, JPEG, PNG, atau WebP. Maksimal 2 MB.
                    </p>
                    @error('cta_image')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>


        {{-- ================= FOOTER ================= --}}
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

            <div class="mb-6 border-b border-gray-200 pb-4">
                <h2 class="text-lg font-bold text-brand-navy">
                    Pengaturan Footer
                </h2>
                <p class="mt-1 text-xs text-gray-500">
                    Informasi identitas dan kontak perusahaan yang ditampilkan pada Footer.
                </p>
            </div>

            <div class="space-y-5">

                <div>
                    <label for="company_name" class="mb-2 block text-sm font-semibold text-gray-700">
                        Nama Perusahaan
                    </label>
                    <input
                        type="text"
                        id="company_name"
                        name="company_name"
                        value="{{ old('company_name', $settings->company_name) }}"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                    >
                    @error('company_name')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="company_description" class="mb-2 block text-sm font-semibold text-gray-700">
                        Deskripsi Perusahaan
                    </label>
                    <textarea
                        id="company_description"
                        name="company_description"
                        rows="4"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                    >{{ old('company_description', $settings->company_description) }}</textarea>
                    @error('company_description')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="logo" class="mb-2 block text-sm font-semibold text-gray-700">
                        Logo Perusahaan
                    </label>

                    @if ($settings->logo)
                        <div class="mb-3">
                            <img
                                src="{{ asset('storage/' . $settings->logo) }}"
                                alt="Logo perusahaan saat ini"
                                class="h-24 w-24 rounded-lg border border-gray-200 object-contain p-2"
                            >
                        </div>
                    @endif

                    <input
                        type="file"
                        id="logo"
                        name="logo"
                        accept="image/*"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                    >
                    <p class="mt-1 text-xs text-gray-500">
                        Format gambar: JPG, JPEG, PNG, atau WebP. Maksimal 2 MB.
                    </p>
                    @error('logo')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="border-t border-gray-200 pt-5">
                    <h3 class="text-sm font-bold text-gray-800">
                        Informasi Kontak
                    </h3>
                </div>

                <div>
                    <label for="phone" class="mb-2 block text-sm font-semibold text-gray-700">
                        Nomor Telepon
                    </label>
                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone', $settings->phone) }}"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                    >
                    @error('phone')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="whatsapp" class="mb-2 block text-sm font-semibold text-gray-700">
                        Nomor WhatsApp
                    </label>
                    <input
                        type="text"
                        id="whatsapp"
                        name="whatsapp"
                        value="{{ old('whatsapp', $settings->whatsapp) }}"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                    >
                    @error('whatsapp')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-gray-700">
                        Email Perusahaan
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $settings->email) }}"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                    >
                    @error('email')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="address" class="mb-2 block text-sm font-semibold text-gray-700">
                        Alamat Perusahaan
                    </label>
                    <textarea
                        id="address"
                        name="address"
                        rows="3"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                    >{{ old('address', $settings->address) }}</textarea>
                    @error('address')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="address_url" class="mb-2 block text-sm font-semibold text-gray-700">
                        Link Lokasi Google Maps
                    </label>
                    <input
                        type="text"
                        id="address_url"
                        name="address_url"
                        value="{{ old('address_url', $settings->address_url) }}"
                        placeholder="https://maps.google.com/..."
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                    >
                    @error('address_url')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>


        {{-- Tombol Simpan --}}
        <div class="flex justify-end">
            <button
                type="submit"
                class="rounded-lg bg-brand-navy px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:opacity-90"
            >
                Simpan Pengaturan Global
            </button>
        </div>

    </form>
</div>
@endsection
