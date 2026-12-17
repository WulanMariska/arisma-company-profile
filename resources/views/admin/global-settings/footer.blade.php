
@extends('layouts.admin')

@section('content')
<div class="space-y-6">

    {{-- ====================================== --}}
    {{-- HEADER --}}
    {{-- ====================================== --}}
    <div>
        <h1 class="text-2xl font-bold text-brand-navy">
            Pengaturan Footer
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Kelola identitas perusahaan, informasi kontak, Quick Link,
            serta kategori produk dan layanan pada Footer website.
        </p>
    </div>

    {{-- ====================================== --}}
    {{-- NOTIFIKASI --}}
    {{-- ====================================== --}}
   

    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="mb-2 font-semibold">
                Terdapat kesalahan pada pengisian form:
            </p>

            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- ====================================== --}}
    {{-- 1. IDENTITAS PERUSAHAAN DAN KONTAK --}}
    {{-- ====================================== --}}
    <form
        action="{{ route('admin.global-settings.footer.update') }}"
        method="POST"
        enctype="multipart/form-data"
        class="space-y-6"
    >
        @csrf
        @method('PUT')

        {{-- IDENTITAS PERUSAHAAN --}}
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

            <div class="mb-6 border-b border-gray-200 pb-4">
                <h2 class="text-lg font-semibold text-brand-navy">
                    Identitas Perusahaan
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Kelola nama, deskripsi, dan logo perusahaan pada Footer.
                </p>
            </div>

            <div class="space-y-5">

                {{-- Nama Perusahaan --}}
                <div>
                    <label for="company_name" class="mb-2 block text-sm font-medium text-gray-700">
                        Nama Perusahaan
                    </label>

                    <input
                        type="text"
                        id="company_name"
                        name="company_name"
                        value="{{ old('company_name', $settings->company_name) }}"
                        placeholder="Masukkan nama perusahaan"
                        class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-brand-navy focus:outline-none focus:ring-2 focus:ring-brand-navy/20"
                    >

                    @error('company_name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Deskripsi Perusahaan --}}
                <div>
                    <label for="company_description" class="mb-2 block text-sm font-medium text-gray-700">
                        Deskripsi Perusahaan
                    </label>

                    <textarea
                        id="company_description"
                        name="company_description"
                        rows="4"
                        placeholder="Masukkan deskripsi perusahaan"
                        class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-brand-navy focus:outline-none focus:ring-2 focus:ring-brand-navy/20"
                    >{{ old('company_description', $settings->company_description) }}</textarea>

                    @error('company_description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Logo Perusahaan --}}
                <div>
                    <label for="logo" class="mb-2 block text-sm font-medium text-gray-700">
                        Logo Perusahaan
                    </label>

                    <input
                        type="file"
                        id="logo"
                        name="logo"
                        accept="image/jpeg,image/png,image/webp"
                        class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-3 text-sm text-gray-700 shadow-sm file:mr-4 file:rounded-md file:border-0 file:bg-gray-100 file:px-4 file:py-2 file:text-sm file:font-medium file:text-gray-700 hover:file:bg-gray-200 focus:border-brand-navy focus:outline-none focus:ring-2 focus:ring-brand-navy/20"
                    >

                    <p class="mt-2 text-xs text-gray-500">
                        Format JPG, JPEG, PNG, atau WebP. Maksimal 2 MB.
                    </p>

                    @if ($settings->logo)
                        <div class="mt-4">
                            <p class="mb-2 text-sm font-medium text-gray-700">
                                Logo perusahaan saat ini:
                            </p>

                            <img
                                src="{{ asset('storage/' . $settings->logo) }}"
                                alt="Logo perusahaan"
                                class="h-24 w-24 rounded-lg border border-gray-200 bg-white object-contain p-2"
                            >
                        </div>
                    @endif

                    @error('logo')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>


        {{-- INFORMASI KONTAK --}}
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

            <div class="mb-6 border-b border-gray-200 pb-4">
                <h2 class="text-lg font-semibold text-brand-navy">
                    Informasi Kontak
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Kelola informasi kontak perusahaan yang ditampilkan pada Footer website.
                </p>
            </div>

            <div class="space-y-5">

                {{-- Nomor Telepon --}}
                <div>
                    <label for="phone" class="mb-2 block text-sm font-medium text-gray-700">
                        Nomor Telepon
                    </label>

                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone', $settings->phone) }}"
                        placeholder="Masukkan nomor telepon"
                        class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-brand-navy focus:outline-none focus:ring-2 focus:ring-brand-navy/20"
                    >

                    @error('phone')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- WhatsApp --}}
                <div>
                    <label for="whatsapp" class="mb-2 block text-sm font-medium text-gray-700">
                        WhatsApp
                    </label>

                    <input
                        type="text"
                        id="whatsapp"
                        name="whatsapp"
                        value="{{ old('whatsapp', $settings->whatsapp) }}"
                        placeholder="Contoh: 628123456789"
                        class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-brand-navy focus:outline-none focus:ring-2 focus:ring-brand-navy/20"
                    >

                    @error('whatsapp')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="mb-2 block text-sm font-medium text-gray-700">
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $settings->email) }}"
                        placeholder="Masukkan alamat email perusahaan"
                        class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-brand-navy focus:outline-none focus:ring-2 focus:ring-brand-navy/20"
                    >

                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Alamat Perusahaan --}}
                <div>
                    <label for="address" class="mb-2 block text-sm font-medium text-gray-700">
                        Alamat Perusahaan
                    </label>

                    <textarea
                        id="address"
                        name="address"
                        rows="3"
                        placeholder="Masukkan alamat lengkap perusahaan"
                        class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-brand-navy focus:outline-none focus:ring-2 focus:ring-brand-navy/20"
                    >{{ old('address', $settings->address) }}</textarea>

                    @error('address')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Link Alamat --}}
                <div>
                    <label for="address_url" class="mb-2 block text-sm font-medium text-gray-700">
                        Link Alamat / Google Maps
                    </label>

                    <input
                        type="text"
                        id="address_url"
                        name="address_url"
                        value="{{ old('address_url', $settings->address_url) }}"
                        placeholder="https://maps.google.com/..."
                        class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-brand-navy focus:outline-none focus:ring-2 focus:ring-brand-navy/20"
                    >

                    @error('address_url')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>

        {{-- TOMBOL SIMPAN IDENTITAS DAN KONTAK --}}
        <div class="flex justify-end">
            <button
                type="submit"
                class="rounded-lg bg-brand-navy px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-brand-navy focus:ring-offset-2"
            >
                Simpan Pengaturan Footer
            </button>
        </div>

    </form>


    {{-- ====================================== --}}
    {{-- 2. QUICK LINK --}}
    {{-- ====================================== --}}
    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

        <div class="mb-6 border-b border-gray-200 pb-4">
            <h2 class="text-lg font-semibold text-brand-navy">
                Quick Link
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Kelola tautan navigasi yang ditampilkan pada Footer website.
            </p>
        </div>

        {{-- Form Tambah Quick Link --}}
        <form
            action="{{ route('admin.global-settings.footer.links.store') }}"
            method="POST"
            class="mb-6 grid grid-cols-1 gap-3 md:grid-cols-[1fr_1fr_auto]"
        >
            @csrf

            <input
                type="text"
                name="label"
                value="{{ old('label') }}"
                required
                placeholder="Nama tautan"
                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 placeholder:text-gray-400 focus:border-brand-navy focus:outline-none focus:ring-2 focus:ring-brand-navy/20"
            >

            <input
                type="text"
                name="url"
                value="{{ old('url') }}"
                required
                placeholder="URL, contoh: /tentang-kami"
                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 placeholder:text-gray-400 focus:border-brand-navy focus:outline-none focus:ring-2 focus:ring-brand-navy/20"
            >

            <button
                type="submit"
                class="rounded-lg bg-brand-navy px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-900"
            >
                + Tambah Quick Link
            </button>
        </form>

        {{-- Daftar Quick Link --}}
        <div class="space-y-3">

            @forelse ($footerLinks as $link)
                <div class="rounded-lg border border-gray-200 p-4">

                    <div class="flex flex-col gap-4 lg:flex-row lg:items-center">

                        {{-- Form Edit --}}
                        <form
                            action="{{ route('admin.global-settings.footer.links.update', $link->id) }}"
                            method="POST"
                            class="grid flex-1 grid-cols-1 gap-3 md:grid-cols-2"
                        >
                            @csrf
                            @method('PUT')

                            <input
                                type="text"
                                name="label"
                                value="{{ $link->label }}"
                                required
                                placeholder="Nama tautan"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-900 focus:border-brand-navy focus:outline-none focus:ring-2 focus:ring-brand-navy/20"
                            >

                            <input
                                type="text"
                                name="url"
                                value="{{ $link->url }}"
                                required
                                placeholder="URL tautan"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-900 focus:border-brand-navy focus:outline-none focus:ring-2 focus:ring-brand-navy/20"
                            >

                            <button
                                type="submit"
                                class="w-fit rounded-lg bg-blue-50 px-4 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-100"
                            >
                                Simpan Perubahan
                            </button>
                        </form>

                        {{-- Aksi --}}
                        <div class="flex flex-wrap items-center gap-2">

                            {{-- Status --}}
                            <form
                                action="{{ route('admin.global-settings.footer.links.toggle-status', $link->id) }}"
                                method="POST"
                            >
                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="rounded-lg px-3 py-2 text-xs font-semibold transition {{ $link->is_active ? 'bg-green-50 text-green-700 hover:bg-green-100' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}"
                                >
                                    {{ $link->is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </form>

                            {{-- Hapus --}}
                            <form
                                action="{{ route('admin.global-settings.footer.links.destroy', $link->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus Quick Link ini?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-100"
                                >
                                    Hapus
                                </button>
                            </form>

                        </div>
                    </div>
                </div>

            @empty
                <p class="rounded-lg bg-gray-50 p-4 text-sm text-gray-500">
                    Belum ada Quick Link.
                </p>
            @endforelse

        </div>
    </div>


    {{-- ====================================== --}}
    {{-- 3. KATEGORI PRODUK ASS --}}
    {{-- ====================================== --}}
    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

        <div class="mb-6 border-b border-gray-200 pb-4">
            <h2 class="text-lg font-semibold text-brand-navy">
                Kategori Produk ASS
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Kelola kategori produk yang ditampilkan pada Footer website.
            </p>
        </div>

        {{-- Form Tambah Kategori Produk --}}
        <form
            action="{{ route('admin.global-settings.footer.categories.store', 'product') }}"
            method="POST"
            class="mb-6 grid grid-cols-1 gap-3 md:grid-cols-[1fr_1fr_auto]"
        >
            @csrf

            <input
                type="text"
                name="label"
                value="{{ old('label') }}"
                required
                placeholder="Nama kategori produk"
                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 placeholder:text-gray-400 focus:border-brand-navy focus:outline-none focus:ring-2 focus:ring-brand-navy/20"
            >

            <input
                type="text"
                name="url"
                value="{{ old('url') }}"
                required
                placeholder="URL kategori produk"
                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 placeholder:text-gray-400 focus:border-brand-navy focus:outline-none focus:ring-2 focus:ring-brand-navy/20"
            >

            <button
                type="submit"
                class="rounded-lg bg-brand-navy px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-900"
            >
                + Tambah Kategori
            </button>
        </form>

        {{-- Daftar Kategori Produk --}}
        <div class="space-y-3">

            @forelse ($productCategories as $category)
                <div class="rounded-lg border border-gray-200 p-4">

                    <div class="flex flex-col gap-4 lg:flex-row lg:items-center">

                        {{-- Form Edit --}}
                        <form
                            action="{{ route('admin.global-settings.footer.categories.update', ['type' => 'product', 'id' => $category->id]) }}"
                            method="POST"
                            class="grid flex-1 grid-cols-1 gap-3 md:grid-cols-2"
                        >
                            @csrf
                            @method('PUT')

                            <input
                                type="text"
                                name="label"
                                value="{{ $category->label }}"
                                required
                                placeholder="Nama kategori produk"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-900 focus:border-brand-navy focus:outline-none focus:ring-2 focus:ring-brand-navy/20"
                            >

                            <input
                                type="text"
                                name="url"
                                value="{{ $category->url }}"
                                required
                                placeholder="URL kategori"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-900 focus:border-brand-navy focus:outline-none focus:ring-2 focus:ring-brand-navy/20"
                            >

                            <button
                                type="submit"
                                class="w-fit rounded-lg bg-blue-50 px-4 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-100"
                            >
                                Simpan Perubahan
                            </button>
                        </form>

                        {{-- Aksi --}}
                        <div class="flex flex-wrap items-center gap-2">

                            {{-- Status --}}
                            <form
                                action="{{ route('admin.global-settings.footer.categories.toggle-status', ['type' => 'product', 'id' => $category->id]) }}"
                                method="POST"
                            >
                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="rounded-lg px-3 py-2 text-xs font-semibold transition {{ $category->is_active ? 'bg-green-50 text-green-700 hover:bg-green-100' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}"
                                >
                                    {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </form>

                            {{-- Hapus --}}
                            <form
                                action="{{ route('admin.global-settings.footer.categories.destroy', ['type' => 'product', 'id' => $category->id]) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus kategori produk ini?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-100"
                                >
                                    Hapus
                                </button>
                            </form>

                        </div>
                    </div>
                </div>

            @empty
                <p class="rounded-lg bg-gray-50 p-4 text-sm text-gray-500">
                    Belum ada kategori produk.
                </p>
            @endforelse

        </div>
    </div>


    {{-- ====================================== --}}
    {{-- 4. KATEGORI LAYANAN ASS --}}
    {{-- ====================================== --}}
    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

        <div class="mb-6 border-b border-gray-200 pb-4">
            <h2 class="text-lg font-semibold text-brand-navy">
                Kategori Layanan ASS
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Kelola kategori layanan yang ditampilkan pada Footer website.
            </p>
        </div>

        {{-- Form Tambah Kategori Layanan --}}
        <form
            action="{{ route('admin.global-settings.footer.categories.store', 'service') }}"
            method="POST"
            class="mb-6 grid grid-cols-1 gap-3 md:grid-cols-[1fr_1fr_auto]"
        >
            @csrf

            <input
                type="text"
                name="label"
                value="{{ old('label') }}"
                required
                placeholder="Nama kategori layanan"
                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 placeholder:text-gray-400 focus:border-brand-navy focus:outline-none focus:ring-2 focus:ring-brand-navy/20"
            >

            <input
                type="text"
                name="url"
                value="{{ old('url') }}"
                required
                placeholder="URL kategori layanan"
                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 placeholder:text-gray-400 focus:border-brand-navy focus:outline-none focus:ring-2 focus:ring-brand-navy/20"
            >

            <button
                type="submit"
                class="rounded-lg bg-brand-navy px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-900"
            >
                + Tambah Kategori
            </button>
        </form>

        {{-- Daftar Kategori Layanan --}}
        <div class="space-y-3">

            @forelse ($serviceCategories as $category)
                <div class="rounded-lg border border-gray-200 p-4">

                    <div class="flex flex-col gap-4 lg:flex-row lg:items-center">

                        {{-- Form Edit --}}
                        <form
                            action="{{ route('admin.global-settings.footer.categories.update', ['type' => 'service', 'id' => $category->id]) }}"
                            method="POST"
                            class="grid flex-1 grid-cols-1 gap-3 md:grid-cols-2"
                        >
                            @csrf
                            @method('PUT')

                            <input
                                type="text"
                                name="label"
                                value="{{ $category->label }}"
                                required
                                placeholder="Nama kategori layanan"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-900 focus:border-brand-navy focus:outline-none focus:ring-2 focus:ring-brand-navy/20"
                            >

                            <input
                                type="text"
                                name="url"
                                value="{{ $category->url }}"
                                required
                                placeholder="URL kategori"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-900 focus:border-brand-navy focus:outline-none focus:ring-2 focus:ring-brand-navy/20"
                            >

                            <button
                                type="submit"
                                class="w-fit rounded-lg bg-blue-50 px-4 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-100"
                            >
                                Simpan Perubahan
                            </button>
                        </form>

                        {{-- Aksi --}}
                        <div class="flex flex-wrap items-center gap-2">

                            {{-- Status --}}
                            <form
                                action="{{ route('admin.global-settings.footer.categories.toggle-status', ['type' => 'service', 'id' => $category->id]) }}"
                                method="POST"
                            >
                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="rounded-lg px-3 py-2 text-xs font-semibold transition {{ $category->is_active ? 'bg-green-50 text-green-700 hover:bg-green-100' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}"
                                >
                                    {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </form>

                            {{-- Hapus --}}
                            <form
                                action="{{ route('admin.global-settings.footer.categories.destroy', ['type' => 'service', 'id' => $category->id]) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus kategori layanan ini?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-100"
                                >
                                    Hapus
                                </button>
                            </form>

                        </div>
                    </div>
                </div>

            @empty
                <p class="rounded-lg bg-gray-50 p-4 text-sm text-gray-500">
                    Belum ada kategori layanan.
                </p>
            @endforelse

        </div>
    </div>

</div>
@endsection
