
@extends('layouts.admin')

@section('content')

    <x-admin.page-header
        title="Setting Kontak"
        description="Atur judul, deskripsi, label, dan placeholder formulir kontak pada website."
    />

    {{-- PENGATURAN FORMULIR --}}
    <div class="mx-auto max-w-4xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

      

        @if (session('error'))
            <div class="mb-6 rounded-lg bg-red-50 p-4 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        <form
            action="{{ route('admin.contact-form-settings.update') }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            <div class="space-y-6">

                {{-- Informasi Formulir --}}
                <div>
                    <h3 class="mb-4 text-base font-semibold text-gray-800">
                        Informasi Formulir
                    </h3>

                    <div class="space-y-4">
                        <div>
                            <label for="form_title" class="mb-2 block text-sm font-medium text-gray-700">
                                Judul Formulir <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="text"
                                id="form_title"
                                name="form_title"
                                value="{{ old('form_title', $settings->form_title) }}"
                                required
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                            >

                            @error('form_title')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="form_description" class="mb-2 block text-sm font-medium text-gray-700">
                                Deskripsi Formulir
                            </label>

                            <textarea
                                id="form_description"
                                name="form_description"
                                rows="3"
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                            >{{ old('form_description', $settings->form_description) }}</textarea>

                            @error('form_description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Field Nama --}}
                <div class="border-t border-gray-200 pt-6">
                    <h3 class="mb-4 text-base font-semibold text-gray-800">
                        Field Nama Lengkap
                    </h3>

                    <div class="space-y-4">
                        <div>
                            <label for="name_label" class="mb-2 block text-sm font-medium text-gray-700">
                                Label Nama
                            </label>

                            <input
                                type="text"
                                id="name_label"
                                name="name_label"
                                value="{{ old('name_label', $settings->name_label) }}"
                                required
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                            >

                            @error('name_label')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="name_placeholder" class="mb-2 block text-sm font-medium text-gray-700">
                                Placeholder Nama
                            </label>

                            <input
                                type="text"
                                id="name_placeholder"
                                name="name_placeholder"
                                value="{{ old('name_placeholder', $settings->name_placeholder) }}"
                                required
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                            >

                            @error('name_placeholder')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Field Email --}}
                <div class="border-t border-gray-200 pt-6">
                    <h3 class="mb-4 text-base font-semibold text-gray-800">
                        Field Email
                    </h3>

                    <div class="space-y-4">
                        <div>
                            <label for="email_label" class="mb-2 block text-sm font-medium text-gray-700">
                                Label Email
                            </label>

                            <input
                                type="text"
                                id="email_label"
                                name="email_label"
                                value="{{ old('email_label', $settings->email_label) }}"
                                required
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                            >

                            @error('email_label')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email_placeholder" class="mb-2 block text-sm font-medium text-gray-700">
                                Placeholder Email
                            </label>

                            <input
                                type="text"
                                id="email_placeholder"
                                name="email_placeholder"
                                value="{{ old('email_placeholder', $settings->email_placeholder) }}"
                                required
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                            >

                            @error('email_placeholder')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Field WhatsApp --}}
                <div class="border-t border-gray-200 pt-6">
                    <h3 class="mb-4 text-base font-semibold text-gray-800">
                        Field Nomor WhatsApp
                    </h3>

                    <div class="space-y-4">
                        <div>
                            <label for="whatsapp_label" class="mb-2 block text-sm font-medium text-gray-700">
                                Label WhatsApp
                            </label>

                            <input
                                type="text"
                                id="whatsapp_label"
                                name="whatsapp_label"
                                value="{{ old('whatsapp_label', $settings->whatsapp_label) }}"
                                required
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                            >

                            @error('whatsapp_label')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="whatsapp_placeholder" class="mb-2 block text-sm font-medium text-gray-700">
                                Placeholder WhatsApp
                            </label>

                            <input
                                type="text"
                                id="whatsapp_placeholder"
                                name="whatsapp_placeholder"
                                value="{{ old('whatsapp_placeholder', $settings->whatsapp_placeholder) }}"
                                required
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                            >

                            @error('whatsapp_placeholder')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Field Bidang Layanan --}}
                <div class="border-t border-gray-200 pt-6">
                    <h3 class="mb-4 text-base font-semibold text-gray-800">
                        Field Bidang Layanan
                    </h3>

                    <div class="space-y-4">
                        <div>
                            <label for="service_label" class="mb-2 block text-sm font-medium text-gray-700">
                                Label Bidang Layanan
                            </label>

                            <input
                                type="text"
                                id="service_label"
                                name="service_label"
                                value="{{ old('service_label', $settings->service_label) }}"
                                required
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                            >

                            @error('service_label')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="service_placeholder" class="mb-2 block text-sm font-medium text-gray-700">
                                Placeholder Bidang Layanan
                            </label>

                            <input
                                type="text"
                                id="service_placeholder"
                                name="service_placeholder"
                                value="{{ old('service_placeholder', $settings->service_placeholder) }}"
                                required
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                            >

                            @error('service_placeholder')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Field Pesan --}}
                <div class="border-t border-gray-200 pt-6">
                    <h3 class="mb-4 text-base font-semibold text-gray-800">
                        Field Pesan
                    </h3>

                    <div class="space-y-4">
                        <div>
                            <label for="message_label" class="mb-2 block text-sm font-medium text-gray-700">
                                Label Pesan
                            </label>

                            <input
                                type="text"
                                id="message_label"
                                name="message_label"
                                value="{{ old('message_label', $settings->message_label) }}"
                                required
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                            >

                            @error('message_label')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="message_placeholder" class="mb-2 block text-sm font-medium text-gray-700">
                                Placeholder Pesan
                            </label>

                            <textarea
                                id="message_placeholder"
                                name="message_placeholder"
                                rows="3"
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                            >{{ old('message_placeholder', $settings->message_placeholder) }}</textarea>

                            @error('message_placeholder')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Tombol Kirim --}}
                <div class="border-t border-gray-200 pt-6">
                    <h3 class="mb-4 text-base font-semibold text-gray-800">
                        Tombol Formulir
                    </h3>

                    <div>
                        <label for="submit_button_text" class="mb-2 block text-sm font-medium text-gray-700">
                            Teks Tombol Kirim
                        </label>

                        <input
                            type="text"
                            id="submit_button_text"
                            name="submit_button_text"
                            value="{{ old('submit_button_text', $settings->submit_button_text) }}"
                            required
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                        >

                        @error('submit_button_text')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

            </div>

            {{-- Tombol Aksi Pengaturan --}}
            <div class="mt-8 flex flex-col-reverse gap-3 border-t border-gray-200 pt-6 sm:flex-row sm:justify-end">

                <a
                    href="{{ route('admin.dashboard') }}"
                    class="rounded-lg border border-gray-300 px-5 py-3 text-center text-sm font-semibold text-gray-600 transition hover:bg-gray-50"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="rounded-lg bg-brand-navy px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-950"
                >
                    Simpan Pengaturan
                </button>

            </div>

        </form>

    </div>

    {{-- DAFTAR BIDANG LAYANAN --}}
    <div class="mx-auto mt-8 max-w-4xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

        <div class="mb-6">
            <h3 class="text-base font-semibold text-gray-800">
                Daftar Bidang Layanan
            </h3>

            <p class="mt-1 text-sm text-gray-500">
                Kelola pilihan bidang layanan yang ditampilkan pada formulir kontak website.
            </p>
        </div>

        {{-- Form Tambah Bidang Layanan --}}
        <form
            action="{{ route('admin.contact-form-services.store') }}"
            method="POST"
            class="mb-8"
        >
            @csrf

            <div class="flex flex-col gap-3 sm:flex-row">
                <div class="flex-1">
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama bidang layanan..."
                        required
                        maxlength="255"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                    >

                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="rounded-lg bg-brand-navy px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-950"
                >
                    Tambah Bidang
                </button>
            </div>
        </form>

        {{-- Tabel Bidang Layanan --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-y border-gray-200 bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 font-semibold">
                            Nama Bidang Layanan
                        </th>

                        <th class="px-4 py-3 text-center font-semibold">
                            Status
                        </th>

                        <th class="px-4 py-3 text-right font-semibold">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
                    @forelse ($services as $service)
                        <tr>
                            <td class="px-4 py-4 font-medium text-gray-800">
                                {{ $service->name }}
                            </td>

                            <td class="px-4 py-4 text-center">
                                @if ($service->is_active)
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                        Aktif
                                    </span>
                                @else
                                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="px-4 py-4">
                                <div class="flex flex-wrap justify-end gap-2">

                                    {{-- Edit Bidang Layanan --}}
                                    <form
                                        action="{{ route('admin.contact-form-services.update', $service) }}"
                                        method="POST"
                                        class="flex gap-2"
                                    >
                                        @csrf
                                        @method('PUT')

                                        <input
                                            type="text"
                                            name="name"
                                            value="{{ $service->name }}"
                                            required
                                            maxlength="255"
                                            class="w-36 rounded-lg border border-gray-300 px-3 py-2 text-xs focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                                        >

                                        <button
                                            type="submit"
                                            class="rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-100"
                                        >
                                            Simpan
                                        </button>
                                    </form>

                                    {{-- Aktif / Nonaktif --}}
                                    <form
                                        action="{{ route('admin.contact-form-services.toggle-status', $service) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="rounded-lg bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-700 transition hover:bg-amber-100"
                                        >
                                            {{ $service->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>

                                    {{-- Hapus Bidang Layanan --}}
                                    <form
                                        action="{{ route('admin.contact-form-services.destroy', $service) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus bidang layanan ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-100"
                                        >
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-8 text-center text-sm text-gray-500">
                                Belum ada bidang layanan yang ditambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-6">
            {{ $services->links() }}
        </div>

    </div>

@endsection
