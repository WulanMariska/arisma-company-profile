@props([
    'disabled' => false,
    'invalid' => false,
    'accept' => null,
])

@php
    $baseClasses = 'block w-full rounded-lg border bg-white text-sm text-gray-700 file:mr-4 file:rounded-l-lg file:border-0 file:bg-blue-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-blue-700 hover:file:bg-blue-100 focus:outline-none focus:ring-2 disabled:cursor-not-allowed disabled:opacity-70';

    $stateClasses = $invalid
        ? 'border-red-500 focus:ring-red-500'
        : 'border-gray-300 focus:ring-blue-500';
@endphp

<input
    type="file"
    @disabled($disabled)
    @if ($accept) accept="{{ $accept }}" @endif
    {{ $attributes->merge([
        'class' => "$baseClasses $stateClasses"
    ]) }}
>