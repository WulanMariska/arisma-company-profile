
@props([
    'title' => '',
    'size' => 48,
    'alignment' => 'left',
    'firstColor' => '#FFFFFF',
    'secondColor' => '#18366F',
    'segments' => [],
    'class' => '',
])

<h1
    class="font-extrabold leading-tight {{ $class }}"
    style="
        font-size: {{ (int) $size }}px;
        text-align: {{ $alignment }};
    "
>
    @forelse ($segments as $segment)
        @if (!empty($segment['color']))
            <span style="color: {{ $segment['color'] }};">{{ $segment['text'] ?? '' }}</span>
        @else
            {{ $segment['text'] ?? '' }}
        @endif
    @empty
        {{ $title }}
    @endforelse
</h1>
