@php
    $eventName = $eventName ?? 'open-confirm-modal';
    $idModel = $idModel ?? 'deleteId';
    $title = $title ?? 'Konfirmasi';
    $message = $message ?? 'Apakah kamu yakin?';
    $formAction = $formAction ?? '#';
    $confirmText = $confirmText ?? 'Ya';
    $cancelText = $cancelText ?? 'Batal';
    $maxWidthClass = $maxWidthClass ?? 'max-w-md';
    $backdropClass = $backdropClass ?? 'bg-gray-400/30 backdrop-blur-[40px]';
    $hiddenFields = $hiddenFields ?? [];
@endphp

<x-ui.modal :isOpen="false" openEvent="{{ $eventName }}" class="{{ $maxWidthClass }}" backdropClass="{{ $backdropClass }}">
    <div class="p-5 sm:p-6">
        <h4 class="text-lg font-semibold text-gray-800 dark:text-white/90">{{ $title }}</h4>
        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
            {{ $message }}
            <span class="font-medium text-gray-800 dark:text-white/90">(ID: <span x-text="{{ $idModel }}"></span>)</span>
        </p>

        <form method="POST" action="{{ $formAction }}"
            class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-end">
            @csrf
            <input type="hidden" name="id" :value="{{ $idModel }}" />

            @foreach ($hiddenFields as $name => $model)
                <input type="hidden" name="{{ $name }}" :value="{{ $model }}" />
            @endforeach

            <x-ui.button type="button" size="sm" variant="outline" x-on:click="open = false">
                {{ $cancelText }}
            </x-ui.button>
            <x-ui.button type="submit" size="sm" variant="primary">
                {{ $confirmText }}
            </x-ui.button>
        </form>
    </div>
</x-ui.modal>
