
@extends('layouts.admin')

@section('content')

    <x-admin.page-header
        title="Layanan dan Produk"
        description="Kelola seluruh layanan dan produk yang ditampilkan pada website perusahaan."
    >
        <x-slot:actions>
            <a href="{{ route('admin.services.create') }}"
                class="inline-flex items-center rounded-lg bg-brand-navy px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-950">
                + Tambah Layanan
            </a>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Total Layanan dan Produk</p>
            <p class="mt-2 text-2xl font-bold text-brand-navy">
                {{ $services->total() }}
            </p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Halaman Pengelolaan</p>
            <p class="mt-2 text-2xl font-bold text-brand-navy">Layanan & Produk</p>
        </div>
    </div>

    <x-admin.table :headers="['No.', 'Gambar', 'Nama', 'Kategori', 'Urutan', 'Status', 'Aksi']">

        @forelse ($services as $index => $service)
            <tr>
                <td class="px-6 py-4">
                    {{ $services->firstItem() + $index }}
                </td>

                <td class="px-6 py-4">
                    @if ($service->image)
                        <img
                            src="{{ asset('storage/' . $service->image) }}"
                            alt="{{ $service->title }}"
                            class="h-14 w-16 rounded-lg object-cover"
                        >
                    @else
                        <div class="flex h-14 w-16 items-center justify-center rounded-lg bg-gray-100 text-xs text-gray-400">
                            No Image
                        </div>
                    @endif
                </td>

                <td class="px-6 py-4 font-medium text-gray-900">
                    {{ $service->title }}
                </td>

                <td class="px-6 py-4">
                    {{ $service->type === 'product' ? 'Produk' : 'Layanan' }}
                </td>

                <td class="px-6 py-4">
                    {{ $service->sort_order }}
                </td>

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

                <td class="px-6 py-4">
                    <div class="flex items-center gap-2">
                        <a
                            href="{{ route('admin.services.edit', $service) }}"
                            class="rounded-lg bg-amber-100 px-3 py-2 text-xs font-semibold text-amber-700 hover:bg-amber-200"
                        >
                            Edit
                        </a>

                        <form
                            action="{{ route('admin.services.destroy', $service) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus layanan ini?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="rounded-lg bg-red-100 px-3 py-2 text-xs font-semibold text-red-700 hover:bg-red-200"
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
                        Klik tombol Tambah Layanan untuk memasukkan data pertama.
                    </p>
                </td>
            </tr>
        @endforelse

    </x-admin.table>

    <div class="mt-5">
        {{ $services->links() }}
    </div>

@endsection
