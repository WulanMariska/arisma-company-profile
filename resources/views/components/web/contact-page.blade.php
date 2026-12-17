
{{-- Props: hero, contactCards, contactProcess, formSettings, formServices --}}
@props([
    'hero' => [],
    'contactCards' => [],
    'contactProcess' => [],
    'formSettings' => null,
    'formServices' => [],
])

@php
    $heroTitle = $hero['title'] ?? 'Mari Bicara, Kami Siap Membantu';
    $heroTitleSize = $hero['title_size'] ?? 48;
    $heroTitleAlignment = $hero['title_alignment'] ?? 'left';
    $heroTitleColor = $hero['title_color'] ?? '#FFFFFF';
    $heroTitleAccentColor = $hero['title_accent_color'] ?? '#F5BD3D';
    $heroTitleSegments = $hero['title_color_segments'] ?? [];

    if (is_string($heroTitleSegments)) {
        $heroTitleSegments = json_decode($heroTitleSegments, true) ?? [];
    }

    $heroTitleSegments = is_array($heroTitleSegments)
        ? $heroTitleSegments
        : [];

    $heroTitleLength = mb_strlen($heroTitle);
    $heroTitleParts = [];
    $currentPosition = 0;

    foreach ($heroTitleSegments as $segment) {
        $start = (int) ($segment['start'] ?? 0);
        $end = (int) ($segment['end'] ?? 0);
        $color = $segment['color'] ?? null;

        if (
            ! in_array($color, ['first', 'second'], true) ||
            $start < 0 ||
            $end <= $start ||
            $start >= $heroTitleLength
        ) {
            continue;
        }

        $start = min($start, $heroTitleLength);
        $end = min($end, $heroTitleLength);

        if ($start < $currentPosition) {
            continue;
        }

        if ($start > $currentPosition) {
            $heroTitleParts[] = [
                'text' => mb_substr(
                    $heroTitle,
                    $currentPosition,
                    $start - $currentPosition
                ),
                'color' => 'first',
            ];
        }

        $heroTitleParts[] = [
            'text' => mb_substr(
                $heroTitle,
                $start,
                $end - $start
            ),
            'color' => $color,
        ];

        $currentPosition = $end;
    }

    if ($currentPosition < $heroTitleLength) {
        $heroTitleParts[] = [
            'text' => mb_substr($heroTitle, $currentPosition),
            'color' => 'first',
        ];
    }

    if (empty($heroTitleParts) && $heroTitle !== '') {
        $heroTitleParts[] = [
            'text' => $heroTitle,
            'color' => 'first',
        ];
    }

    $heroAlignmentClasses = [
        'left' => 'text-left',
        'center' => 'text-center',
        'right' => 'text-right',
        'justify' => 'text-justify',
    ];

    $heroAlignmentClass = $heroAlignmentClasses[$heroTitleAlignment]
        ?? 'text-left';
@endphp

