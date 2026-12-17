@extends('layouts.web')

@section('title', 'Tentang Kami - PT. Arisma Smart Solution')

@section('content')
    <x-web.about-page
        :hero="$hero"
        :vision-mission="$visionMission"
        :values="$values"
        :procurement-steps="$procurementSteps"
    />
@endsection