
@extends('layouts.web')

@section('content')
    <x-web.services-page
        :hero="$hero"
        :services="$services"
    />
@endsection
