
@extends('layouts.web')

@section('title', 'Kontak - PT. Arisma Smart Solution')

@section('content')

    <x-web.contact-page
        :hero="$hero"
        :contact-cards="$contactCards"
        :contact-process="$contactProcess"
        :form-settings="$formSettings"
        :form-services="$formServices"
    />

@endsection
