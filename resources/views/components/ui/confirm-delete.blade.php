@props([
    'title' => 'Hapus Data?',
    'message' => 'Apakah kamu yakin ingin menghapus data ini?',
    'confirmText' => 'Ya, Hapus',
    'cancelText' => 'Batal',
])

<div
    x-data="{ open: false }"
    x-on:open-confirm-delete.window="open = true"
    x-on:close-confirm-delete.window="open = false"
>
    <div
        x-show="open"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 p-4"
    >
        <div
            class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl"
            x-on:click.outside="open = false"
        >
            <h2 class="text-lg font-semibold text-gray-900">
                {{ $title }}
            </h2>

            <p class="mt-2 text-sm text-gray-600">
                {{ $message }}
            </p>

            <div class="mt-6 flex justify-end gap-3">
                <x-ui.button
                    variant="secondary"
                    x-on:click="$dispatch('close-confirm-delete')"
                >
                    {{ $cancelText }}
                </x-ui.button>

                <x-ui.button
                    type="submit"
                    variant="danger"
                >
                    {{ $confirmText }}
                </x-ui.button>
            </div>
        </div>
    </div>
</div>