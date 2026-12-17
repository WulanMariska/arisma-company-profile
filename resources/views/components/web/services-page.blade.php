
{{-- Props: hero, services --}}
@props([
    'hero' => [],
    'services' => [],
])

{{-- 1. HERO LAYANAN DAN PRODUK --}}
<section
    class="relative isolate min-h-[620px] overflow-hidden bg-brand-navy font-brand sm:min-h-[680px] lg:min-h-[min(760px,100svh)]"
>
    <img
        src="{{ $hero['image'] ?? '' }}"
        alt="Produk dan layanan PT. Arisma Smart Solution"
        fetchpriority="high"
        decoding="async"
        class="absolute inset-0 -z-20 h-full w-full object-cover object-center"
    >

    {{-- Overlay: navy pekat di kiri, habis di ~55% lebar --}}
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-brand-navy/95 from-0% via-brand-navy/60 via-30% to-transparent to-55%"></div>

    <div class="absolute inset-x-0 top-0 -z-10 h-32 bg-gradient-to-b from-brand-navy/40 to-transparent"></div>

    <div class="relative z-10 mx-auto flex min-h-[620px] max-w-7xl items-center px-5 pb-20 pt-28 sm:min-h-[680px] sm:px-8 lg:min-h-[min(760px,100svh)] lg:px-12">
        <div class="max-w-[550px] text-white">

            <span class="inline-flex items-center gap-2 rounded-full border border-brand-gold bg-brand-navy/40 px-4 py-2 text-xs font-semibold text-brand-gold backdrop-blur-sm">
                <span class="h-1.5 w-1.5 rounded-full bg-brand-gold"></span>
                {{ count($services) }} BIDANG USAHA TERDAFTAR
            </span>

           <x-web.hero-title
            :title="$hero['title'] ?? 'Produk & Layanan Kami'"
            :size="$hero['titleSize'] ?? 48"
            :alignment="$hero['titleAlignment'] ?? 'left'"
            :first-color="$hero['titleColor'] ?? '#FFFFFF'"
            :second-color="$hero['titleAccentColor'] ?? '#18366F'"
            :segments="$hero['titleColorSegments'] ?? []"
            class="mt-6 text-4xl tracking-tight sm:text-5xl lg:text-hero"
        />

            <p class="mt-5 max-w-lg text-sm leading-relaxed text-white/90 sm:text-base">
                {{ $hero['description'] ?? '' }}
            </p>

          
            <div class="mt-8 flex flex-wrap items-center gap-4">
                {{-- Tombol Pertama --}}
                <a
                    href="{{ $hero['url'] ?? '#bidang-usaha' }}"
                    class="inline-flex items-center gap-2 rounded-full bg-brand-gold px-6 py-3 text-sm font-bold text-brand-navy shadow-lg transition hover:brightness-110"
                >
                    {{ $hero['button'] ?? 'Lihat Semua Bidang' }}
                    <span aria-hidden="true">↓</span>
                </a>

                {{-- Tombol Kedua --}}
                <a
                    href="{{ $hero['secondUrl'] ?? '/kontak' }}"
                    class="inline-flex items-center gap-2 rounded-full border border-white/40 bg-brand-navy/50 px-6 py-3 text-sm font-semibold text-white backdrop-blur-sm transition hover:bg-white/20"
                >
                    {{ $hero['secondButton'] ?? 'Hubungi Kami' }}
                </a>
            </div>

        </div>
    </div>
</section>

{{-- 2. DAFTAR BIDANG USAHA --}}
<section
    id="bidang-usaha"
    class="bg-[#F1F3F9] px-4 py-10 font-brand sm:px-6 sm:py-14 lg:px-8"
>
    <div
        class="mx-auto max-w-6xl"
        x-data="{ activeFilter: 'all' }"
    >
        <div class="mb-8 flex flex-col justify-between gap-5 sm:flex-row sm:items-end">

            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-[#C5A514] sm:text-sm">
                    BIDANG USAHA
                </span>

                <h2 class="mt-2 text-xl font-extrabold text-brand-navy sm:text-2xl lg:text-3xl">
                    Pilih bidang yang Anda butuhkan
                </h2>
            </div>

            {{-- Filter kategori --}}
            <div class="flex flex-wrap gap-2.5">
                <button
                    type="button"
                    @click="activeFilter = 'all'"
                    :class="activeFilter === 'all'
                        ? 'bg-brand-navy text-white'
                        : 'bg-white text-brand-navy hover:bg-gray-100'"
                    class="rounded-full border border-gray-200 px-4 py-2 text-xs font-bold transition"
                >
                    Semua ({{ count($services) }})
                </button>

                <button
                    type="button"
                    @click="activeFilter = 'product'"
                    :class="activeFilter === 'product'
                        ? 'bg-brand-navy text-white'
                        : 'bg-white text-brand-navy hover:bg-gray-100'"
                    class="rounded-full border border-gray-200 px-4 py-2 text-xs font-bold transition"
                >
                    Produk
                </button>

                <button
                    type="button"
                    @click="activeFilter = 'service'"
                    :class="activeFilter === 'service'
                        ? 'bg-brand-navy text-white'
                        : 'bg-white text-brand-navy hover:bg-gray-100'"
                    class="rounded-full border border-gray-200 px-4 py-2 text-xs font-bold transition"
                >
                    Jasa
                </button>
            </div>
        </div>

        {{-- Grid kartu --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

            @foreach ($services as $service)
                <article
                    x-show="activeFilter === 'all' || activeFilter === '{{ $service['type'] }}'"
                    x-transition
                    class="flex h-full flex-col overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg"
                >
                    <div class="aspect-[16/10] overflow-hidden bg-gray-100">
                        <img
                            src="{{ $service['image'] ?? '' }}"
                            alt="{{ $service['title'] }}"
                            loading="lazy"
                            decoding="async"
                            class="h-full w-full object-cover transition duration-500 hover:scale-105"
                        >
                    </div>

                    <div class="flex flex-1 flex-col p-4">

                        <div class="flex items-start justify-between gap-2">
                            <h3 class="text-sm font-extrabold leading-snug text-brand-navy">
                                {{ $service['title'] }}
                            </h3>

                            <span
                                class="shrink-0 rounded-md px-2 py-0.5 text-[10px] font-bold
                                {{ $service['type'] === 'product'
                                    ? 'bg-green-100 text-green-700'
                                    : 'bg-amber-100 text-amber-800' }}"
                            >
                                {{ $service['type'] === 'product' ? 'Produk' : 'Jasa' }}
                            </span>
                        </div>

                        <p class="mt-2 line-clamp-3 flex-1 text-xs leading-relaxed text-gray-500">
                            {{ $service['description'] }}
                        </p>
                    </div>

                    <a
                        href="{{ url('/layanan/' . $service['slug']) }}"
                        class="group bg-[#142B52] px-4 py-2.5 text-center transition hover:bg-brand-navy"
                    >
                        <span class="text-xs font-extrabold text-brand-gold transition group-hover:text-white">
                            Lihat Detail →
                        </span>
                    </a>
                </article>
            @endforeach

        </div>
    </div>
</section>
