@props([
    'headers' => [],
])

<div class="w-full overflow-x-auto rounded-lg border border-gray-200 bg-white">
    <table {{ $attributes->merge(['class' => 'w-full text-left text-sm']) }}>
        <thead class="bg-gray-50 text-xs uppercase text-gray-600">
            <tr>
                @foreach ($headers as $header)
                    <th scope="col" class="px-6 py-3 font-semibold">
                        {{ $header }}
                    </th>
                @endforeach
            </tr>
        </thead>

        <tbody class="divide-y divide-gray-200 text-gray-700">
            {{ $slot }}
        </tbody>
    </table>
</div>