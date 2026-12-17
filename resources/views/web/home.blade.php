
@extends('layouts.web')

@section('title', 'Beranda - PT. Arisma Smart Solution')

@section('content')

    <x-web.hero :hero="$hero" />

    @if ($visibility['services'] ?? true)
        <x-web.features :features="$features" />

        <x-web.services-preview
            :services="$services"
            :services-intro="$servicesIntro"
            :additional-services="$additionalServices"
        />
    @endif

    @if ($visibility['gallery'] ?? true)
        <x-web.gallery-preview :gallery="$gallery" />
    @endif

    @if ($visibility['about'] ?? true)
        <x-web.about-preview :about="$about" />
    @endif

@endsection
