
@extends('layouts.admin')

@section('title', 'Pengaturan Beranda')

@section('content')
    <div class="space-y-8">

        <x-admin.page-header
            title="Pengaturan Beranda"
            description="Kelola konten yang ditampilkan pada halaman utama website."
        />

        {{-- Notifikasi --}}
      

        @if (session('error'))
            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <p class="mb-2 font-semibold">Periksa kembali input berikut:</p>
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ================================================= --}}
        {{-- 1. KEUNGGULAN --}}
        {{-- ================================================= --}}

        <section class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">
                        1. Keunggulan Beranda
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Kelola empat kartu keunggulan yang ditampilkan di bawah Hero.
                    </p>
                </div>

                <a
                    href="{{ route('admin.home-page-features.create') }}"
                    class="inline-flex items-center gap-2 rounded-lg bg-brand-navy px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-900"
                >
                    <span class="text-lg">+</span>
                    Tambah Keunggulan
                </a>
            </div>

            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                            <tr>
                                <th class="px-6 py-4">Ikon</th>
                                <th class="px-6 py-4">Judul</th>
                                <th class="px-6 py-4">Deskripsi</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse ($features as $feature)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4">
                                        <span class="text-xl">
                                            {{ $feature->icon ?: '—' }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 font-medium text-gray-900">
                                        {{ $feature->title }}
                                    </td>

                                    <td class="max-w-md px-6 py-4 text-gray-600">
                                        {{ $feature->description ?: '—' }}
                                    </td>

                                    <td class="px-6 py-4">
                                        @if ($feature->is_active)
                                            <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex justify-end gap-2">
                                            <a
                                                href="{{ route('admin.home-page-features.edit', $feature) }}"
                                                class="rounded-lg border border-gray-300 px-3 py-2 text-xs font-medium text-gray-700 transition hover:bg-gray-100"
                                            >
                                                Edit
                                            </a>

                                            <form
                                                action="{{ route('admin.home-page-features.destroy', $feature) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus keunggulan ini?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="rounded-lg border border-red-200 px-3 py-2 text-xs font-medium text-red-600 transition hover:bg-red-50"
                                                >
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                        <p class="font-medium">Belum ada data keunggulan.</p>
                                        <p class="mt-1 text-xs">
                                            Klik Tambah Keunggulan untuk menambahkan data.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($features->hasPages())
                    <div class="border-t border-gray-100 px-6 py-4">
                        {{ $features->links() }}
                    </div>
                @endif
            </div>
        </section>

        {{-- ================================================= --}}
        {{-- FORM PENGATURAN KONTEN BERANDA --}}
        {{-- ================================================= --}}

        <form
            action="{{ route('admin.home-page-content.update') }}"
            method="POST"
            class="space-y-8"
        >
            @csrf
            @method('PUT')

            {{-- ============================================= --}}
            {{-- 2. TENTANG KAMI --}}
            {{-- ============================================= --}}

            <section class="space-y-5 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">
                        2. Tentang Kami
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Atur informasi perusahaan yang ditampilkan pada bagian Tentang Kami di Beranda.
                    </p>
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    <div>
                        <label for="about_title" class="mb-2 block text-sm font-medium text-gray-700">
                            Label
                        </label>
                        <input
                            type="text"
                            id="about_title"
                            name="about_title"
                            value="{{ old('about_title', $settings->about_title) }}"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-brand-navy focus:ring-brand-navy"
                            placeholder="Contoh: Tentang Perusahaan"
                        >
                    </div>

                    <div>
                        <label for="about_heading" class="mb-2 block text-sm font-medium text-gray-700">
                            Judul Utama
                        </label>
                        <input
                            type="text"
                            id="about_heading"
                            name="about_heading"
                            value="{{ old('about_heading', $settings->about_heading) }}"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-brand-navy focus:ring-brand-navy"
                            placeholder="Mitra cerdas untuk perdagangan dan solusi digital"
                        >
                    </div>
                </div>

                <div>
                    <label for="about_summary" class="mb-2 block text-sm font-medium text-gray-700">
                        Deskripsi Perusahaan
                    </label>
                    <textarea
                        id="about_summary"
                        name="about_summary"
                        rows="4"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-brand-navy focus:ring-brand-navy"
                        placeholder="Masukkan deskripsi perusahaan..."
                    >{{ old('about_summary', $settings->about_summary) }}</textarea>
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    <div>
                        <label for="about_business_count" class="mb-2 block text-sm font-medium text-gray-700">
                            Angka Statistik
                        </label>
                        <input
                            type="number"
                            id="about_business_count"
                            name="about_business_count"
                            min="0"
                            max="999999"
                            value="{{ old('about_business_count', $settings->about_business_count ?? 8) }}"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-brand-navy focus:ring-brand-navy"
                        >
                    </div>

                    <div>
                        <label for="about_business_summary" class="mb-2 block text-sm font-medium text-gray-700">
                            Keterangan Statistik
                        </label>
                        <input
                            type="text"
                            id="about_business_summary"
                            name="about_business_summary"
                            value="{{ old('about_business_summary', $settings->about_business_summary) }}"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-brand-navy focus:ring-brand-navy"
                            placeholder="Contoh: Produk dan solusi bisnis"
                        >
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-5">
                    <h3 class="mb-4 text-sm font-semibold text-gray-900">
                        Kartu Informasi Perusahaan
                    </h3>

                    <div class="grid gap-5 md:grid-cols-2">
                        <div class="space-y-3 rounded-lg border border-gray-200 p-4">
                            <h4 class="text-sm font-semibold text-gray-800">
                                Kartu Pertama
                            </h4>

                            <div>
                                <label for="about_advantage_one_title" class="mb-2 block text-sm font-medium text-gray-700">
                                    Judul
                                </label>
                                <input
                                    type="text"
                                    id="about_advantage_one_title"
                                    name="about_advantage_one_title"
                                    value="{{ old('about_advantage_one_title', $settings->about_advantage_one_title) }}"
                                    class="w-full rounded-lg border-gray-300 text-sm focus:border-brand-navy focus:ring-brand-navy"
                                    placeholder="Terpercaya"
                                >
                            </div>

                            <div>
                                <label for="about_advantage_one_description" class="mb-2 block text-sm font-medium text-gray-700">
                                    Deskripsi
                                </label>
                                <textarea
                                    id="about_advantage_one_description"
                                    name="about_advantage_one_description"
                                    rows="3"
                                    class="w-full rounded-lg border-gray-300 text-sm focus:border-brand-navy focus:ring-brand-navy"
                                >{{ old('about_advantage_one_description', $settings->about_advantage_one_description) }}</textarea>
                            </div>
                        </div>

                        <div class="space-y-3 rounded-lg border border-gray-200 p-4">
                            <h4 class="text-sm font-semibold text-gray-800">
                                Kartu Kedua
                            </h4>

                            <div>
                                <label for="about_advantage_two_title" class="mb-2 block text-sm font-medium text-gray-700">
                                    Judul
                                </label>
                                <input
                                    type="text"
                                    id="about_advantage_two_title"
                                    name="about_advantage_two_title"
                                    value="{{ old('about_advantage_two_title', $settings->about_advantage_two_title) }}"
                                    class="w-full rounded-lg border-gray-300 text-sm focus:border-brand-navy focus:ring-brand-navy"
                                    placeholder="Berorientasi Digital"
                                >
                            </div>

                            <div>
                                <label for="about_advantage_two_description" class="mb-2 block text-sm font-medium text-gray-700">
                                    Deskripsi
                                </label>
                                <textarea
                                    id="about_advantage_two_description"
                                    name="about_advantage_two_description"
                                    rows="3"
                                    class="w-full rounded-lg border-gray-300 text-sm focus:border-brand-navy focus:ring-brand-navy"
                                >{{ old('about_advantage_two_description', $settings->about_advantage_two_description) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-4">
                    <label class="flex items-center gap-3">
                        <input
                            type="hidden"
                            name="about_visible"
                            value="0"
                        >
                        <input
                            type="checkbox"
                            name="about_visible"
                            value="1"
                            @checked(old('about_visible', $settings->about_visible ?? true))
                            class="rounded border-gray-300 text-brand-navy focus:ring-brand-navy"
                        >
                        <span class="text-sm font-medium text-gray-700">
                            Tampilkan bagian Tentang Kami di Beranda
                        </span>
                    </label>
                </div>
            </section>

            {{-- ============================================= --}}
            {{-- 3. LAYANAN --}}
            {{-- ============================================= --}}

            <section class="space-y-5 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">
                        3. Layanan
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Atur jumlah layanan yang ditampilkan pada halaman Beranda.
                    </p>
                </div>

                <div class="max-w-md">
                    <label for="service_count" class="mb-2 block text-sm font-medium text-gray-700">
                        Jumlah Layanan
                    </label>

                    <select
                        id="service_count"
                        name="service_count"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-brand-navy focus:ring-brand-navy"
                    >
                        @foreach ([3, 4, 6] as $count)
                            <option
                                value="{{ $count }}"
                                @selected((int) old('service_count', $settings->service_count ?? 4) === $count)
                            >
                                {{ $count }} Layanan
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="border-t border-gray-100 pt-4">
                    <label class="flex items-center gap-3">
                        <input
                            type="hidden"
                            name="services_visible"
                            value="0"
                        >
                        <input
                            type="checkbox"
                            name="services_visible"
                            value="1"
                            @checked(old('services_visible', $settings->services_visible ?? true))
                            class="rounded border-gray-300 text-brand-navy focus:ring-brand-navy"
                        >
                        <span class="text-sm font-medium text-gray-700">
                            Tampilkan bagian Layanan di Beranda
                        </span>
                    </label>
                </div>
            </section>

            {{-- ============================================= --}}
            {{-- 4. GALERI --}}
            {{-- ============================================= --}}

            <section class="space-y-5 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">
                        4. Galeri
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Atur jumlah foto yang ditampilkan pada halaman Beranda.
                    </p>
                </div>

                <div class="max-w-md">
                    <label for="gallery_count" class="mb-2 block text-sm font-medium text-gray-700">
                        Jumlah Foto
                    </label>

                    <select
                        id="gallery_count"
                        name="gallery_count"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-brand-navy focus:ring-brand-navy"
                    >
                        @foreach ([4, 6, 8] as $count)
                            <option
                                value="{{ $count }}"
                                @selected((int) old('gallery_count', $settings->gallery_count ?? 8) === $count)
                            >
                                {{ $count }} Foto
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="border-t border-gray-100 pt-4">
                    <label class="flex items-center gap-3">
                        <input
                            type="hidden"
                            name="gallery_visible"
                            value="0"
                        >
                        <input
                            type="checkbox"
                            name="gallery_visible"
                            value="1"
                            @checked(old('gallery_visible', $settings->gallery_visible ?? true))
                            class="rounded border-gray-300 text-brand-navy focus:ring-brand-navy"
                        >
                        <span class="text-sm font-medium text-gray-700">
                            Tampilkan bagian Galeri di Beranda
                        </span>
                    </label>
                </div>
            </section>

            {{-- Tombol Simpan --}}
            <div class="flex justify-end">
                <button
                    type="submit"
                    class="rounded-lg bg-brand-navy px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-900"
                >
                    Simpan Pengaturan Beranda
                </button>
            </div>
        </form>
    </div>
@endsection
