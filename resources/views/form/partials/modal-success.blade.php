<template x-if="showSuccessModal">
    <div class="fixed inset-0 bg-black/40 flex items-center justify-center z-200 p-4">
        <div class="bg-white rounded-lg shadow-lg p-6 max-w-md w-full relative">
            <button type="button" @click="showSuccessModal = false" aria-label="Tutup modal"
                class="absolute top-2 right-2 text-gray-400 hover:bg-gray-100 bg-transparent rounded-lg p-0.5">
                <svg class="w-5 h-5 stroke-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m6 18 12-12M6 6l12 12" />
                </svg>
            </button>
            <div class="flex flex-col items-center text-center">
                <img src="/images/success-icon.svg" alt="Success" class="w-40 h-40" />
                <h2 class="text-lg font-semibold text-sky-400 mb-2">Booking Berhasil!</h2>
                <p class="text-sm text-gray-600">
                    Terima kasih telah menggunakan layanan Klinplus!<br>
                    Permintaan booking anda telah terkirim. Petugas kami akan segera menghubungi anda melalui Whatsapp.
                </p>
            </div>
        </div>
    </div>
</template>

