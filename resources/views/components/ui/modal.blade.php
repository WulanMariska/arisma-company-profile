@props([
    'show' => false,
    'maxWidth' => '2xl',
])

@php
    $widths = [
        'sm' => 'sm:max-w-sm',
        'md' => 'sm:max-w-md',
        'lg' => 'sm:max-w-lg',
        'xl' => 'sm:max-w-xl',
        '2xl' => 'sm:max-w-2xl',
    ];

    $widthClass = $widths[$maxWidth] ?? $widths['2xl'];
@endphp

<div
    x-data="{ show: @js($show) }"
    x-show="show"
    x-on:open-modal.window="show = true"
    x-on:close-modal.window="show = false"
    x-on:keydown.escape.window="show = false"
    class="fixed inset-0 z-50 overflow-y-auto px-4 py-6"
    style="display: none;"
>
    <div
        class="fixed inset-0 bg-gray-900/50"
        x-on:click="show = false"
    ></div>

    <div class="relative mx-auto mt-10 w-full {{ $widthClass }} rounded-xl bg-white p-6 shadow-xl">
        {{ $slot }}
    </div>
</div>