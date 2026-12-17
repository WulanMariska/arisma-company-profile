
@extends('layouts.admin')

@section('content')

    <x-admin.page-header
        title="Informasi Kontak"
        description="Kelola informasi utama dan alur komunikasi pada halaman Kontak."
    />

    <div class="mx-auto max-w-4xl space-y-8">

        {{-- NOTIFIKASI --}}
      

        @if (session('error'))
            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        {{-- ========================================= --}}
        {{-- 1. PENGATURAN HERO DAN INFORMASI KONTAK --}}
        {{-- ========================================= --}}

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

            <h2 class="mb-2 text-lg font-bold text-gray-800">
                Pengaturan Hero
            </h2>

            <p class="mb-6 text-sm text-gray-500">
                Atur judul, deskripsi, gambar, dan tampilan bagian utama halaman Kontak.
            </p>

            <form
                action="{{ route('admin.contact-page-settings.update') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf
                @method('PUT')

                <div class="space-y-6">

                    {{-- JUDUL HERO --}}
                    <div>
                        <label
                            for="hero_title"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Judul Hero <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            id="hero_title"
                            name="hero_title"
                            value="{{ old('hero_title', $settings?->hero_title ?? 'Mari Bicara, Kami Siap Membantu') }}"
                            placeholder="Masukkan judul Hero..."
                            maxlength="255"
                            required
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                        >

                        @error('hero_title')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <x-admin.hero-title-settings
                            title-input-id="hero_title"
                            :size="$settings?->hero_title_size ?? 48"
                            :alignment="$settings?->hero_title_alignment ?? 'left'"
                            :first-color="$settings?->hero_title_color ?? '#FFFFFF'"
                            :second-color="$settings?->hero_title_accent_color ?? '#18366F'"
                            :segments="$settings?->hero_title_color_segments ?? []"
                        />

                        @error('hero_title_color_segments')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- DESKRIPSI HERO --}}
                    <div>
                        <label
                            for="hero_description"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Deskripsi Hero
                        </label>

                        <textarea
                            id="hero_description"
                            name="hero_description"
                            rows="5"
                            placeholder="Masukkan deskripsi Hero..."
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                        >{{ old('hero_description', $settings?->hero_description) }}</textarea>

                        @error('hero_description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- GAMBAR HERO --}}
                    <div>
                        <label
                            for="hero_image"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Gambar Hero
                        </label>

                        @if ($settings?->hero_image)
                            <div class="mb-4">
                                <p class="mb-2 text-xs text-gray-500">
                                    Gambar saat ini:
                                </p>

                                <img
                                    src="{{ asset('storage/' . $settings->hero_image) }}"
                                    alt="Gambar Hero Kontak"
                                    class="h-48 w-full rounded-lg border border-gray-200 object-cover"
                                >
                            </div>
                        @endif

                        <input
                            type="file"
                            id="hero_image"
                            name="hero_image"
                            accept=".jpg,.jpeg,.png,.webp"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm file:mr-4 file:rounded-md file:border-0 file:bg-amber-50 file:px-4 file:py-2 file:font-medium file:text-amber-700"
                        >

                        <p class="mt-1 text-xs text-gray-500">
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                            Kosongkan jika tidak ingin mengganti gambar.
                        </p>

                        @error('hero_image')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- ========================================= --}}
                    {{-- INFORMASI KONTAK PERUSAHAAN --}}
                    {{-- ========================================= --}}

                    <div class="border-t border-gray-200 pt-6">

                        <h3 class="mb-2 text-lg font-bold text-gray-800">
                            Informasi Kontak Perusahaan
                        </h3>

                        <p class="mb-6 text-sm text-gray-500">
                            Atur informasi WhatsApp, telepon, dan alamat kantor
                            yang akan ditampilkan pada halaman publik.
                        </p>

                        <div class="space-y-5">

                            {{-- WHATSAPP --}}
                            <div>
                                <label
                                    for="whatsapp"
                                    class="mb-2 block text-sm font-medium text-gray-700"
                                >
                                    Nomor WhatsApp
                                </label>

                                <input
                                    type="text"
                                    id="whatsapp"
                                    name="whatsapp"
                                    value="{{ old('whatsapp', $globalSettings?->whatsapp) }}"
                                    maxlength="30"
                                    placeholder="Contoh: 628123456789"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                                >

                                <p class="mt-1 text-xs text-gray-500">
                                    Gunakan kode negara, misalnya 62 untuk Indonesia.
                                </p>

                                @error('whatsapp')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- TELEPON --}}
                            <div>
                                <label
                                    for="phone"
                                    class="mb-2 block text-sm font-medium text-gray-700"
                                >
                                    Nomor Telepon
                                </label>

                                <input
                                    type="text"
                                    id="phone"
                                    name="phone"
                                    value="{{ old('phone', $globalSettings?->phone) }}"
                                    maxlength="30"
                                    placeholder="Masukkan nomor telepon perusahaan"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                                >

                                @error('phone')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- ALAMAT KANTOR --}}
                            <div>
                                <label
                                    for="address"
                                    class="mb-2 block text-sm font-medium text-gray-700"
                                >
                                    Alamat Kantor
                                </label>

                                <textarea
                                    id="address"
                                    name="address"
                                    rows="3"
                                    placeholder="Masukkan alamat lengkap kantor"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                                >{{ old('address', $globalSettings?->address) }}</textarea>

                                @error('address')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- GOOGLE MAPS --}}
                            <div>
                                <label
                                    for="address_url"
                                    class="mb-2 block text-sm font-medium text-gray-700"
                                >
                                    Link Google Maps
                                </label>

                                <input
                                    type="url"
                                    id="address_url"
                                    name="address_url"
                                    value="{{ old('address_url', $globalSettings?->address_url) }}"
                                    placeholder="https://maps.google.com/..."
                                    class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                                >

                                <p class="mt-1 text-xs text-gray-500">
                                    Masukkan link lokasi kantor dari Google Maps.
                                </p>

                                @error('address_url')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </div>

                </div>

                {{-- TOMBOL SIMPAN HERO DAN KONTAK --}}
                <div class="mt-8 flex justify-end border-t border-gray-200 pt-6">
                    <button
                        type="submit"
                        class="rounded-lg bg-brand-navy px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-950"
                    >
                        Simpan Pengaturan
                    </button>
                </div>

            </form>
        </div>

        {{-- ========================================= --}}
        {{-- 2. ALUR SETELAH MENGIRIM PESAN --}}
        {{-- ========================================= --}}

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

            <h2 class="mb-2 text-lg font-bold text-gray-800">
                Alur Setelah Mengirim Pesan
            </h2>

            <p class="mb-6 text-sm text-gray-500">
                Kelola tahapan yang akan ditampilkan kepada pengunjung setelah mengirim pesan.
            </p>

            {{-- FORM TAMBAH TAHAPAN --}}
            <div class="rounded-xl border border-gray-200 bg-gray-50 p-5">

                <h3 class="mb-4 text-base font-semibold text-gray-800">
                    Tambah Tahapan
                </h3>

                <form
                    action="{{ route('admin.contact-process-steps.store') }}"
                    method="POST"
                >
                    @csrf

                    <div class="space-y-4">

                        <div>
                            <label
                                for="new_step_title"
                                class="mb-2 block text-sm font-medium text-gray-700"
                            >
                                Judul Tahapan <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="text"
                                id="new_step_title"
                                name="title"
                                value="{{ old('title') }}"
                                maxlength="255"
                                required
                                placeholder="Contoh: Pesan Diterima"
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                            >

                            @error('title')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label
                                for="new_step_description"
                                class="mb-2 block text-sm font-medium text-gray-700"
                            >
                                Deskripsi Tahapan
                            </label>

                            <textarea
                                id="new_step_description"
                                name="description"
                                rows="3"
                                placeholder="Masukkan penjelasan tahapan..."
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                            >{{ old('description') }}</textarea>

                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                            <div>
                                <label
                                    for="new_step_icon"
                                    class="mb-2 block text-sm font-medium text-gray-700"
                                >
                                    Ikon (Opsional)
                                </label>

                                <input
                                    type="text"
                                    id="new_step_icon"
                                    name="icon"
                                    value="{{ old('icon') }}"
                                    maxlength="255"
                                    placeholder="Nama ikon"
                                    class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                                >

                                <p class="mt-1 text-xs text-gray-500">
                                    Isi sesuai nama ikon yang digunakan pada tampilan publik.
                                </p>

                                @error('icon')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label
                                    for="new_step_sort_order"
                                    class="mb-2 block text-sm font-medium text-gray-700"
                                >
                                    Urutan Tampilan
                                </label>

                                <input
                                    type="number"
                                    id="new_step_sort_order"
                                    name="sort_order"
                                    value="{{ old('sort_order', 0) }}"
                                    min="0"
                                    class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                                >

                                @error('sort_order')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                        <input type="hidden" name="is_active" value="1">

                    </div>

                    <div class="mt-5 flex justify-end">
                        <button
                            type="submit"
                            class="rounded-lg bg-brand-navy px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-950"
                        >
                            Tambah Tahapan
                        </button>
                    </div>

                </form>
            </div>

            {{-- DAFTAR TAHAPAN --}}
            <div class="mt-8 border-t border-gray-200 pt-6">

                <div class="mb-4 flex items-center justify-between gap-3">
                    <h3 class="text-base font-semibold text-gray-800">
                        Daftar Tahapan
                    </h3>

                    <span class="text-xs text-gray-500">
                        {{ $processSteps->total() }} tahapan
                    </span>
                </div>

                <div class="space-y-5">

                    @forelse ($processSteps as $step)

                        <div class="rounded-xl border border-gray-200 bg-gray-50 p-5">

                            <div class="mb-4 flex items-center justify-between gap-3">

                                <h4 class="text-sm font-bold text-gray-800">
                                    Tahapan {{ $processSteps->firstItem() + $loop->index }}
                                </h4>

                                <span class="text-xs text-gray-500">
                                    ID: {{ $step->id }}
                                </span>

                            </div>

                            {{-- FORM EDIT TAHAPAN --}}
                            <form
                                id="edit-contact-step-{{ $step->id }}"
                                action="{{ route('admin.contact-process-steps.update', $step->id) }}"
                                method="POST"
                            >
                                @csrf
                                @method('PUT')

                                <div class="space-y-4">

                                    <div>
                                        <label
                                            for="step_title_{{ $step->id }}"
                                            class="mb-2 block text-sm font-medium text-gray-700"
                                        >
                                            Judul Tahapan
                                        </label>

                                        <input
                                            type="text"
                                            id="step_title_{{ $step->id }}"
                                            name="title"
                                            value="{{ $step->title }}"
                                            maxlength="255"
                                            required
                                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                                        >
                                    </div>

                                    <div>
                                        <label
                                            for="step_description_{{ $step->id }}"
                                            class="mb-2 block text-sm font-medium text-gray-700"
                                        >
                                            Deskripsi Tahapan
                                        </label>

                                        <textarea
                                            id="step_description_{{ $step->id }}"
                                            name="description"
                                            rows="3"
                                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                                        >{{ $step->description }}</textarea>
                                    </div>

                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                                        <div>
                                            <label
                                                for="step_icon_{{ $step->id }}"
                                                class="mb-2 block text-sm font-medium text-gray-700"
                                            >
                                                Ikon
                                            </label>

                                            <input
                                                type="text"
                                                id="step_icon_{{ $step->id }}"
                                                name="icon"
                                                value="{{ $step->icon }}"
                                                maxlength="255"
                                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                                            >
                                        </div>

                                        <div>
                                            <label
                                                for="step_sort_order_{{ $step->id }}"
                                                class="mb-2 block text-sm font-medium text-gray-700"
                                            >
                                                Urutan Tampilan
                                            </label>

                                            <input
                                                type="number"
                                                id="step_sort_order_{{ $step->id }}"
                                                name="sort_order"
                                                value="{{ $step->sort_order }}"
                                                min="0"
                                                required
                                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                                            >
                                        </div>

                                    </div>

                                    <input
                                        type="hidden"
                                        name="is_active"
                                        value="{{ $step->is_active ? 1 : 0 }}"
                                    >

                                </div>

                            </form>

                            {{-- AKSI TAHAPAN --}}
                            <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-gray-200 pt-4">

                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $step->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600' }}">
                                    {{ $step->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>

                                <div class="flex flex-wrap gap-2">

                                    <button
                                        type="submit"
                                        form="edit-contact-step-{{ $step->id }}"
                                        class="rounded-lg bg-brand-navy px-4 py-2 text-xs font-semibold text-white transition hover:bg-blue-950"
                                    >
                                        Simpan Perubahan
                                    </button>

                                    {{-- TOGGLE STATUS --}}
                                    <form
                                        action="{{ route('admin.contact-process-steps.toggle-status', $step->id) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="rounded-lg border border-gray-300 px-4 py-2 text-xs font-semibold text-gray-700 transition hover:bg-gray-100"
                                        >
                                            {{ $step->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>

                                    {{-- HAPUS --}}
                                    <form
                                        action="{{ route('admin.contact-process-steps.destroy', $step->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Apakah kamu yakin ingin menghapus tahapan ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="rounded-lg border border-red-300 px-4 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-50"
                                        >
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </div>

                        </div>

                    @empty

                        <p class="rounded-lg bg-gray-50 p-4 text-sm text-gray-500">
                            Belum ada tahapan proses. Silakan tambahkan tahapan pertama.
                        </p>

                    @endforelse

                </div>

                {{-- PAGINATION --}}
                @if ($processSteps->hasPages())
                    <div class="mt-6 border-t border-gray-200 pt-5">
                        {{ $processSteps->links() }}
                    </div>
                @endif

            </div>
        </div>

        {{-- TOMBOL KEMBALI --}}
        <div class="flex justify-end">
            <a
                href="{{ route('admin.dashboard') }}"
                class="rounded-lg border border-gray-300 px-5 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-50"
            >
                Kembali ke Dashboard
            </a>
        </div>

    </div>

@endsection
