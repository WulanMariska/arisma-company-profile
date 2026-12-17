@extends('layouts.web')

@section('title', 'Galeri - PT. Arisma Smart Solution')

@section('header')
    <x-web.navbar :links="$navigationLinks" />
@endsection

@section('content')
    <x-web.gallery-page
        :hero="$hero"
        :gallery="$gallery"
    />
@endsection

@section('footer')
    <x-web.footer :footer="$footer" />
@endsection