
@extends('layouts.admin')

@section('title', 'Data Foto Galeri')

@section('content')

<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

        <x-admin.page-header
            title="Data Foto Galeri"
            description="Kelola dokumentasi foto yang ditampilkan pada halaman Galeri perusahaan."
        />

        <a
            href="{{ route('admin.galleries.create') }}"
            class="inline-flex shrink-0 items-center justify-center rounded-xl bg-brand-navy px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-950"
        >
            + Tambah Foto
        </a>

    </div>

    {{-- NOTIFIKASI BERHASIL --}}
  

    {{-- RINGKASAN GALERI --}}
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

        <div class="rounded-2xl border border-gray-200 bg-white p-7 shadow-sm">
            <p class="text-base text-gray-500">
                Total Foto Galeri
            </p>

            <h2 class="mt-3 text-4xl font-bold text-brand-navy">
                {{ $galleries->total() }}
            </h2>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-7 shadow-sm">
            <p class="text-base text-gray-500">
                Halaman Pengelolaan
            </p>

            <h2 class="mt-3 text-3xl font-bold text-brand-navy">
                Data Foto Galeri
            </h2>
        </div>

    </div>

    {{-- TABEL DATA FOTO GALERI --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="overflow-x-auto">

            <table class="w-full min-w-[1100px] text-left">

                <thead class="bg-gray-50 text-sm uppercase text-gray-600">
                    <tr>
                        <th class="px-9 py-5 font-semibold">No.</th>
                        <th class="px-6 py-5 font-semibold">Judul</th>
                        <th class="px-6 py-5 font-semibold">Foto</th>
                        <th class="px-6 py-5 font-semibold">Kategori</th>
                        <th class="px-6 py-5 font-semibold">Deskripsi</th>
                        <th class="px-6 py-5 font-semibold">Status</th>
                        <th class="px-6 py-5 font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200 text-base text-gray-600">

                    @forelse ($galleries as $gallery)

                        <tr class="transition hover:bg-gray-50">

                            {{-- NOMOR --}}
                            <td class="px-9 py-6">
                                {{ $galleries->firstItem() + $loop->index }}
                            </td>

                            {{-- JUDUL --}}
                            <td class="max-w-xs px-6 py-6 font-semibold text-gray-900">
                                {{ $gallery->title }}
                            </td>

                            {{-- FOTO --}}
                            <td class="px-6 py-6">
                                @if ($gallery->image)
                                    <img
                                        src="{{ asset('storage/' . $gallery->image) }}"
                                        alt="{{ $gallery->title }}"
                                        class="h-24 w-20 rounded-lg border border-gray-200 object-cover"
                                    >
                                @else
                                    <span class="text-sm text-gray-400">
                                        Tidak ada foto
                                    </span>
                                @endif
                            </td>

                            {{-- KATEGORI --}}
                            <td class="px-6 py-6">
                                {{ $gallery->category ?: '-' }}
                            </td>

                            {{-- DESKRIPSI --}}
                            <td class="max-w-sm px-6 py-6">
                                <p class="min-w-[200px] max-w-sm whitespace-normal break-words text-sm leading-relaxed text-gray-600">
                                    {{ $gallery->description ?: '-' }}
                                </p>
                            </td>

                            {{-- STATUS --}}
                            <td class="px-6 py-6">
                                @if ($gallery->is_active)
                                    <span class="rounded-full bg-green-100 px-4 py-2 text-sm font-semibold text-green-700">
                                        Aktif
                                    </span>
                                @else
                                    <span class="rounded-full bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-600">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            {{-- AKSI --}}
                            <td class="px-6 py-6">
                                <div class="flex items-center gap-3">

                                    <a
                                        href="{{ route('admin.galleries.edit', $gallery) }}"
                                        class="rounded-lg bg-amber-100 px-4 py-3 text-sm font-semibold text-amber-700 transition hover:bg-amber-200"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.galleries.destroy', $gallery) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus foto ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="rounded-lg bg-red-100 px-4 py-3 text-sm font-semibold text-red-700 transition hover:bg-red-200"
                                        >
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-gray-500">
                                Belum ada foto galeri.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if ($galleries->hasPages())
            <div class="border-t border-gray-200 px-6 py-4">
                {{ $galleries->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
