
{{-- Props: gallery (daftar gambar, judul, dan deskripsi galeri) --}}
@props([
    'gallery' => [],
])

<section
    class="overflow-hidden bg-white px-5 py-14 font-brand sm:px-8 sm:py-16 lg:px-12 lg:py-20"
    x-data="galleryPreview(@js($gallery))"
>
    <div class="mx-auto max-w-7xl">

        <div class="text-center">
            <span class="text-sm font-bold tracking-wide text-brand-gold">
                GALERI LAYANAN
            </span>

            <h2 class="mt-2 text-2xl font-bold text-brand-navy sm:text-3xl">
                Sekilas dunia kerja ASS
            </h2>
        </div>

        <div class="mt-5 flex justify-center">
            <a
                href="{{ url('/galeri') }}"
                class="inline-flex items-center gap-2 text-sm font-semibold text-brand-navy transition hover:text-brand-gold"
            >
                Lihat Selengkapnya
                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-brand-gold text-brand-navy">
                    →
                </span>
            </a>
        </div>

        {{-- MODE AWAL: GALERI PERSPEKTIF --}}
        <div
            x-show="activeIndex === null"
            x-transition.opacity.duration.300ms
            class="mt-7 overflow-x-auto overflow-y-hidden pb-4"
        >
            <div class="mx-auto flex min-w-[760px] items-center justify-center px-2 py-3 sm:min-w-0">

                <template x-for="(item, index) in items" :key="item.image">
                    <button
                        type="button"
                        class="relative -ml-2 flex w-[13%] shrink-0 flex-col items-center transition-all duration-500 first:ml-0 focus-visible:outline-2 focus-visible:outline-brand-gold"
                        :style="getOverviewStyle(index)"
                        :aria-label="`Lihat detail ${item.title}`"
                        @click="select(index)"
                    >
                        <img
                            :src="item.image"
                            :alt="item.title"
                            class="aspect-[4/5] w-full rounded-xl object-cover shadow-lg"
                            loading="lazy"
                        >

                        <span class="mt-3 flex h-7 items-center justify-center text-brand-gold" aria-hidden="true">
                            <svg
                                viewBox="0 0 24 24"
                                class="h-6 w-6"
                                :class="{
                                    'h-4 w-4': index === 0,
                                    'h-5 w-5': index === 1,
                                    'h-5 w-5': index === 2
                                }"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.7"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <g x-show="index === 0">
                                    <rect x="6" y="2" width="12" height="20" rx="2"/>
                                    <path d="M10 19h4"/>
                                </g>

                                <g x-show="index === 1">
                                    <rect x="3" y="3" width="18" height="14" rx="1"/>
                                    <path d="M12 17v4m-4 0h8"/>
                                </g>

                                <g x-show="index === 2">
                                    <path d="M3 10h3m12 0h3M6 7v6m12-6v6M9 8v4m6-4v4M6 10h12"/>
                                </g>

                                <g x-show="index === 3">
                                    <path d="m12 3 9 5-9 5-9-5 9-5Z"/>
                                    <path d="m3 12 9 5 9-5M3 16l9 5 9-5"/>
                                </g>

                                <g x-show="index === 4">
                                    <path d="M4 21V12h4v9M10 21V7h4v14M16 21V3h4v18"/>
                                    <path d="M2 21h20"/>
                                </g>

                                <g x-show="index === 5">
                                    <path d="M6 2h8l5 5v15H6z"/>
                                    <path d="M14 2v6h5M9 13h7m-7 4h7"/>
                                </g>

                                <g x-show="index === 6">
                                    <ellipse cx="9" cy="6" rx="6" ry="3"/>
                                    <path d="M3 6v5c0 1.7 2.7 3 6 3 1 0 2-.1 3-.4M3 11v5c0 1.7 2.7 3 6 3"/>
                                    <ellipse cx="17" cy="14" rx="4" ry="2"/>
                                    <path d="M13 14v5c0 1.7 1.8 3 4 3s4-1.3 4-3v-5"/>
                                </g>

                                <g x-show="index === 7">
                                    <path d="M12 3 14 8l5 2-5 3-2 6-2-6-5-3 5-2 2-5Z"/>
                                    <path d="M9 20h6"/>
                                </g>
                            </svg>
                        </span>

                        <span
                            class="mt-1 text-center text-[10px] font-semibold leading-tight text-brand-navy sm:text-xs"
                            x-text="item.title"
                        ></span>
                    </button>
                </template>

            </div>
        </div>

        {{-- MODE DETAIL: CAROUSEL 3D --}}
        <div
            x-show="activeIndex !== null"
            x-cloak
            x-transition.opacity.duration.300ms
            class="mt-8"
        >
            <div
                class="relative mx-auto h-[280px] w-full max-w-7xl overflow-visible sm:h-[360px] lg:h-[430px]"
                style="perspective: 1400px; transform-style: preserve-3d;"
            >
                <template x-for="(item, index) in items" :key="item.image">
                    <figure
                        class="absolute top-1/2 overflow-hidden rounded-2xl shadow-xl transition-all duration-500 ease-in-out"
                        :style="getDetailStyle(index)"
                        :class="getDetailPosition(index) === 0 ? 'cursor-default' : 'cursor-pointer'"
                        @click="getDetailPosition(index) !== 0 && select(index)"
                    >
                        <img
                            :src="item.image"
                            :alt="item.title"
                            class="h-full w-full object-cover"
                            loading="lazy"
                        >

                        <figcaption
                            x-show="getDetailPosition(index) === 0"
                            x-transition.opacity.duration.500ms
                            class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/85 via-black/40 to-transparent p-4 text-white sm:p-6"
                        >
                            <h3
                                class="text-lg font-semibold sm:text-xl"
                                x-text="item.title"
                            ></h3>

                            <p
                                x-show="item.description"
                                class="mt-2 text-sm leading-relaxed text-white/85"
                                x-text="item.description"
                            ></p>
                        </figcaption>
                    </figure>
                </template>
            </div>

            {{-- Kontrol: panah + kembali, di bawah carousel --}}
            <div class="mt-5 flex items-center justify-center gap-3">
                <button
                    type="button"
                    aria-label="Gambar sebelumnya"
                    class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-navy text-white shadow-lg transition hover:bg-brand-gold hover:text-brand-navy"
                    @click="previous()"
                >
                    ←
                </button>

                <button
                    type="button"
                    class="inline-flex items-center gap-2 rounded-full border border-brand-navy px-5 py-2 text-sm font-semibold text-brand-navy transition hover:bg-brand-navy hover:text-white"
                    @click="backToGallery()"
                >
                    <span aria-hidden="true">←</span>
                    Kembali ke Galeri
                </button>

                <button
                    type="button"
                    aria-label="Gambar berikutnya"
                    class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-navy text-white shadow-lg transition hover:bg-brand-gold hover:text-brand-navy"
                    @click="next()"
                >
                    →
                </button>
            </div>
        </div>

    </div>
</section>
