
@extends('layouts.admin')

@section('title', 'Edit Keunggulan Beranda')

@section('content')
    <div class="space-y-6">
        <x-admin.page-header
            title="Edit Keunggulan"
            description="Perbarui informasi keunggulan yang ditampilkan pada halaman Beranda."
        />

        {{-- Notifikasi Error --}}
        @if (session('error'))
            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        {{-- Validasi Error --}}
        @if ($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <p class="font-semibold">Periksa kembali isian berikut:</p>

                <ul class="mt-2 list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route('admin.home-page-features.update', $feature) }}"
            method="POST"
            class="space-y-6"
        >
            @csrf
            @method('PUT')

            <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <div class="mb-5">
                    <h2 class="text-base font-semibold text-gray-900">
                        Informasi Keunggulan
                    </h2>

                    <p class="mt-1 text-sm text-gray-500">
                        Perbarui informasi kartu keunggulan Beranda.
                    </p>
                </div>

                <div class="space-y-5">

                    {{-- Judul --}}
                    <div>
                        <label for="title" class="mb-2 block text-sm font-medium text-gray-700">
                            Judul Keunggulan
                        </label>

                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="{{ old('title', $feature->title) }}"
                            placeholder="Masukkan judul keunggulan"
                            required
                            maxlength="255"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:ring-brand-navy"
                        >

                        @error('title')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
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
                            rows="4"
                            placeholder="Masukkan deskripsi singkat keunggulan"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:ring-brand-navy"
                        >{{ old('description', $feature->description) }}</textarea>

                        @error('description')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Ikon --}}
                    <div>
                        <label for="icon" class="mb-2 block text-sm font-medium text-gray-700">
                            Ikon
                        </label>

                        <input
                            type="text"
                            id="icon"
                            name="icon"
                            value="{{ old('icon', $feature->icon) }}"
                            placeholder="Contoh: shield-check"
                            maxlength="100"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:ring-brand-navy"
                        >

                        <p class="mt-1 text-xs text-gray-500">
                            Masukkan nama ikon sesuai format ikon yang digunakan pada komponen publik.
                        </p>

                        @error('icon')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div>
                        <label for="is_active" class="mb-2 block text-sm font-medium text-gray-700">
                            Status Keunggulan
                        </label>

                        <select
                            name="is_active"
                            id="is_active"
                            required
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:ring-brand-navy"
                        >
                            <option
                                value="1"
                                @selected(old('is_active', (string) $feature->is_active) == '1')
                            >
                                Aktif
                            </option>

                            <option
                                value="0"
                                @selected(old('is_active', (string) $feature->is_active) == '0')
                            >
                                Nonaktif
                            </option>
                        </select>

                        @error('is_active')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Nilai tersembunyi, tidak ditampilkan sebagai field --}}
                    <input
                        type="hidden"
                        name="sort_order"
                        value="{{ old('sort_order', $feature->sort_order) }}"
                    >
                </div>
            </section>

            {{-- ACTION --}}
            <div class="flex flex-wrap justify-end gap-3">
                <a
                    href="{{ route('admin.home-page-content.edit') }}"
                    class="rounded-lg border border-gray-300 px-5 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-50"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="rounded-lg bg-brand-navy px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-900"
                >
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
