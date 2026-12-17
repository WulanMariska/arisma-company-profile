
{{-- Props: footer (data identitas, navigasi, kategori, dan kontak perusahaan) --}}
@props([
    'footer' => [],
])

<footer {{ $attributes->merge(['class' => 'bg-[#0B1B3A] font-brand text-white']) }}>
    <div class="mx-auto max-w-7xl px-5 py-8 sm:px-8 sm:py-10 lg:px-10">

        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-[1.2fr_0.55fr_1.7fr_1.2fr] lg:gap-7">

            {{-- Kolom 1: Identitas perusahaan --}}
            <div class="min-w-0">
                <div class="flex items-center gap-3">
                    <img
                        src="{{ asset($footer['brand']['logo']) }}"
                        alt="Logo PT. Arisma Smart Solution"
                        class="h-10 w-auto shrink-0 object-contain"
                    >

                    <h2 class="text-[11px] font-bold leading-tight">
                        PT. ARISMA
                        <span class="block text-brand-gold">SMART SOLUTION</span>
                    </h2>
                </div>

                <p class="mt-4 max-w-[230px] text-xs leading-relaxed text-white/85">
                    {{ $footer['brand']['description'] }}
                </p>
            </div>

            {{-- Kolom 2: Quick Link --}}
            <div class="min-w-0">
                <h3 class="mb-5 text-xs font-bold text-white">
                    Quick Link
                </h3>

                <ul class="space-y-2">
                    @foreach ($footer['quickLinks'] as $link)
                        <li>
                            <a
                                href="{{ url($link['url']) }}"
                                class="text-xs text-white/80 transition-colors duration-200 hover:text-brand-gold focus-visible:text-brand-gold focus-visible:outline-none"
                            >
                                {{ $link['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Kolom 3: Kategori Produk dan Layanan --}}
            <div class="min-w-0">
                <h3 class="mb-5 text-xs font-bold text-white">
                    Kategori Produk ASS
                </h3>

                <ul class="space-y-2">
                    @foreach ($footer['productCategories'] as $category)
                        <li>
                            <a
                                href="{{ url($category['url']) }}"
                                class="text-xs leading-relaxed text-white/80 transition-colors duration-200 hover:text-brand-gold focus-visible:text-brand-gold focus-visible:outline-none"
                            >
                                {{ $category['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>

                <h3 class="mb-3 mt-5 text-xs font-bold text-white">
                    Kategori Layanan ASS
                </h3>

                <ul class="space-y-2">
                    @foreach ($footer['serviceCategories'] as $category)
                        <li>
                            <a
                                href="{{ url($category['url']) }}"
                                class="text-xs leading-relaxed text-white/80 transition-colors duration-200 hover:text-brand-gold focus-visible:text-brand-gold focus-visible:outline-none"
                            >
                                {{ $category['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Kolom 4: Kontak perusahaan --}}
            <div class="min-w-0">
                <h3 class="mb-5 text-xs font-bold text-white">
                    Kontak Kami
                </h3>

                <ul class="space-y-4">
                    @foreach ($footer['contacts'] as $contact)
                        <li>
                            <a
                                href="{{ $contact['url'] }}"
                                @if ($contact['type'] === 'email')
                                    aria-label="Kirim email ke {{ $contact['label'] }}"
                                @elseif ($contact['type'] === 'phone')
                                    aria-label="Telepon {{ $contact['label'] }}"
                                @endif
                                @if ($contact['type'] === 'address')
                                    target="_blank"
                                    rel="noopener noreferrer"
                                @endif
                                class="group flex items-start gap-3 text-white/80 transition-colors duration-200 hover:text-brand-gold focus-visible:text-brand-gold focus-visible:outline-none"
                            >
                                <img
                                    src="{{ asset($contact['icon']) }}"
                                    alt=""
                                    class="h-6 w-6 shrink-0 object-contain"
                                    loading="lazy"
                                >

                                <span class="min-w-0 pt-0.5 text-[10px] leading-relaxed group-hover:text-brand-gold sm:text-xs">
                                    {{ $contact['label'] }}
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

        </div>
    </div>
</footer>
