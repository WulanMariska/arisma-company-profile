
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name'))</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-white font-sans antialiased">

    <div class="relative flex min-h-screen flex-col">

        {{-- Navbar global --}}
        <header class="absolute inset-x-0 top-0 z-50">
            <x-web.navbar :links="$navigationLinks" />
        </header>

        {{-- Konten setiap halaman --}}
        <main class="flex-1">
            @yield('content')
        </main>

       {{-- CTA global --}}
        <x-web.cta-preview :cta="$cta" />

        {{-- Footer global --}}
        <footer>
            <x-web.footer :footer="$footer" />
        </footer>

    </div>

</body>
</html>
