
@extends('layouts.admin')

@section('content')

    <x-admin.page-header
        title="Pengaturan Halaman Tentang Kami"
        description="Kelola seluruh konten halaman Tentang Kami website."
    />

    <div class="mx-auto max-w-4xl space-y-8">

      

        @if (session('error'))
            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif


        {{-- ========================================= --}}
        {{-- 1. PENGATURAN HERO --}}
        {{-- ========================================= --}}

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

            <h2 class="mb-6 text-lg font-bold text-gray-800">
                Pengaturan Hero
            </h2>

            <form
                action="{{ route('admin.about-page-settings.update') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf
                @method('PUT')

                <div class="space-y-6">

                    {{-- Judul Hero --}}
                    <div>
                        <label for="hero_title" class="mb-2 block text-sm font-medium text-gray-700">
                            Judul Hero <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            id="hero_title"
                            name="hero_title"
                            value="{{ old('hero_title', $settings?->hero_title) }}"
                            placeholder="Masukkan judul Hero..."
                            required
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                        >

                        @error('hero_title')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <x-admin.hero-title-settings
                            title-input-id="hero_title"
                            :size="$settings?->hero_title_size ?? 48"
                            :alignment="$settings?->hero_title_alignment ?? 'left'"
                            :first-color="$settings?->hero_title_color ?? '#FFFFFF'"
                            :second-color="$settings?->hero_title_accent_color ?? '#18366F'"
                            :segments="$settings?->hero_title_color_segments ?? []"
                        />
                    </div>

                    {{-- Deskripsi Hero --}}
                    <div>
                        <label for="hero_description" class="mb-2 block text-sm font-medium text-gray-700">
                            Deskripsi Hero
                        </label>

                        <textarea
                            id="hero_description"
                            name="hero_description"
                            rows="5"
                            placeholder="Masukkan deskripsi Hero..."
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                        >{{ old('hero_description', $settings?->hero_description) }}</textarea>

                        @error('hero_description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Gambar Hero --}}
                    <div>
                        <label for="hero_image" class="mb-2 block text-sm font-medium text-gray-700">
                            Gambar Hero
                        </label>

                        @if ($settings?->hero_image)
                            <div class="mb-3">
                                <p class="mb-2 text-xs text-gray-500">Gambar saat ini:</p>

                                <img
                                    src="{{ asset('storage/' . $settings->hero_image) }}"
                                    alt="Gambar Hero"
                                    class="h-48 w-full rounded-lg border border-gray-200 object-cover"
                                >
                            </div>
                        @endif

                        <input
                            type="file"
                            id="hero_image"
                            name="hero_image"
                            accept=".jpg,.jpeg,.png,.webp"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm file:mr-4 file:rounded-md file:border-0 file:bg-amber-50 file:px-4 file:py-2 file:font-medium file:text-amber-700"
                        >

                        <p class="mt-1 text-xs text-gray-500">
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                            Kosongkan jika tidak ingin mengganti gambar.
                        </p>

                        @error('hero_image')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Gambar Visi dan Misi --}}
                    <div class="border-t border-gray-200 pt-6">
                        <h3 class="mb-4 text-base font-semibold text-gray-800">
                            Gambar Visi dan Misi
                        </h3>

                        @if ($settings?->vision_mission_image)
                            <div class="mb-3">
                                <p class="mb-2 text-xs text-gray-500">Gambar saat ini:</p>

                                <img
                                    src="{{ asset('storage/' . $settings->vision_mission_image) }}"
                                    alt="Gambar Visi dan Misi"
                                    class="h-48 w-full rounded-lg border border-gray-200 object-cover"
                                >
                            </div>
                        @endif

                        <input
                            type="file"
                            id="vision_mission_image"
                            name="vision_mission_image"
                            accept=".jpg,.jpeg,.png,.webp"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm file:mr-4 file:rounded-md file:border-0 file:bg-amber-50 file:px-4 file:py-2 file:font-medium file:text-amber-700"
                        >

                        <p class="mt-1 text-xs text-gray-500">
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                            Kosongkan jika tidak ingin mengganti gambar.
                        </p>

                        @error('vision_mission_image')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <div class="mt-8 flex justify-end border-t border-gray-200 pt-6">
                    <button
                        type="submit"
                        class="rounded-lg bg-brand-navy px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-950"
                    >
                        Simpan Pengaturan Hero
                    </button>
                </div>

            </form>
        </div>


        {{-- ========================================= --}}
        {{-- 2. STATISTIK HALAMAN TENTANG KAMI --}}
        {{-- ========================================= --}}

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

            <h2 class="mb-2 text-lg font-bold text-gray-800">
                Pengaturan Statistik
            </h2>

            <p class="mb-6 text-sm text-gray-500">
                Kelola informasi statistik yang ditampilkan pada halaman Tentang Kami.
            </p>

            <div class="space-y-5">
                @forelse ($statistics as $statistic)
                    <div class="rounded-xl border border-gray-200 bg-gray-50 p-5">

                        <div class="mb-4 flex items-center justify-between gap-3">
                            <h3 class="text-sm font-bold text-gray-800">
                                Statistik {{ $loop->iteration }}
                            </h3>

                            <span class="text-xs text-gray-500">
                                ID: {{ $statistic->id }}
                            </span>
                        </div>

                        <form
                            action="{{ route('admin.about-page-settings.statistics.update', $statistic->id) }}"
                            method="POST"
                        >
                            @csrf
                            @method('PUT')

                            <input
                                type="hidden"
                                name="sort_order"
                                value="{{ $statistic->sort_order }}"
                            >

                            <div class="space-y-4">

                                <div>
                                    <label
                                        for="statistic_value_{{ $statistic->id }}"
                                        class="mb-2 block text-sm font-medium text-gray-700"
                                    >
                                        Nilai Statistik
                                    </label>

                                    <input
                                        type="text"
                                        id="statistic_value_{{ $statistic->id }}"
                                        name="value"
                                        value="{{ $statistic->value }}"
                                        required
                                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                                    >
                                </div>

                                <div>
                                    <label
                                        for="statistic_label_{{ $statistic->id }}"
                                        class="mb-2 block text-sm font-medium text-gray-700"
                                    >
                                        Nama Statistik
                                    </label>

                                    <input
                                        type="text"
                                        id="statistic_label_{{ $statistic->id }}"
                                        name="label"
                                        value="{{ $statistic->label }}"
                                        required
                                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                                    >
                                </div>

                                <input
                                    type="hidden"
                                    name="is_active"
                                    value="0"
                                >

                                <label class="flex items-center gap-2 text-sm text-gray-700">
                                    <input
                                        type="checkbox"
                                        name="is_active"
                                        value="1"
                                        @checked($statistic->is_active)
                                        class="rounded border-gray-300 text-brand-navy focus:ring-brand-navy"
                                    >
                                    Statistik aktif
                                </label>

                            </div>

                            <div class="mt-5 flex justify-end border-t border-gray-200 pt-4">
                                <button
                                    type="submit"
                                    class="rounded-lg bg-brand-navy px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-950"
                                >
                                    Simpan Statistik
                                </button>
                            </div>

                        </form>
                    </div>
                @empty
                    <p class="rounded-lg bg-gray-50 p-4 text-sm text-gray-500">
                        Belum ada data statistik.
                    </p>
                @endforelse
            </div>

        </div>


        {{-- ========================================= --}}
        {{-- 2. VISI DAN MISI --}}
        {{-- ========================================= --}}

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

            <h2 class="mb-6 text-lg font-bold text-gray-800">
                Pengaturan Visi dan Misi
            </h2>

            {{-- Visi --}}
            <form
                action="{{ route('admin.about-page-settings.update-vision') }}"
                method="POST"
            >
                @csrf
                @method('PUT')

                <div>
                    <label for="vision_description" class="mb-2 block text-sm font-medium text-gray-700">
                        Deskripsi Visi <span class="text-red-500">*</span>
                    </label>

                    <textarea
                        id="vision_description"
                        name="description"
                        rows="4"
                        required
                        placeholder="Masukkan deskripsi visi perusahaan..."
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                    >{{ old('description', $vision?->description) }}</textarea>

                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-4 flex justify-end">
                    <button
                        type="submit"
                        class="rounded-lg bg-brand-navy px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-950"
                    >
                        Simpan Visi
                    </button>
                </div>
            </form>

            <div class="my-8 border-t border-gray-200"></div>

            {{-- Daftar Misi --}}
            <form
                action="{{ route('admin.about-page-settings.update-missions') }}"
                method="POST"
            >
                @csrf
                @method('PUT')

                <div class="space-y-4">
                    @for ($index = 0; $index < 4; $index++)
                        <div>
                            <label
                                for="mission_{{ $index + 1 }}"
                                class="mb-2 block text-sm font-medium text-gray-700"
                            >
                                Misi {{ $index + 1 }} <span class="text-red-500">*</span>
                            </label>

                            <textarea
                                id="mission_{{ $index + 1 }}"
                                name="missions[{{ $index }}]"
                                rows="3"
                                required
                                placeholder="Masukkan deskripsi misi {{ $index + 1 }}..."
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                            >{{ old('missions.' . $index, $missions[$index]->description ?? '') }}</textarea>

                            @error('missions.' . $index)
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    @endfor
                </div>

                @error('missions')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror

                <div class="mt-5 flex justify-end">
                    <button
                        type="submit"
                        class="rounded-lg bg-brand-navy px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-950"
                    >
                        Simpan Perubahan Misi
                    </button>
                </div>
            </form>
        </div>


        {{-- ========================================= --}}
        {{-- 3. NILAI-NILAI KAMI --}}
        {{-- ========================================= --}}

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

            <h2 class="mb-6 text-lg font-bold text-gray-800">
                Pengaturan Nilai-nilai Kami
            </h2>

            {{-- Tambah Nilai --}}
            <form
                action="{{ route('admin.about-page-settings.values.store') }}"
                method="POST"
            >
                @csrf

                <div class="space-y-4">
                    <div>
                        <label for="value_title" class="mb-2 block text-sm font-medium text-gray-700">
                            Judul Nilai <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            id="value_title"
                            name="title"
                            value="{{ old('title') }}"
                            required
                            placeholder="Contoh: Profesional"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                        >
                    </div>

                    <div>
                        <label for="value_description" class="mb-2 block text-sm font-medium text-gray-700">
                            Deskripsi <span class="text-red-500">*</span>
                        </label>

                        <textarea
                            id="value_description"
                            name="description"
                            rows="3"
                            required
                            placeholder="Masukkan deskripsi nilai perusahaan..."
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                        >{{ old('description') }}</textarea>
                    </div>

                    <input type="hidden" name="is_active" value="0">

                    <label class="flex items-center gap-2 text-sm text-gray-700">
                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            checked
                            class="rounded border-gray-300 text-brand-navy focus:ring-brand-navy"
                        >
                        Nilai aktif
                    </label>
                </div>

                <div class="mt-5 flex justify-end">
                    <button
                        type="submit"
                        class="rounded-lg bg-brand-navy px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-950"
                    >
                        Tambah Nilai
                    </button>
                </div>
            </form>

            {{-- Daftar Nilai --}}
            <div class="mt-8 border-t border-gray-200 pt-6">
                <h3 class="mb-4 text-base font-semibold text-gray-800">
                    Daftar Nilai Perusahaan
                </h3>

                {{-- Form utama untuk menyimpan seluruh nilai sekaligus. --}}
                <form
                    id="values-bulk-form"
                    action="{{ route('admin.about-page-settings.values.update-all') }}"
                    method="POST"
                >
                    @csrf
                    @method('PUT')
                </form>

                <div class="space-y-5">
                    @forelse ($values as $value)
                        <div class="rounded-xl border border-gray-200 bg-gray-50 p-5">
                            <div class="mb-4 flex items-center justify-between gap-3">
                                <h4 class="text-sm font-bold text-gray-800">
                                    Nilai {{ $values->firstItem() + $loop->index }}
                                </h4>
                                <span class="text-xs text-gray-500">ID: {{ $value->id }}</span>
                            </div>

                            <input
                                type="hidden"
                                form="values-bulk-form"
                                name="values[{{ $loop->index }}][id]"
                                value="{{ $value->id }}"
                            >

                            <div class="space-y-4">
                                <div>
                                    <label for="value_title_{{ $value->id }}" class="mb-2 block text-sm font-medium text-gray-700">
                                        Judul Nilai
                                    </label>
                                    <input
                                        type="text"
                                        id="value_title_{{ $value->id }}"
                                        form="values-bulk-form"
                                        name="values[{{ $loop->index }}][title]"
                                        value="{{ old('values.' . $loop->index . '.title', $value->title) }}"
                                        required
                                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                                    >
                                </div>

                                <div>
                                    <label for="value_description_{{ $value->id }}" class="mb-2 block text-sm font-medium text-gray-700">
                                        Deskripsi
                                    </label>
                                    <textarea
                                        id="value_description_{{ $value->id }}"
                                        form="values-bulk-form"
                                        name="values[{{ $loop->index }}][description]"
                                        rows="3"
                                        required
                                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                                    >{{ old('values.' . $loop->index . '.description', $value->description) }}</textarea>
                                </div>

                                <input
                                    type="hidden"
                                    form="values-bulk-form"
                                    name="values[{{ $loop->index }}][is_active]"
                                    value="0"
                                >

                                <label class="flex items-center gap-2 text-sm text-gray-700">
                                    <input
                                        type="checkbox"
                                        form="values-bulk-form"
                                        name="values[{{ $loop->index }}][is_active]"
                                        value="1"
                                        @checked(old('values.' . $loop->index . '.is_active', $value->is_active))
                                        class="rounded border-gray-300 text-brand-navy focus:ring-brand-navy"
                                    >
                                    Nilai aktif
                                </label>
                            </div>

                            {{-- Form hapus berdiri sendiri agar tidak bersarang dengan form simpan massal. --}}
                            <form
                                action="{{ route('admin.about-page-settings.values.destroy', $value->id) }}"
                                method="POST"
                                class="mt-4 border-t border-gray-200 pt-4"
                                onsubmit="return confirm('Apakah kamu yakin ingin menghapus nilai ini?')"
                            >
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="rounded-lg border border-red-300 px-4 py-2 text-sm font-semibold text-red-600 transition hover:bg-red-50"
                                >
                                    Hapus Nilai
                                </button>
                            </form>
                        </div>
                    @empty
                        <p class="rounded-lg bg-gray-50 p-4 text-sm text-gray-500">
                            Belum ada data nilai perusahaan.
                        </p>
                    @endforelse
                </div>

                @if ($values->count())
                    <div class="mt-6 flex flex-col gap-4 border-t border-gray-200 pt-5 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            {{ $values->links() }}
                        </div>
                        <button
                            type="submit"
                            form="values-bulk-form"
                            class="rounded-lg bg-brand-navy px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-950"
                        >
                            Simpan Semua Nilai
                        </button>
                    </div>
                @endif
            </div>
        </div>


        {{-- ========================================= --}}
        {{-- 4. ALUR PENGADAAN --}}
        {{-- ========================================= --}}

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

            <h2 class="mb-6 text-lg font-bold text-gray-800">
                Pengaturan Alur Pengadaan
            </h2>

            {{-- Tambah Tahapan --}}
            <form
                action="{{ route('admin.about-page-settings.procurement-steps.store') }}"
                method="POST"
            >
                @csrf

                <div class="space-y-4">
                    <div>
                        <label for="step_title" class="mb-2 block text-sm font-medium text-gray-700">
                            Judul Tahapan <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="step_title"
                            name="title"
                            value="{{ old('title') }}"
                            required
                            placeholder="Masukkan judul tahapan..."
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                        >
                    </div>

                    <div>
                        <label for="step_description" class="mb-2 block text-sm font-medium text-gray-700">
                            Deskripsi Tahapan <span class="text-red-500">*</span>
                        </label>
                        <textarea
                            id="step_description"
                            name="description"
                            rows="3"
                            required
                            placeholder="Masukkan deskripsi tahapan..."
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                        >{{ old('description') }}</textarea>
                    </div>

                    <input type="hidden" name="is_active" value="0">

                    <label class="flex items-center gap-2 text-sm text-gray-700">
                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            checked
                            class="rounded border-gray-300 text-brand-navy focus:ring-brand-navy"
                        >
                        Tahapan aktif
                    </label>
                </div>

                <div class="mt-5 flex justify-end">
                    <button
                        type="submit"
                        class="rounded-lg bg-brand-navy px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-950"
                    >
                        Tambah Tahapan
                    </button>
                </div>
            </form>

            {{-- Daftar Tahapan --}}
            <div class="mt-8 border-t border-gray-200 pt-6">
                <h3 class="mb-4 text-base font-semibold text-gray-800">
                    Daftar Tahapan Pengadaan
                </h3>

                {{-- Form utama untuk menyimpan seluruh tahapan sekaligus. --}}
                <form
                    id="procurement-steps-bulk-form"
                    action="{{ route('admin.about-page-settings.procurement-steps.update-all') }}"
                    method="POST"
                >
                    @csrf
                    @method('PUT')
                </form>

                <div class="space-y-5">
                    @forelse ($procurementSteps as $step)
                        <div class="rounded-xl border border-gray-200 bg-gray-50 p-5">
                            <div class="mb-4 flex items-center justify-between gap-3">
                                <h4 class="text-sm font-bold text-gray-800">
                                    Tahapan {{ $procurementSteps->firstItem() + $loop->index }}
                                </h4>
                                <span class="text-xs text-gray-500">ID: {{ $step->id }}</span>
                            </div>

                            <input
                                type="hidden"
                                form="procurement-steps-bulk-form"
                                name="steps[{{ $loop->index }}][id]"
                                value="{{ $step->id }}"
                            >

                            <div class="space-y-4">
                                <div>
                                    <label for="step_title_{{ $step->id }}" class="mb-2 block text-sm font-medium text-gray-700">
                                        Judul Tahapan
                                    </label>
                                    <input
                                        type="text"
                                        id="step_title_{{ $step->id }}"
                                        form="procurement-steps-bulk-form"
                                        name="steps[{{ $loop->index }}][title]"
                                        value="{{ old('steps.' . $loop->index . '.title', $step->title) }}"
                                        required
                                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                                    >
                                </div>

                                <div>
                                    <label for="step_description_{{ $step->id }}" class="mb-2 block text-sm font-medium text-gray-700">
                                        Deskripsi Tahapan
                                    </label>
                                    <textarea
                                        id="step_description_{{ $step->id }}"
                                        form="procurement-steps-bulk-form"
                                        name="steps[{{ $loop->index }}][description]"
                                        rows="3"
                                        required
                                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-1 focus:ring-brand-navy"
                                    >{{ old('steps.' . $loop->index . '.description', $step->description) }}</textarea>
                                </div>

                                <input
                                    type="hidden"
                                    form="procurement-steps-bulk-form"
                                    name="steps[{{ $loop->index }}][is_active]"
                                    value="0"
                                >

                                <label class="flex items-center gap-2 text-sm text-gray-700">
                                    <input
                                        type="checkbox"
                                        form="procurement-steps-bulk-form"
                                        name="steps[{{ $loop->index }}][is_active]"
                                        value="1"
                                        @checked(old('steps.' . $loop->index . '.is_active', $step->is_active))
                                        class="rounded border-gray-300 text-brand-navy focus:ring-brand-navy"
                                    >
                                    Tahapan aktif
                                </label>
                            </div>

                            {{-- Form hapus berdiri sendiri agar tidak bersarang dengan form simpan massal. --}}
                            <form
                                action="{{ route('admin.about-page-settings.procurement-steps.destroy', $step->id) }}"
                                method="POST"
                                class="mt-4 border-t border-gray-200 pt-4"
                                onsubmit="return confirm('Apakah kamu yakin ingin menghapus tahapan ini?')"
                            >
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="rounded-lg border border-red-300 px-4 py-2 text-sm font-semibold text-red-600 transition hover:bg-red-50"
                                >
                                    Hapus Tahapan
                                </button>
                            </form>
                        </div>
                    @empty
                        <p class="rounded-lg bg-gray-50 p-4 text-sm text-gray-500">
                            Belum ada tahapan pengadaan.
                        </p>
                    @endforelse
                </div>

                @if ($procurementSteps->count())
                    <div class="mt-6 flex flex-col gap-4 border-t border-gray-200 pt-5 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            {{ $procurementSteps->links() }}
                        </div>
                        <button
                            type="submit"
                            form="procurement-steps-bulk-form"
                            class="rounded-lg bg-brand-navy px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-950"
                        >
                            Simpan Semua Tahapan
                        </button>
                    </div>
                @endif
            </div>
        </div>


        {{-- TOMBOL KEMBALI --}}
        <div class="flex justify-end">
            <a
                href="{{ route('admin.dashboard') }}"
                class="rounded-lg border border-gray-300 px-5 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-50"
            >
                Kembali ke Dashboard
            </a>
        </div>

    </div>

@endsection
