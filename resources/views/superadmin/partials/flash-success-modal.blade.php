@php
    $flashError = session('error');
    $flashSuccess = session('success');
    $validationError = $errors->any() ? $errors->first() : null;

    $message = $flashError ?: ($validationError ?: $flashSuccess);
    $title = ($flashError || $validationError) ? 'Gagal' : 'Berhasil';
@endphp

@if ($message)
    <x-ui.modal :isOpen="true" class="max-w-md" backdropClass="bg-gray-400/30 backdrop-blur-[40px]">
        <div class="p-5 sm:p-6">
            <h4 class="text-lg font-semibold text-gray-800 dark:text-white/90">{{ $title }}</h4>
            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                {{ $message }}
            </p>

            <div class="mt-6 flex justify-end">
                <x-ui.button type="button" size="sm" variant="primary" x-on:click="open = false">
                    OK
                </x-ui.button>
            </div>
        </div>
    </x-ui.modal>
@endif
