
@extends('layouts.admin')

@section('content')
    <div class="mx-auto max-w-4xl space-y-6">

        {{-- HEADER --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    Detail Pesan
                </h1>

                <p class="mt-1 text-sm text-gray-500">
                    Informasi lengkap pesan dari pengunjung website.
                </p>
            </div>

            <a
                href="{{ route('admin.contact-messages.index') }}"
                class="inline-flex items-center gap-2 text-sm font-semibold text-gray-600 transition hover:text-brand-navy"
            >
                ← Kembali ke Pesan Masuk
            </a>

        </div>

        {{-- INFORMASI PENGIRIM --}}
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 pb-5">

                <h2 class="text-lg font-bold text-gray-800">
                    Informasi Pengirim
                </h2>

                @if ($contactMessage->is_read)
                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                        Sudah Dibaca
                    </span>
                @else
                    <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                        Baru
                    </span>
                @endif

            </div>

            <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2">

                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-gray-400">
                        Nama Lengkap
                    </p>
                    <p class="mt-2 font-semibold text-gray-800">
                        {{ $contactMessage->name }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-gray-400">
                        Email
                    </p>
                    <p class="mt-2 break-all font-semibold text-gray-800">
                        {{ $contactMessage->email }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-gray-400">
                        Nomor WhatsApp
                    </p>
                    <p class="mt-2 font-semibold text-gray-800">
                        {{ $contactMessage->whatsapp }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-gray-400">
                        Bidang Layanan
                    </p>
                    <p class="mt-2 font-semibold text-gray-800">
                        {{ $contactMessage->service }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-gray-400">
                        Tanggal Pesan
                    </p>
                    <p class="mt-2 font-semibold text-gray-800">
                        {{ $contactMessage->created_at?->format('d F Y, H:i') }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-gray-400">
                        Status Pesan
                    </p>
                    <p class="mt-2 font-semibold text-gray-800">
                        {{ $contactMessage->is_read ? 'Sudah Dibaca' : 'Belum Dibaca' }}
                    </p>
                </div>

            </div>

        </div>

        {{-- ISI PESAN --}}
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-gray-200 pb-5">

                <h2 class="text-lg font-bold text-gray-800">
                    Isi Pesan
                </h2>

                @php
                    $whatsappNumber = preg_replace(
                        '/\D+/',
                        '',
                        $contactMessage->whatsapp ?? ''
                    );

                    if (str_starts_with($whatsappNumber, '0')) {
                        $whatsappNumber = '62' . substr($whatsappNumber, 1);
                    } elseif (str_starts_with($whatsappNumber, '8')) {
                        $whatsappNumber = '62' . $whatsappNumber;
                    }
                @endphp

                @if (!empty($whatsappNumber))
                    <a
                        href="https://wa.me/{{ $whatsappNumber }}?text={{ rawurlencode('Halo ' . $contactMessage->name . ', terima kasih telah menghubungi PT. Arisma Smart Solution. Kami ingin menindaklanjuti pesan yang Anda kirimkan.') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 rounded-lg bg-green-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition duration-200 hover:bg-green-700 hover:shadow-md"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="currentColor"
                            class="h-5 w-5"
                        >
                            <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.46 1.34 4.97L2 22l5.25-1.38a9.9 9.9 0 004.78 1.22h.01c5.46 0 9.91-4.45 9.91-9.91A9.9 9.9 0 0012.04 2zm0 18.16a8.2 8.2 0 01-4.18-1.14l-.3-.18-3.11.82.83-3.03-.2-.31a8.2 8.2 0 01-1.26-4.4 8.22 8.22 0 018.22-8.22 8.22 8.22 0 018.22 8.22 8.22 8.22 0 01-8.22 8.24zm4.51-6.16c-.25-.12-1.48-.73-1.71-.81-.23-.08-.4-.12-.57.12-.17.25-.65.81-.8.97-.15.17-.3.19-.55.06-.25-.12-1.05-.39-2-.1-.74-.68-1.23-1.52-1.38-1.77-.15-.25-.02-.39.11-.52.11-.11.25-.3.37-.44.12-.15.16-.25.25-.42.08-.17.04-.31-.02-.44-.06-.12-.57-1.38-.78-1.89-.2-.49-.41-.42-.57-.43h-.49c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.23.9 2.43 1.02 2.6.13.17 1.77 2.7 4.29 3.79.6.26 1.07.41 1.44.52.61.19 1.17.16 1.61.1.49-.07 1.48-.6 1.69-1.19.21-.59.21-1.1.15-1.2-.06-.1-.23-.16-.48-.28z"/>
                        </svg>

                        Balas via WhatsApp
                    </a>
                @else
                    <span class="rounded-lg bg-gray-100 px-4 py-2.5 text-sm font-medium text-gray-400">
                        Nomor WhatsApp tidak tersedia
                    </span>
                @endif

            </div>

            <div class="mt-5 rounded-lg bg-gray-50 p-5">
                <p class="whitespace-pre-line break-words text-sm leading-7 text-gray-700">{{ $contactMessage->message }}</p>
            </div>

        </div>

        {{-- AKSI --}}
        <div class="flex flex-wrap justify-between gap-3">

            <a
                href="{{ route('admin.contact-messages.index') }}"
                class="rounded-lg border border-gray-300 px-5 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-50"
            >
                Kembali
            </a>

            <form
                action="{{ route('admin.contact-messages.destroy', $contactMessage) }}"
                method="POST"
                onsubmit="return confirm('Apakah kamu yakin ingin menghapus pesan ini?')"
            >
                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="rounded-lg bg-red-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-red-700"
                >
                    Hapus Pesan
                </button>
            </form>

        </div>

    </div>
@endsection
