@php
    $waNumberRaw = '083119897273';
    $waNumber = preg_replace('/\D+/', '', $waNumberRaw);
    if (str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }

    $waMessage = 'Halo admin, saya butuh bantuan.';
    $waUrl = 'https://wa.me/' . $waNumber . '?text=' . urlencode($waMessage);
@endphp

<div class="mx-auto mb-10 w-full max-w-60 rounded-2xl bg-gray-50 px-4 py-5 text-center dark:bg-white/[0.03]">
    <h3 class="mb-2 font-semibold text-gray-900 dark:text-white">
        Pusat Bantuan
    </h3>
    <p class="mb-4 text-gray-500 text-theme-sm dark:text-gray-400">
        Butuh bantuan? Hubungi admin melalui WhatsApp.
    </p>
    <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
        class="flex items-center justify-center p-3 font-medium text-white rounded-lg 
    bg-gradient-to-r from-[#1890CC] to-[#0846A3] 
    hover:opacity-90 transition shadow-md">
        Hubungi WhatsApp
    </a>
</div>
