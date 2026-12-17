
@extends('layouts.admin')

@section('content')

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <x-admin.page-header
            title="Detail Layanan dan Produk"
            description="Kelola seluruh layanan dan produk beserta konten detail yang ditampilkan pada website perusahaan."
        />

        <a
            href="{{ route('admin.services.create') }}"
            class="inline-flex shrink-0 items-center justify-center gap-2 rounded-lg bg-brand-navy px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-950"
        >
            + Tambah Layanan
        </a>
    </div>

    {{-- Ringkasan --}}
    <div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Total Layanan dan Produk</p>

            <p class="mt-2 text-2xl font-bold text-brand-navy">
                {{ $services->total() }}
            </p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Halaman Pengelolaan</p>

            <p class="mt-2 text-2xl font-bold text-brand-navy">
                Detail Layanan & Produk
            </p>
        </div>
    </div>

    {{-- Tabel --}}
    <x-admin.table :headers="['No.', 'Nama', 'Foto', 'Kategori', 'Urutan', 'Status', 'Aksi']">

        @forelse ($services as $index => $service)
            <tr>
                {{-- Nomor --}}
                <td class="px-6 py-4">
                    {{ $services->firstItem() + $index }}
                </td>

                {{-- Nama --}}
                <td class="px-6 py-4 font-medium text-gray-900">
                    {{ $service->title }}
                </td>

                {{-- Foto --}}
                <td class="px-6 py-4">
                    @if ($service->image)
                        <img
                            src="{{ asset('storage/' . $service->image) }}"
                            alt="{{ $service->title }}"
                            class="h-16 w-20 rounded-lg border border-gray-200 object-cover"
                            loading="lazy"
                        >
                    @else
                        <div class="flex h-16 w-20 items-center justify-center rounded-lg border border-dashed border-gray-300 bg-gray-50">
                            <span class="text-xs text-gray-400">
                                No Image
                            </span>
                        </div>
                    @endif
                </td>

                {{-- Kategori --}}
                <td class="px-6 py-4">
                    {{ $service->type === 'product' ? 'Produk' : 'Layanan' }}
                </td>

                {{-- Urutan --}}
                <td class="px-6 py-4">
                    {{ $service->sort_order }}
                </td>

                {{-- Status --}}
                <td class="px-6 py-4">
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

                {{-- Aksi --}}
                <td class="px-6 py-4">
                    <div class="flex items-center gap-2">
                        <a
                            href="{{ route('admin.service-details.edit', $service) }}"
                            class="rounded-lg bg-amber-100 px-3 py-2 text-xs font-semibold text-amber-700 transition hover:bg-amber-200"
                        >
                            Edit
                        </a>

                        <form
                            action="{{ route('admin.service-details.destroy', $service) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus layanan atau produk ini beserta seluruh detailnya?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="rounded-lg bg-red-100 px-3 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-200"
                            >
                                Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>

        @empty
            <tr>
                <td colspan="7" class="px-6 py-12 text-center">
                    <p class="font-medium text-gray-600">
                        Belum ada data layanan dan produk.
                    </p>

                    <p class="mt-1 text-sm text-gray-400">
                        Klik tombol Tambah Layanan untuk menambahkan data baru.
                    </p>
                </td>
            </tr>
        @endforelse

    </x-admin.table>

    {{-- Pagination --}}
    <div class="mt-5">
        {{ $services->links() }}
    </div>

@endsection