{{-- WRAPPER HERO + KARTU --}}
<div class="bg-[#EDF0F6] font-brand">

    {{-- 1. HERO KONTAK --}}
    <section class="relative isolate min-h-[620px] overflow-hidden bg-brand-navy sm:min-h-[680px] lg:min-h-[min(760px,100svh)]">

        {{-- Background Hero --}}
        @if (!empty($hero['image']))
            <img
                src="{{ asset($hero['image']) }}"
                alt="Tim layanan pelanggan PT. Arisma Smart Solution"
                fetchpriority="high"
                decoding="async"
                class="absolute inset-0 -z-20 h-full w-full object-cover object-center"
            >
        @endif

        {{-- Gradasi Navy --}}
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#0B1A44]/95 via-[#0B1A44]/65 to-transparent"></div>

        <div class="absolute inset-x-0 top-0 -z-10 h-32 bg-gradient-to-b from-[#0B1A44]/40 to-transparent"></div>

        {{-- Konten Hero --}}
        <div class="relative z-10 mx-auto flex min-h-[570px] max-w-7xl items-center px-5 pb-24 pt-28 sm:min-h-[570px] sm:px-8 lg:min-h-[640px] lg:px-12">

            <div class="w-full max-w-xl text-white">

                <div class="{{ $heroAlignmentClass }}">

                    <span class="inline-flex rounded-full border border-brand-gold px-4 py-2 text-sm font-bold text-brand-gold sm:text-base">
                        KONTAK
                    </span>

                    {{-- Judul Hero dari CMS --}}
                    <h1
                        class="mt-7 font-extrabold leading-tight"
                        style="
                            font-size: clamp(
                                32px,
                                {{ $heroTitleSize }}px,
                                {{ $heroTitleSize }}px
                            );
                            color: {{ $heroTitleColor }};
                            text-align: {{ $heroTitleAlignment }};
                        "
                    >
                        @foreach ($heroTitleParts as $part)
                            <span
                                style="color: {{ $part['color'] === 'second' ? $heroTitleAccentColor : $heroTitleColor }};"
                            >{{ $part['text'] }}</span>
                        @endforeach
                    </h1>

                    {{-- Deskripsi Hero --}}
                    <p class="mt-5 max-w-lg text-base leading-relaxed text-white/95 sm:text-lg {{ $heroAlignmentClass }}">
                        {{ $hero['description'] ?? '' }}
                    </p>

                </div>

            </div>
        </div>
    </section>

    {{-- 2. KARTU KONTAK --}}
    <div class="relative z-20 mx-auto -mt-20 grid max-w-6xl grid-cols-1 items-start gap-4 px-5 pb-12 sm:-mt-24 sm:grid-cols-3 sm:gap-5 sm:px-8 sm:pb-14 lg:px-12">

        @foreach ($contactCards as $card)
            <a
                href="{{ $card['type'] === 'whatsapp'
                    ? 'https://wa.me/' . preg_replace('/\D/', '', $card['number'])
                    : ($card['type'] === 'phone'
                        ? 'tel:' . preg_replace('/\D/', '', $card['number'])
                        : $card['url']) }}"
                target="{{ $card['type'] === 'office' ? '_blank' : '_self' }}"
                rel="{{ $card['type'] === 'office' ? 'noopener noreferrer' : '' }}"
                class="flex h-[220px] flex-col self-start overflow-hidden rounded-2xl p-5 shadow-md transition duration-200 hover:-translate-y-1 sm:h-[220px] sm:p-6 {{ ($card['type'] ?? '') === 'whatsapp' ? 'bg-[#F5BD3D] text-brand-navy' : 'bg-white text-brand-navy' }}"
            >

                {{-- Ikon Kartu --}}
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-black/5 text-brand-navy">

                    @if (($card['type'] ?? '') === 'whatsapp')
                        <svg
                            class="h-6 w-6"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path d="M21 11.5a8.4 8.4 0 0 1-12.5 7.3L3 20l1.2-5.2A8.4 8.4 0 1 1 21 11.5Z"/>
                            <path d="M8.5 9.5c.5 2 2 3.5 4 4l1-1 2 1c-.5 1.5-1.5 2-3 1.5-3-1-5-3-6-6-.5-1.5 0-2.5 1.5-3l1 2-1 1.5Z"/>
                        </svg>

                    @elseif (($card['type'] ?? '') === 'phone')
                        <svg
                            class="h-6 w-6"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.4 19.4 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7l.4 2.8a2 2 0 0 1-.6 1.7L7.5 9.6a16 16 0 0 0 6 6l1.4-1.4a2 2 0 0 1 1.7-.6l2.8.4a2 2 0 0 1 1.6 1.9Z"/>
                        </svg>

                    @else
                        <svg
                            class="h-6 w-6"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
                            <circle cx="12" cy="10" r="2.5"/>
                        </svg>
                    @endif

                </span>

                {{-- Nama Kategori --}}
                <span class="mt-3 text-xs font-bold uppercase tracking-wider text-[#A87913]">
                    {{ $card['title'] }}
                </span>

                {{-- Nomor atau Alamat --}}
                <span class="mt-2 line-clamp-3 text-sm font-bold leading-relaxed sm:text-base">
                    {{ $card['number'] }}
                </span>

                {{-- Link Kartu --}}
                <span class="mt-auto pt-4 text-xs font-semibold">
                    {{ $card['description'] }} →
                </span>

            </a>
        @endforeach

    </div>
</div>

{{-- 3. ALUR PESAN DAN PETA LOKASI --}}
<section class="bg-gradient-to-b from-[#4965C8] to-[#172B65] px-5 py-12 font-brand sm:px-8 lg:px-12">

    <div class="mx-auto grid max-w-7xl grid-cols-1 items-stretch gap-5 lg:grid-cols-2">

        {{-- Alur Setelah Mengirim Pesan --}}
        <div class="rounded-[28px] bg-[#10245D] p-6 text-white sm:p-8">

            <span class="text-xs font-bold uppercase tracking-wider text-brand-gold">
                SETELAH ANDA MENGIRIM PESAN
            </span>

            <div class="mt-6 space-y-5">

                @foreach ($contactProcess as $process)
                    <div class="flex items-start gap-3">

                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-gold text-sm font-extrabold text-brand-navy">
                            {{ $loop->iteration }}
                        </span>

                        <div>
                            <h3 class="text-sm font-bold">
                                {{ $process['title'] }}
                            </h3>

                            <p class="mt-1 text-xs leading-relaxed text-white/75">
                                {{ $process['description'] }}
                            </p>
                        </div>

                    </div>
                @endforeach

            </div>
        </div>

        {{-- Peta Lokasi --}}
        @php
            $officeCard = collect($contactCards)->firstWhere('type', 'office');
        @endphp

        <a
            href="{{ $officeCard['url'] ?? '#' }}"
            target="_blank"
            rel="noopener noreferrer"
            class="flex min-h-[260px] flex-col items-center justify-center overflow-hidden rounded-[28px] bg-[#E8ECF8] p-5 text-center text-brand-navy transition hover:bg-white"
        >

            <svg
                class="h-8 w-8"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.5"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >
                <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
                <circle cx="12" cy="10" r="2.5"/>
            </svg>

            <span class="mt-3 text-xs font-bold uppercase tracking-wider">
                PETA LOKASI (GOOGLE MAPS)
            </span>

            <span class="mt-2 text-xs text-gray-600">
                {{ $officeCard['number'] ?? 'Alamat kantor belum tersedia' }}
            </span>

            <span class="mt-4 text-xs font-semibold text-brand-navy">
                Lihat Lokasi →
            </span>

        </a>

    </div>
