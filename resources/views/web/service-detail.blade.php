
@extends('layouts.web')

@section('title', ($service['title'] ?? 'Detail Produk dan Layanan') . ' | PT. Arisma Smart Solution')

@section('content')

{{-- 1. HERO DETAIL PRODUK DAN LAYANAN --}}
<section class="relative isolate flex min-h-[620px] overflow-hidden bg-brand-navy font-brand sm:min-h-[680px] lg:min-h-[min(760px,100svh)]">

    <img
        src="{{ $service['image'] ?? '' }}"
        alt="{{ $service['title'] ?? 'Produk dan layanan' }}"
        fetchpriority="high"
        decoding="async"
        class="absolute inset-0 -z-20 h-full w-full object-cover object-center"
    >

    {{-- Overlay gradasi gold --}}
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#E9BD43] via-[#E9BD43]/90 via-35% to-transparent to-[75%]"></div>

    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-transparent via-black/10 to-black/30"></div>

    <div class="relative z-10 mx-auto flex w-full max-w-7xl items-center px-5 pb-20 pt-32 sm:px-8 lg:px-12">

        <div class="max-w-[520px] text-white">

            <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-navy">
                {{ ($service['type'] ?? 'service') === 'product' ? 'PRODUK KAMI' : 'LAYANAN KAMI' }}
            </span>

            {{-- Hero Title dengan pengaturan warna kata dari CMS --}}
            <x-web.hero-title
                :title="$service['title'] ?? ''"
                :size="$detailContent['hero_title_size'] ?? 48"
                :alignment="$detailContent['hero_title_alignment'] ?? 'left'"
                :first-color="$detailContent['hero_title_color'] ?? '#FFFFFF'"
                :second-color="$detailContent['hero_title_accent_color'] ?? '#18366F'"
                :segments="$detailContent['hero_title_color_segments'] ?? []"
                class="mt-4"
            />

            <p class="mt-5 max-w-md text-sm leading-relaxed text-white sm:text-base">
                {{ $service['description'] ?? '' }}
            </p>

            <a
                href="{{ route('services') }}"
                class="mt-8 inline-flex items-center gap-2 rounded-lg bg-[#34258C] px-5 py-3 text-xs font-bold text-white shadow-lg transition hover:bg-brand-navy"
            >
                <span aria-hidden="true">←</span>
                Kembali ke Layanan
            </a>

        </div>
    </div>
</section>


{{-- 2. KONTEN DETAIL --}}
<section class="bg-[#F1F3F9] px-4 py-12 font-brand sm:px-6 sm:py-16 lg:px-8">

    <div class="mx-auto grid max-w-7xl grid-cols-1 items-start gap-6 lg:grid-cols-3">

        {{-- KOLOM KIRI --}}
        <div class="space-y-6 lg:col-span-2">

            {{-- Deskripsi dan komitmen --}}
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

                <div class="flex items-center gap-3">
                    <span class="text-2xl" aria-hidden="true">💻</span>

                    <div>
                        <h2 class="text-lg font-extrabold text-gray-900">
                            {{ $detailContent['content_title'] ?? 'Deskripsi Layanan' }}
                        </h2>

                        <p class="text-xs text-gray-500">
                            PT. Arisma Smart Solution
                        </p>
                    </div>
                </div>

                <p class="mt-5 text-justify text-sm leading-relaxed text-gray-600">
                    {{ $detailContent['content_description'] ?? '' }}
                </p>

                {{-- Komitmen --}}
                <div class="mt-8 rounded-xl border border-gray-200 bg-[#EEF1F1] p-5 sm:p-6">

                    <h3 class="text-base font-extrabold text-gray-900">
                        {{ $detailContent['commitment_title'] ?? 'Komitmen Kualitas & Pengadaan' }}
                    </h3>

                    <p class="mt-3 text-xs leading-relaxed text-gray-600">
                        {{ $detailContent['commitment_description'] ?? '' }}
                    </p>

                </div>
            </div>


            {{-- Cakupan pengadaan --}}
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

                <div class="flex items-center gap-3">
                    <span class="text-2xl" aria-hidden="true">📦</span>

                    <div>
                        <h2 class="text-lg font-extrabold text-brand-navy">
                            {{ $detailContent['coverage_title'] ?? 'Cakupan Pengadaan & Pasokan' }}
                        </h2>

                        <p class="text-xs text-gray-500">
                            {{ $detailContent['coverage_description'] ?? '' }}
                        </p>
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-2">

                    @foreach ($detailItems as $item)
                        <div class="flex items-start gap-3 rounded-lg border border-gray-200 bg-[#F1F3F3] p-3 transition duration-300 hover:-translate-y-1 hover:border-brand-gold hover:bg-white hover:shadow-md">

                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full border border-brand-gold text-xs font-bold text-[#E5AD00]">
                                ✓
                            </span>

                            <p class="text-xs leading-relaxed text-gray-700">
                                {{ $item['description'] ?? $item['title'] }}
                            </p>
                        </div>
                    @endforeach

                </div>
            </div>

        </div>


        {{-- KOLOM KANAN / SIDEBAR --}}
        <aside class="space-y-6">

            {{-- Card Permintaan Harga dari CMS Global --}}
            <div class="rounded-xl bg-[#15366F] p-6 text-white shadow-md sm:p-7">

                <span class="text-[10px] font-extrabold uppercase tracking-wide text-brand-gold">
                    {{ $priceRequest['label'] ?? 'PERMINTAAN HARGA' }}
                </span>

                <h2 class="mt-5 text-base font-extrabold">
                    {{ $priceRequest['title'] ?? 'Butuh Penawaran untuk Layanan Ini?' }}
                </h2>

                <p class="mt-3 text-xs leading-relaxed text-white/70">
                    {{ $priceRequest['description'] ?? '' }}
                </p>

                <a
                    href="{{ $priceRequest['primary_button_link'] ?? route('contact') }}"
                    class="mt-6 flex items-center justify-center gap-2 rounded-lg bg-[#F5C400] px-4 py-3 text-sm font-extrabold text-brand-navy transition hover:bg-yellow-300"
                >
                    <span class="text-lg" aria-hidden="true">☏</span>
                    {{ $priceRequest['primary_button_text'] ?? 'Hubungi Kami' }}
                </a>

                <a
                    href="{{ $priceRequest['secondary_button_link'] ?? route('contact') }}"
                    class="mt-4 flex items-center justify-center rounded-lg border border-brand-gold/50 px-4 py-3 text-xs font-bold text-brand-gold transition hover:bg-white/10"
                >
                    {{ $priceRequest['secondary_button_text'] ?? 'Isi Formulir Kontak' }}
                </a>

            </div>


            {{-- Layanan lainnya --}}
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

                <span class="text-[10px] font-extrabold uppercase tracking-wide text-brand-gold">
                    TEMUKAN LAYANAN LAINNYA
                </span>

                <p class="mt-4 text-sm leading-relaxed text-gray-700">
                    Dari perangkat IT hingga konsultasi bisnis, semua ada di satu tempat.
                </p>

                <a
                    href="{{ route('services') }}"
                    class="mt-5 flex items-center justify-center gap-2 rounded-lg bg-gradient-to-r from-[#E8BC46] to-[#F5C400] px-4 py-3 text-xs font-extrabold text-brand-navy transition hover:brightness-105"
                >
                    Lihat Semua Layanan
                    <span aria-hidden="true">→</span>
                </a>

            </div>

        </aside>

    </div>
</section>

@endsection
