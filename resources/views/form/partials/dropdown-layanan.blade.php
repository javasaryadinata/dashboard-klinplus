<div class="relative inline-block gap-y-4">
    <button type="button" @click="showDropdown = true"
        class="flex items-center space-x-1 h-8 border border-sky-400 text-sky-400 text-sm px-4 rounded-lg hover:bg-sky-50 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
        </svg>
        <span>Tambah layanan</span>
    </button>

    <template x-teleport="body">
        <div x-show="showDropdown" x-cloak class="fixed inset-0 z-100 overflow-y-auto" role="dialog" aria-modal="true"
            aria-labelledby="booking-service-modal-title">
            <div x-show="showDropdown" x-transition.opacity @click="showDropdown = false"
                class="fixed inset-0 backdrop-brightness-75 backdrop-blur-xs transition-opacity cursor-pointer"></div>

            <div class="flex min-h-full items-center justify-center p-4 pointer-events-none">
                <div x-show="showDropdown" x-transition
                    class="relative transform bg-white text-left shadow-lg transition-all sm:my-8 w-full max-w-4xl rounded-2xl flex flex-col max-h-[85vh] overflow-hidden pointer-events-auto">
                    <div class="p-4 border-b border-gray-100 bg-white sticky top-0 z-10 shrink-0 shadow-md">
                        <div class="flex justify-between items-center mb-4">
                            <h3 id="booking-service-modal-title" class="text-xl font-bold text-sky-400">Pilih Layanan
                            </h3>
                            <button type="button" @click="showDropdown = false" aria-label="Tutup modal"
                                class="text-gray-400 hover:bg-gray-100 bg-transparent rounded-md p-0.5">
                                <svg class="w-5 h-5 stroke-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m6 18 12-12M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="m21 21-6-6m2-5a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                                </svg>
                            </div>
                            <input type="text" x-model="keyword" placeholder="Cari layanan..."
                                class="w-full h-9 border-gray-300 border pl-10 pr-10 py-2.5 rounded-lg text-sm focus:border focus:border-sky-400 outline-none transition-all shadow-sm"
                                @keydown.escape="showDropdown = false">
                            <button type="button" x-show="keyword.length > 0" @click="keyword = ''"
                                aria-label="Hapus pencarian"
                                class="absolute inset-y-0 right-0 m-2 px-0.5 rounded-lg flex items-center hover:bg-gray-100 text-gray-400 transition-colors">
                                <svg class="h-3.5 w-3.5 stroke-[2.5]" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m6 18 12-12M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="p-6 overflow-y-auto flex-1 bg-gray-50/50">
                        <template x-for="root in filteredOptions()" :key="root.id">
                            <div class="mb-6 last:mb-0">
                                <p class="font-bold text-lg text-gray-700 mb-3" x-text="root.nama_rootkategori"></p>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    <template x-for="sub in root.subkategori" :key="sub.id">
                                        <button type="button" @click="addLayanan(sub.id, sub); showDropdown = false"
                                            class="text-left border border-gray-100 hover:border-sky-400 shadow-sm hover:shadow-md transition-all rounded-xl overflow-hidden flex flex-col group bg-white">
                                            <div
                                                class="w-full h-28 bg-gray-100 flex items-center justify-center relative overflow-hidden group-hover:bg-sky-50 transition-colors">
                                                <svg class="w-8 h-8 text-gray-300 group-hover:text-sky-300 transition-colors"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                    aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.5"
                                                        d="M3 5.25A2.25 2.25 0 0 1 5.25 3h13.5A2.25 2.25 0 0 1 21 5.25v13.5A2.25 2.25 0 0 1 18.75 21H5.25A2.25 2.25 0 0 1 3 18.75V5.25Zm0 10.5 4.5-4.5a2.25 2.25 0 0 1 3.182 0l1.068 1.068m-.75.75 1.5-1.5a2.25 2.25 0 0 1 3.182 0L21 16.5M9 8.25h.008v.008H9V8.25Z" />
                                                </svg>
                                            </div>
                                            <div class="p-3 flex flex-col flex-1 w-full">
                                                <span
                                                    class="text-sm font-semibold text-gray-700 mb-1 leading-snug transition-colors"
                                                    x-text="sub.nama_subkategori"></span>
                                                <span class="text-xs font-medium text-gray-500 mt-auto pt-2"
                                                    x-text="'Rp ' + Intl.NumberFormat('id-ID').format(sub.harga)"></span>
                                            </div>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </template>
                        <p x-show="filteredOptions().length === 0" class="text-center text-sm text-gray-500 py-8">
                            Layanan tidak ditemukan.</p>
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>
