
{{-- Props: hero, visionMission, values, procurementSteps --}}
@props([
    'hero' => [],
    'visionMission' => [],
    'values' => [],
    'procurementSteps' => [],
])



{{-- 1. HERO TENTANG KAMI --}}
<section
    class="relative isolate min-h-[620px] overflow-hidden bg-brand-navy font-brand sm:min-h-[680px] lg:min-h-[min(760px,100svh)]"
>
    {{-- Gambar background Hero --}}
    <img
        src="{{ asset($hero['image']) }}"
        alt="Kerja sama tim PT. Arisma Smart Solution"
        fetchpriority="high"
        decoding="async"
        class="absolute inset-0 -z-20 h-full w-full object-cover object-center"
    >

    {{-- Overlay --}}
  
    
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-brand-navy/95 from-0% via-brand-navy/60 via-35% to-transparent to-70%"></div>

    <div class="absolute inset-x-0 top-0 -z-10 h-32 bg-gradient-to-b from-brand-navy/40 to-transparent"></div>

    {{-- Konten Hero --}}
    <div class="relative z-10 mx-auto flex max-w-7xl items-center px-5 pb-20 pt-28 sm:min-h-[570px] sm:px-8 lg:min-h-[640px] lg:px-12">

        <div class="max-w-[600px]">

            <span class="inline-flex items-center gap-2 rounded-full border border-brand-gold bg-brand-navy/40 px-3 py-1.5 text-2xs font-semibold text-white backdrop-blur-sm sm:text-xs">
                <span class="h-1.5 w-1.5 rounded-full bg-brand-gold"></span>
                TENTANG KAMI
            </span>

           <h1
            class="mt-6 text-4xl font-bold leading-[1.15] tracking-tight drop-shadow-lg lg:text-hero"
            style="
                font-size: {{ $hero['titleSize'] }}px;
                text-align: {{ $hero['titleAlignment'] }};
                color: {{ $hero['titleColor'] }};
            "
        >
            @foreach ($hero['titleParts'] as $part)
                <span style="color: {{ $part['color'] }}">
                    {{ $part['text'] }}
                </span>
            @endforeach
        </h1>

            <p class="mt-2 max-w-[500px] text-xs leading-relaxed text-white drop-shadow-md sm:text-sm lg:text-base">
                {{ $hero['description'] }}
            </p>

            <div class="mt-7 flex flex-wrap items-center gap-4">

                <a
                    href="{{ url('/kontak') }}"
                    class="inline-flex items-center gap-2 rounded-full bg-brand-gold px-5 py-3 text-2xs font-bold text-brand-navy shadow-lg transition hover:brightness-110 sm:px-6 sm:text-xs"
                >
                    Hubungi Kami
                    <span aria-hidden="true">→</span>
                </a>

                <a
                    href="{{ url('/layanan') }}"
                    class="inline-flex items-center rounded-full border border-white/40 bg-white/10 px-5 py-3 text-2xs font-semibold text-white backdrop-blur-sm transition hover:bg-white/20 sm:px-6 sm:text-xs"
                >
                    Lihat Layanan
                    <span aria-hidden="true">→</span>
                </a>

            </div>
        </div>
    </div>
</section>


{{-- STATISTIK PERUSAHAAN DI BAWAH HERO --}}
<section class="relative z-20 -mt-14 px-5 pb-10 font-brand sm:-mt-16 sm:px-8 lg:px-12">

    <div class="mx-auto max-w-6xl">

        <div class="grid grid-cols-1 gap-5 rounded-xl bg-white px-5 py-5 text-center shadow-md sm:grid-cols-3 sm:gap-3 sm:px-8 sm:py-5">

            @foreach ($hero['statistics'] as $statistic)
                <div class="flex flex-col items-center justify-center">

                    <h2 class="text-xl font-extrabold text-[#2920A5] sm:text-2xl">
                        {{ $statistic['value'] }}
                    </h2>

                    <p class="mt-1 text-xs text-gray-700 sm:text-sm">
                        {{ $statistic['label'] }}
                    </p>

                </div>
            @endforeach

        </div>

    </div>
</section>