</section>

{{-- 4. FORMULIR PESAN --}}
<section class="bg-[#EDF0F6] px-5 py-12 font-brand sm:px-8 lg:px-12 lg:py-16">

    <div class="mx-auto max-w-5xl rounded-2xl bg-white p-6 shadow-sm sm:p-9 lg:p-12">

        {{-- Judul Formulir --}}
        <h2 class="text-xl font-extrabold text-brand-navy sm:text-2xl">
            {{ $formSettings->form_title ?? 'Kirim Pesan' }}
        </h2>

        {{-- Deskripsi Formulir --}}
        <p class="mt-2 text-sm text-gray-600">
            {{ $formSettings->form_description ?? 'Isi formulir di bawah, kami akan segera menghubungi Anda.' }}
        </p>

        {{-- NOTIFIKASI --}}
        @if (session('success'))
            <div class="mt-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mt-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        <form
            action="{{ route('contact.messages.store') }}"
            method="POST"
            class="mt-7 space-y-5"
        >
            @csrf

            {{-- Nama Lengkap --}}
            <div>
                <label for="contact-name" class="mb-2 block text-sm font-semibold text-gray-900">
                    {{ $formSettings->name_label ?? 'Nama lengkap' }}
                </label>

                <input
                    id="contact-name"
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
                    placeholder="{{ $formSettings->name_placeholder ?? 'Nama Anda' }}"
                    required
                    maxlength="255"
                    class="w-full rounded-lg border border-gray-200 bg-[#F7F8FC] px-4 py-3 text-sm outline-none transition focus:border-brand-gold"
                >

                @error('name')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div>
                <label for="contact-email" class="mb-2 block text-sm font-semibold text-gray-900">
                    {{ $formSettings->email_label ?? 'Email' }}
                </label>

                <input
                    id="contact-email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    placeholder="{{ $formSettings->email_placeholder ?? 'nama@email.com' }}"
                    required
                    maxlength="255"
                    class="w-full rounded-lg border border-gray-200 bg-[#F7F8FC] px-4 py-3 text-sm outline-none transition focus:border-brand-gold"
                >

                @error('email')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Nomor WhatsApp --}}
            <div>
                <label for="contact-whatsapp" class="mb-2 block text-sm font-semibold text-gray-900">
                    {{ $formSettings->whatsapp_label ?? 'Nomor WhatsApp' }}
                </label>

                <input
                    id="contact-whatsapp"
                    name="whatsapp"
                    type="tel"
                    value="{{ old('whatsapp') }}"
                    placeholder="{{ $formSettings->whatsapp_placeholder ?? 'Nomor WhatsApp Anda' }}"
                    required
                    maxlength="30"
                    class="w-full rounded-lg border border-gray-200 bg-[#F7F8FC] px-4 py-3 text-sm outline-none transition focus:border-brand-gold"
                >

                @error('whatsapp')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Bidang Layanan --}}
            <div>
                <label for="contact-service" class="mb-2 block text-sm font-semibold text-gray-900">
                    {{ $formSettings->service_label ?? 'Bidang layanan' }}
                </label>

                <select
                    id="contact-service"
                    name="service"
                    required
                    class="w-full rounded-lg border border-gray-200 bg-[#F7F8FC] px-4 py-3 text-sm outline-none transition focus:border-brand-gold"
                >
                    <option value="">
                        {{ $formSettings->service_placeholder ?? 'Pilih bidang layanan' }}
                    </option>

                    @foreach ($formServices as $formService)
                        <option
                            value="{{ $formService->name }}"
                            @selected(old('service') === $formService->name)
                        >
                            {{ $formService->name }}
                        </option>
                    @endforeach
                </select>

                @error('service')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Pesan --}}
            <div>
                <label for="contact-message" class="mb-2 block text-sm font-semibold text-gray-900">
                    {{ $formSettings->message_label ?? 'Pesan' }}
                </label>

                <textarea
                    id="contact-message"
                    name="message"
                    rows="5"
                    placeholder="{{ $formSettings->message_placeholder ?? 'Jelaskan kebutuhan dan spesifikasi yang Anda perlukan' }}"
                    required
                    maxlength="5000"
                    class="w-full resize-y rounded-lg border border-gray-200 bg-[#F7F8FC] px-4 py-3 text-sm outline-none transition focus:border-brand-gold"
                >{{ old('message') }}</textarea>

                @error('message')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol Kirim --}}
            <button
                type="submit"
                class="w-full rounded-xl bg-[#F5D313] px-6 py-4 text-sm font-bold text-black transition hover:bg-brand-gold focus:outline-none focus:ring-2 focus:ring-brand-gold focus:ring-offset-2"
            >
                {{ $formSettings->submit_button_text ?? 'Kirim Pesan' }} →
            </button>

        </form>

    </div>
</section>
