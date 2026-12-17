
@extends('layouts.admin')

@section('content')

    <x-admin.page-header
        title="Dashboard"
        description="Selamat datang di panel pengelolaan website PT. Arisma Smart Solution."
    />

    {{-- Welcome Banner --}}
    <div class="mb-8 overflow-hidden rounded-2xl bg-brand-navy p-6 shadow-sm sm:p-8">
        <div class="max-w-2xl">
            <p class="mb-2 text-sm font-medium text-brand-gold">
                ADMINISTRATOR PANEL
            </p>

            <h2 class="text-2xl font-bold text-white sm:text-3xl">
                Selamat Datang di CMS Arisma!
            </h2>

            <p class="mt-3 text-sm leading-relaxed text-white/75">
                Kelola informasi dan konten website perusahaan melalui satu tempat.
                Pastikan seluruh informasi yang ditampilkan selalu diperbarui
                dan sesuai dengan identitas perusahaan.
            </p>
        </div>
    </div>

    {{-- Statistics --}}
    <div class="mb-8">
        <h2 class="mb-4 text-lg font-semibold text-gray-900">
            Ringkasan Website
        </h2>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- Layanan dan Produk --}}
            <div class="group relative overflow-hidden rounded-xl border border-gray-200 border-t-4 border-t-blue-500 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">
                <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-6 w-6"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"
                        />
                    </svg>
                </div>

                <p class="text-sm font-medium text-gray-500">
                    Layanan dan Produk
                </p>

                <p class="mt-2 text-3xl font-bold tracking-tight text-blue-600">
                    {{ number_format($serviceCount ?? 0, 0, ',', '.') }}
                </p>

                <p class="mt-1 text-xs text-gray-400">
                    Total data layanan dan produk
                </p>
            </div>

            {{-- Galeri --}}
            <div class="group relative overflow-hidden rounded-xl border border-gray-200 border-t-4 border-t-amber-400 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">
                <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-6 w-6"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <rect
                            x="3"
                            y="3"
                            width="18"
                            height="18"
                            rx="2"
                        />
                        <circle cx="8.5" cy="8.5" r="1.5" />
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M21 15l-5-5L5 21"
                        />
                    </svg>
                </div>

                <p class="text-sm font-medium text-gray-500">
                    Galeri
                </p>

                <p class="mt-2 text-3xl font-bold tracking-tight text-amber-600">
                    {{ number_format($galleryCount ?? 0, 0, ',', '.') }}
                </p>

                <p class="mt-1 text-xs text-gray-400">
                    Total foto galeri
                </p>
            </div>

            {{-- Halaman Website --}}
            <div class="group relative overflow-hidden rounded-xl border border-gray-200 border-t-4 border-t-orange-500 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">
                <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-orange-50 text-orange-600">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-6 w-6"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <rect
                            x="4"
                            y="3"
                            width="16"
                            height="18"
                            rx="2"
                        />
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M8 8h8M8 12h8M8 16h5"
                        />
                    </svg>
                </div>

                <p class="text-sm font-medium text-gray-500">
                    Halaman Website
                </p>

                <p class="mt-2 text-3xl font-bold tracking-tight text-orange-600">
                    {{ number_format($websitePageCount ?? 0, 0, ',', '.') }}
                </p>

                <p class="mt-1 text-xs text-gray-400">
                    Total halaman publik
                </p>
            </div>

            {{-- Aktivitas Admin --}}
            <div class="group relative overflow-hidden rounded-xl border border-gray-200 border-t-4 border-t-green-500 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">
                <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-green-50 text-green-600">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-6 w-6"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M3 12h4l3-8 4 16 3-8h4"
                        />
                    </svg>
                </div>

                <p class="text-sm font-medium text-gray-500">
                    Aktivitas Admin
                </p>

                <p class="mt-2 text-3xl font-bold tracking-tight text-green-600">
                    {{ number_format($activityCounts['all'] ?? 0, 0, ',', '.') }}
                </p>

                <p class="mt-1 text-xs text-gray-400">
                    Total riwayat aktivitas
                </p>
            </div>

        </div>
    </div>

    {{-- Admin Activity --}}
    <div class="mb-8 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 p-5 sm:p-6">

            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">
                        Aktivitas Admin
                    </h2>

                    <p class="mt-1 text-sm text-gray-500">
                        Riwayat aktivitas yang dilakukan pada CMS.
                    </p>
                </div>
            </div>

            {{-- Activity Filters --}}
            <div class="mt-5 flex flex-wrap gap-2">

                @php
                    $filters = [
                        'all' => [
                            'label' => 'Semua',
                            'active' => 'bg-brand-navy text-white shadow-sm',
                            'inactive' => 'bg-slate-50 text-slate-600 hover:bg-slate-100',
                            'badge_active' => 'bg-white/15 text-white',
                            'badge_inactive' => 'bg-white text-slate-500',
                        ],
                        'created' => [
                            'label' => 'Menambah',
                            'active' => 'bg-blue-600 text-white shadow-sm',
                            'inactive' => 'bg-blue-50 text-blue-700 hover:bg-blue-100',
                            'badge_active' => 'bg-white/20 text-white',
                            'badge_inactive' => 'bg-white text-blue-600',
                        ],
                        'updated' => [
                            'label' => 'Mengubah',
                            'active' => 'bg-amber-500 text-white shadow-sm',
                            'inactive' => 'bg-amber-50 text-amber-700 hover:bg-amber-100',
                            'badge_active' => 'bg-white/20 text-white',
                            'badge_inactive' => 'bg-white text-amber-700',
                        ],
                        'deleted' => [
                            'label' => 'Menghapus',
                            'active' => 'bg-rose-500 text-white shadow-sm',
                            'inactive' => 'bg-rose-50 text-rose-700 hover:bg-rose-100',
                            'badge_active' => 'bg-white/20 text-white',
                            'badge_inactive' => 'bg-white text-rose-600',
                        ],
                        'login' => [
                            'label' => 'Masuk',
                            'active' => 'bg-green-600 text-white shadow-sm',
                            'inactive' => 'bg-green-50 text-green-700 hover:bg-green-100',
                            'badge_active' => 'bg-white/20 text-white',
                            'badge_inactive' => 'bg-white text-green-600',
                        ],
                        'logout' => [
                            'label' => 'Keluar',
                            'active' => 'bg-purple-600 text-white shadow-sm',
                            'inactive' => 'bg-purple-50 text-purple-700 hover:bg-purple-100',
                            'badge_active' => 'bg-white/20 text-white',
                            'badge_inactive' => 'bg-white text-purple-600',
                        ],
                    ];
                @endphp

                @foreach ($filters as $key => $filter)

                    @php
                        $action = $key === 'all' ? null : $key;
                        $isActive = request('action') === $action;
                    @endphp

                    <a
                        href="{{ $action ? request()->fullUrlWithQuery(['action' => $action, 'page' => 1]) : request()->url() }}"
                        @class([
                            'inline-flex items-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold transition duration-200',
                            'hover:-translate-y-0.5' => true,
                            $filter['active'] => $isActive,
                            $filter['inactive'] => !$isActive,
                        ])
                    >
                        {{ $filter['label'] }}

                        <span
                            @class([
                                'rounded-md px-2 py-0.5 text-xs font-semibold',
                                $filter['badge_active'] => $isActive,
                                $filter['badge_inactive'] => !$isActive,
                            ])
                        >
                            {{ $activityCounts[$key] ?? 0 }}
                        </span>
                    </a>

                @endforeach

            </div>

        {{-- Activity List --}}
        <div class="divide-y divide-gray-100">

            @forelse ($activities as $activity)

                <div class="flex items-start gap-3 p-5 sm:px-6">

                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-amber-50 text-sm font-semibold text-brand-navy">
                        {{ strtoupper(substr($activity->user?->name ?? 'A', 0, 1)) }}
                    </div>

                    <div class="min-w-0 flex-1">

                        <p class="text-sm font-medium text-gray-900">
                            {{ $activity->user?->name ?? 'Pengguna tidak tersedia' }}
                        </p>

                        <p class="mt-1 text-sm text-gray-600">

                            @switch($activity->action)

                                @case('created')
                                    Menambahkan data
                                    @break

                                @case('updated')
                                    Mengubah data
                                    @break

                                @case('deleted')
                                    Menghapus data
                                    @break

                                @case('login')
                                    Masuk ke CMS
                                    @break

                                @case('logout')
                                    Keluar dari CMS
                                    @break

                                @default
                                    Melakukan aktivitas

                            @endswitch

                            @if ($activity->subject_type)
                                <span class="font-medium text-gray-800">
                                    {{ class_basename($activity->subject_type) }}
                                </span>
                            @endif

                        </p>

                        <p class="mt-1 text-xs text-gray-400">
                            {{ $activity->created_at->format('d M Y, H:i') }}
                        </p>

                    </div>

                </div>

            @empty

                <div class="px-6 py-10 text-center">

                    <p class="text-sm font-medium text-gray-500">
                        Belum ada aktivitas admin.
                    </p>

                    <p class="mt-1 text-xs text-gray-400">
                        Aktivitas akan muncul setelah admin melakukan perubahan data.
                    </p>

                </div>

            @endforelse

        </div>

        {{-- Pagination --}}
        @if ($activities->hasPages())

            <div class="border-t border-gray-200 px-5 py-4 sm:px-6">
                {{ $activities->links() }}
            </div>

        @endif

    </div>

    {{-- Quick Information --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

            <h2 class="text-base font-semibold text-gray-900">
                Pengelolaan Konten
            </h2>

            <p class="mt-2 text-sm leading-relaxed text-gray-500">
                Gunakan menu di sidebar untuk mengelola halaman Beranda,
                Tentang Kami, Layanan dan Produk, Galeri, serta Kontak.
            </p>

        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

            <h2 class="text-base font-semibold text-gray-900">
                Pengaturan Global
            </h2>

            <p class="mt-2 text-sm leading-relaxed text-gray-500">
                Pengaturan global digunakan untuk mengelola Navbar,
                CTA, Footer, dan kartu informasi pada halaman detail layanan.
            </p>

        </div>

    </div>

@endsection
