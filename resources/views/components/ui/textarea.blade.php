@props([
    'rows' => 4,
    'disabled' => false,
    'invalid' => false,
])

@php
    $baseClasses = 'block w-full rounded-lg border px-3 py-2 text-sm shadow-sm transition-colors focus:outline-none focus:ring-2 disabled:cursor-not-allowed disabled:bg-gray-100 disabled:opacity-70';

    $stateClasses = $invalid
        ? 'border-red-500 focus:border-red-500 focus:ring-red-500'
        : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500';
@endphp

<textarea
    rows="{{ $rows }}"
    @disabled($disabled)
    {{ $attributes->merge([
        'class' => "$baseClasses $stateClasses"
    ]) }}
>{{ $slot }}</textarea>