{{-- 2. VISI DAN MISI --}}
<section class="bg-[#F3F5FA] px-4 py-10 font-brand sm:px-6 sm:py-12 lg:px-8">

    <div class="mx-auto max-w-7xl rounded-xl bg-linear-to-b from-[#8FC1E8] to-[#DCEAF7] px-5 py-10 sm:px-8 lg:px-12">

        <div class="mb-8 text-center">
            <span class="text-xs font-bold uppercase tracking-wider text-[#D9A914]">
                ARAH PERUSAHAAN
            </span>
            <h2 class="mt-1 text-2xl font-extrabold text-[#172D79] sm:text-3xl">
                Visi & Misi
            </h2>
        </div>

        <div class="grid grid-cols-1 items-stretch gap-5 md:grid-cols-[0.85fr_1.15fr]">

            {{-- Kartu Visi --}}
            <div class="flex h-full flex-col rounded-xl bg-linear-to-br from-[#12347B] to-[#2563EB] p-5 text-white shadow-md sm:p-6">

                <h3 class="mb-4 text-center text-lg font-bold text-brand-gold">
                    Visi
                </h3>

                <img
                    src="{{ asset($visionMission['image']) }}"
                    alt="Kerja sama dan pengadaan"
                    class="mx-auto aspect-square w-full max-w-[230px] rounded-lg object-cover"
                >

                <p class="mx-auto mt-4 max-w-sm text-sm font-bold leading-snug text-white sm:text-base">
                    {{ $visionMission['vision'] }}
                </p>

            </div>

            {{-- Kartu Misi --}}
            <div class="flex h-full flex-col rounded-xl bg-[#F5F7FC] p-5 shadow-md sm:p-7">

                <h3 class="mb-6 text-center text-lg font-bold text-[#E5B52F]">
                    Misi
                </h3>

                <div class="flex flex-1 flex-col justify-evenly gap-5">

                    @foreach ($visionMission['missions'] as $mission)
                        <div class="flex items-center gap-3 sm:gap-4">

                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#E9BC45] text-base font-extrabold text-black">
                                {{ $loop->iteration }}
                            </span>

                            <p class="text-xs leading-relaxed text-gray-900 sm:text-sm">
                                {{ $mission }}
                            </p>

                        </div>
                    @endforeach

                </div>
            </div>

        </div>
    </div>
</section>


{{-- 3. NILAI-NILAI PERUSAHAAN --}}
<section class="bg-[#F3F5FA] px-4 py-2 font-brand sm:px-6 sm:py-3 lg:px-8">

    <div class="mx-auto max-w-7xl rounded-xl bg-linear-to-b from-[#F3D52F] to-[#E5E2C9] px-5 py-10 sm:px-8 lg:px-12 lg:py-12">

        <div class="mb-9 text-center">
            <span class="text-xs font-bold uppercase tracking-wider text-brand-navy">
                PRINSIP KERJA
            </span>

            <h2 class="mt-2 text-2xl font-extrabold text-brand-navy sm:text-3xl">
                Nilai-nilai <span class="text-white">Kami</span>
            </h2>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

            @foreach ($values as $value)
                <div class="flex min-h-[100px] flex-col justify-center rounded-xl border-l-4 border-[#E8BD45] bg-white px-4 py-5 shadow-sm">

                    <h3 class="text-sm font-bold text-[#172D79] sm:text-base">
                        {{ $value['title'] }}
                    </h3>

                    <p class="mt-2 text-xs leading-relaxed text-gray-600">
                        {{ $value['description'] }}
                    </p>

                </div>
            @endforeach

        </div>
    </div>
</section>


{{-- 4. ALUR PENGADAAN --}}
<section class="bg-[#F3F5FA] px-4 py-10 font-brand sm:px-6 sm:py-12 lg:px-8">

    <div class="mx-auto max-w-7xl rounded-xl bg-linear-to-b from-[#72B4E9] to-[#DCEAF7] px-5 py-10 sm:px-8 lg:px-12 lg:py-12">

        <div class="mb-9 text-center">
            <span class="text-xs font-bold uppercase tracking-wider text-white">
                CARA KERJA
            </span>

            <h2 class="mt-2 text-2xl font-extrabold text-brand-navy sm:text-3xl">
                Alur <span class="text-white">Pengadaan</span>
            </h2>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

            @foreach ($procurementSteps as $step)
                <div class="flex min-h-[125px] flex-col rounded-2xl bg-[#14265F] p-4 text-white shadow-md sm:p-5">

                    <span class="text-3xl font-extrabold text-[#F5C518]">
                        {{ $step['number'] }}
                    </span>

                    <h3 class="mt-2 text-sm font-bold sm:text-base">
                        {{ $step['title'] }}
                    </h3>

                    <p class="mt-2 text-xs leading-relaxed text-white/80">
                        {{ $step['description'] }}
                    </p>

                </div>
            @endforeach

        </div>
    </div>
</section>
