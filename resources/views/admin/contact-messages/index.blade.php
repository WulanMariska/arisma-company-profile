
@extends('layouts.admin')

@section('content')
    <div class="mx-auto max-w-7xl space-y-6">

        {{-- HEADER --}}
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Pesan Masuk
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Kelola pesan dan pertanyaan dari pengunjung website.
            </p>
        </div>

        {{-- RINGKASAN --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Total Pesan</p>
                <p class="mt-2 text-3xl font-bold text-gray-800">
                    {{ $messages->total() }}
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Belum Dibaca</p>
                <p class="mt-2 text-3xl font-bold text-blue-600">
                    {{ $unreadCount }}
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Sudah Dibaca</p>
                <p class="mt-2 text-3xl font-bold text-green-600">
                    {{ $messages->total() - $unreadCount }}
                </p>
            </div>

        </div>

        {{-- NOTIFIKASI --}}
       

        @if (session('error'))
            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        {{-- DAFTAR PESAN --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-200 px-6 py-5">
                <h2 class="font-bold text-gray-800">
                    Daftar Pesan
                </h2>
            </div>

            @forelse ($messages as $message)

                <div class="flex flex-col gap-4 border-b border-gray-100 px-6 py-5 transition hover:bg-gray-50 sm:flex-row sm:items-center sm:justify-between">

                    <div class="min-w-0 flex-1">

                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="font-semibold text-gray-800">
                                {{ $message->name }}
                            </h3>

                            @if ($message->is_read)
                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                    Sudah Dibaca
                                </span>
                            @else
                                <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                                    Baru
                                </span>
                            @endif
                        </div>

                        <p class="mt-1 text-sm text-gray-500">
                            {{ $message->email }}
                        </p>

                        <p class="mt-2 text-sm text-gray-600">
                            Bidang: {{ $message->service }}
                        </p>

                        <p class="mt-1 line-clamp-2 text-sm text-gray-500">
                            {{ $message->message }}
                        </p>

                        <p class="mt-2 text-xs text-gray-400">
                            {{ $message->created_at?->format('d M Y, H:i') }}
                        </p>

                    </div>

                    <div class="flex shrink-0 items-center gap-2">

                        <a
                            href="{{ route('admin.contact-messages.show', $message) }}"
                            class="rounded-lg bg-brand-navy px-4 py-2 text-xs font-semibold text-white transition hover:bg-blue-950"
                        >
                            Lihat Detail
                        </a>

                        <form
                            action="{{ route('admin.contact-messages.destroy', $message) }}"
                            method="POST"
                            onsubmit="return confirm('Apakah kamu yakin ingin menghapus pesan ini?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="rounded-lg border border-red-200 px-4 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-50"
                            >
                                Hapus
                            </button>
                        </form>

                    </div>

                </div>

            @empty

                <div class="px-6 py-16 text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-gray-100">
                        <svg class="h-7 w-7 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>

                    <h3 class="mt-4 font-semibold text-gray-800">
                        Belum Ada Pesan
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Pesan dari pengunjung website akan muncul di sini.
                    </p>
                </div>

            @endforelse

            {{-- PAGINATION --}}
            @if ($messages->hasPages())
                <div class="border-t border-gray-200 px-6 py-4">
                    {{ $messages->links() }}
                </div>
            @endif

        </div>

    </div>
@endsection
