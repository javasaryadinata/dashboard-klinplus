<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Klin+ | Booking Form</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app-booking-form.css', 'resources/js/app.js'])
    <script type="module" src="https://unpkg.com/cally"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<!-- Floating WhatsApp Button -->
<a href="https://wa.me/6281331155778" title="Chat Admin di WhatsApp"
    class="fixed z-50 bottom-6 right-6 bg-green-500 hover:bg-green-600 text-white rounded-full shadow-lg px-5 py-3 flex items-center gap-2 transition duration-300"
    target="_blank" rel="noopener noreferrer" aria-label="Tanya admin melalui WhatsApp">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 shrink-0" fill="currentColor" viewBox="0 0 24 24">
        <path
            d="M20.52 3.48A11.85 11.85 0 0012 0C5.37 0 0 5.37 0 12a11.9 11.9 0 001.7 6.14L0 24l6.14-1.7A11.9 11.9 0 0012 24c6.63 0 12-5.37 12-12a11.85 11.85 0 00-3.48-8.52zM12 22a9.94 9.94 0 01-5.1-1.42l-.37-.22-3.64.98.97-3.53-.24-.37A9.93 9.93 0 1122 12a10 10 0 01-10 10zm5.64-7.29c-.29-.15-1.7-.84-1.96-.93s-.45-.15-.64.15-.74.93-.91 1.12-.34.22-.63.07a8.08 8.08 0 01-2.37-1.46 8.4 8.4 0 01-1.56-1.94c-.16-.28-.02-.43.12-.58s.29-.34.43-.52a1.94 1.94 0 00.29-.49.53.53 0 00-.02-.52c-.07-.14-.63-1.52-.87-2.09-.23-.56-.47-.49-.64-.5h-.54a1 1 0 00-.7.34A2.94 2.94 0 006 9.73a5.18 5.18 0 001.1 3.1 11.44 11.44 0 004.36 3.73 11.35 11.35 0 002.32.68c.98.1 1.87.06 2.58-.12a1.76 1.76 0 001.17-.81 2.17 2.17 0 00.16-1.01c-.06-.12-.25-.2-.54-.34z" />
    </svg>
    <span class="text-sm font-semibold">Tanya admin</span>
</a>

{{-- Body Form --}}

<body x-data="BookingForm()" :class="{ 'overflow-hidden': showBookingDetail || showSuccessModal }"
    class="flex justify-center bg-gray-100 font-poppins">
    <div class="w-full mx-8 max-w-5xl my-8 p-8 bg-white rounded-3xl shadow-lg ">
        <h1 class="mb-8">Booking Order Form</h1>


        <form method="POST" action="{{ route('booking.form.submit') }}" x-ref="bookingForm"
            @submit.prevent="submitForm" @keydown.enter.prevent>
            @csrf

            {{-- Form Informasi Personal --}}
            <h3 class="mb-2">Informasi Personal</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="grid grid-flow-row auto-rows-max gap-6">
                    <div>
                        <label>
                            <span class="bodytext-dark after:ml-0.5 after:text-red-500 after:content-['*'] ...">Nama
                                Lengkap</span>
                            <input type="text" name="nama_lengkap" x-model="form.nama_lengkap"
                                placeholder="Nama Lengkap"
                                class="mt-2 w-full h-9 bg-white border border-gray-300 px-3 rounded-lg text-sm text-gray-700 placeholder-gray-400 focus:border focus:border-sky-400 outline-none transition-all"
                                required>
                            @error('nama_lengkap')
                                <span class="text-sm text-red-600">{{ $message }}</span>
                            @enderror
                        </label>
                    </div>
                    <div>
                        <label>
                            <span class="bodytext-dark after:ml-0.5 after:text-red-500 after:content-['*'] ...">Nomor
                                Whatsapp</span>
                            <input type="text" name="whatsapp" x-model="form.whatsapp" placeholder="e.g 081234567890"
                                class="mt-2 w-full h-9 bg-white border border-gray-300 px-3 rounded-lg text-sm text-gray-700 placeholder-gray-400 focus:border focus:border-sky-400 outline-none transition-all"
                                required>
                            @error('whatsapp')
                                <span class="text-sm text-red-600">{{ $message }}</span>
                            @enderror
                        </label>
                    </div>
                    <div>
                        <label>
                            <span
                                class="bodytext-dark after:ml-0.5 after:text-red-500 after:content-['*'] ...">Kota</span>
                        </label>
                        <input type="hidden" name="kota" :value="form.kota_id" required>
                        <div class="mt-2 relative w-full min-w-0" x-data="{ open: false, search: '' }"
                            @click.away="open = false; search = ''">
                            <div @click="open = true; $nextTick(() => $el.querySelector('input').focus())"
                                class="w-full h-9 bg-white border border-gray-300 px-3 rounded-lg text-sm flex items-center justify-between cursor-pointer transition-all hover:bg-gray-50 min-w-0"
                                :class="open ? 'border border-sky-400' : ''">
                                <span x-show="!open && form.kota_id"
                                    class="truncate block flex-1 min-w-0 text-left pr-2 text-gray-700"
                                    x-text="form.nama_kota"></span>

                                <span x-show="!open && !form.kota_id"
                                    class="truncate block flex-1 min-w-0 text-left pr-2 text-gray-400">Pilih
                                    Kota</span>

                                <input type="text" x-show="open" x-model="search" placeholder="Cari kota..."
                                    class="flex-1 min-w-0 w-full bg-transparent outline-none text-gray-700 placeholder-gray-400"
                                    @click.stop @keydown.escape="open = false; search = ''" />

                                <div class="flex items-center gap-1.5 shrink-0">
                                    <button type="button" x-show="open && search.length > 0" @click.stop="search = ''"
                                        class="rounded-lg hover:bg-gray-200 text-gray-400 transition-colors">
                                        <x-lucide-x class="w-3.5 h-3.5 stroke-current stroke-[1.8]" />
                                    </button>
                                    <x-lucide-chevron-down
                                        class="w-4 h-4 text-gray-400 transition-transform duration-200"
                                        x-bind:class="open ? 'rotate-180' : ''" />
                                </div>
                            </div>

                            <div x-show="open" x-transition.opacity.duration.200ms style="display: none;"
                                class="absolute left-0 top-full z-50 w-full p-2 shadow-xl bg-white border border-gray-100 rounded-lg mt-1">
                                <ul class="max-h-56 overflow-y-auto flex flex-col p-0 gap-1">
                                    <template
                                        x-for="k in kotaOptions.filter(item => item.nama_kota.toLowerCase().includes(search.toLowerCase()))"
                                        :key="k.id_kota">
                                        <li>
                                            <a href="#"
                                                @click.prevent="updateNamaKota(k.id_kota); open = false; search = ''"
                                                class="flex items-center px-3 py-2 hover:bg-slate-50 rounded-lg cursor-pointer transition-colors">
                                                <span class="font-medium text-gray-700 text-sm"
                                                    x-text="k.nama_kota"></span>
                                            </a>
                                        </li>
                                    </template>
                                    <li
                                        x-show="kotaOptions.filter(item => item.nama_kota.toLowerCase().includes(search.toLowerCase())).length === 0">
                                        <span
                                            class="block text-center italic text-gray-400 py-4 text-sm pointer-events-none">Kota
                                            tidak ditemukan</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        @error('id_kota')
                            <span class="text-sm text-red-600">{{ $message }}</span>
                        @enderror
                    </div>
                    <div x-data="{
                        mapOpen: false,
                        mapInstance: null,
                        marker: null,
                        lat: -7.2575,
                        lng: 112.7521,
                        searchQuery: '',
                        searchResults: [],
                        isSearching: false,
                        isLocating: false,
                        openMapModal() {
                            this.mapOpen = true;
                            this.$nextTick(() => {
                                if (!this.mapInstance) {
                                    this.mapInstance = L.map('leafletMap').setView([this.lat, this.lng], 13);
                                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                        attribution: '&copy; OpenStreetMap'
                                    }).addTo(this.mapInstance);
                    
                                    this.marker = L.marker([this.lat, this.lng], { draggable: true }).addTo(this.mapInstance);
                                    this.marker.on('dragend', (e) => {
                                        const pos = e.target.getLatLng();
                                        this.lat = pos.lat;
                                        this.lng = pos.lng;
                                    });
                                    this.mapInstance.on('click', (e) => {
                                        this.setCoordinates(e.latlng.lat, e.latlng.lng);
                                    });
                                } else {
                                    setTimeout(() => this.mapInstance.invalidateSize(), 150);
                                }
                            });
                        },
                        setCoordinates(newLat, newLng, zoom = null) {
                            this.lat = newLat;
                            this.lng = newLng;
                            if (this.marker) this.marker.setLatLng([newLat, newLng]);
                            if (this.mapInstance) {
                                if (zoom) this.mapInstance.setView([newLat, newLng], zoom);
                                else this.mapInstance.panTo([newLat, newLng]);
                            }
                        },
                        async searchLocation() {
                            if (!this.searchQuery.trim()) return;
                            this.isSearching = true;
                            try {
                                const res = await fetch(`https://nominatim.openstreetmap.org/search?format=json&countrycodes=id&limit=5&q=${encodeURIComponent(this.searchQuery)}`);
                                this.searchResults = await res.json();
                            } catch (e) {
                                this.searchResults = [];
                            } finally {
                                this.isSearching = false;
                            }
                        },
                        useMyLocation() {
                            if (!navigator.geolocation) return alert('Browser tidak mendukung geolokasi.');
                            this.isLocating = true;
                            navigator.geolocation.getCurrentPosition(
                                (pos) => {
                                    this.setCoordinates(pos.coords.latitude, pos.coords.longitude, 16);
                                    this.isLocating = false;
                                },
                                () => {
                                    alert('Gagal mengambil lokasi. Pastikan izin lokasi diaktifkan.');
                                    this.isLocating = false;
                                }
                            );
                        },
                        confirmLocation() {
                            this.form.maps = `https://www.google.com/maps?q=${this.lat.toFixed(6)},${this.lng.toFixed(6)}`;
                            this.mapOpen = false;
                        }
                    }">
                        <label>
                            <span class="bodytext-dark">Lokasi Google Maps</span>
                        </label>
                        <div class="mt-2 flex gap-2">
                            <input type="url" name="maps" x-model="form.maps"
                                placeholder="Link Lokasi Google Maps"
                                class="w-full h-9 bg-white border border-gray-300 px-3 rounded-lg text-sm text-gray-700 placeholder-gray-400 focus:border focus:border-sky-400 outline-none transition-all">
                            <button type="button" @click="openMapModal()"
                                class="h-9 px-3 bg-sky-400 hover:bg-sky-500 text-white rounded-lg text-sm font-medium transition-colors flex items-center gap-1.5 shrink-0 cursor-pointer">
                                <x-lucide-map-pin class="w-4 h-4" />
                                <span class="hidden sm:inline">Pilih di Peta</span>
                            </button>
                        </div>
                        @error('maps')
                            <span class="text-sm text-red-600">{{ $message }}</span>
                        @enderror

                        <template x-teleport="body">
                            <div x-show="mapOpen" style="display: none;"
                                class="fixed inset-0 z-100 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs"
                                @keydown.escape.window="mapOpen = false">
                                <div @click.away="mapOpen = false"
                                    class="bg-white rounded-2xl shadow-2xl w-full max-w-xl p-5 space-y-4">
                                    <div class="flex items-center justify-between">
                                        <h4 class="text-lg font-semibold text-sky-400">Pilih Lokasi di Peta</h4>
                                        <button type="button" @click="mapOpen = false"
                                            class="p-1 text-gray-400 hover:bg-gray-100 rounded-md cursor-pointer">
                                            <x-lucide-x class="w-5 h-5" />
                                        </button>
                                    </div>

                                    <div class="flex gap-2">
                                        <div class="relative flex-1">
                                            <input type="text" x-model="searchQuery"
                                                @keydown.enter.prevent="searchLocation()"
                                                placeholder="Cari nama jalan, kecamatan, atau kota..."
                                                class="w-full h-9 bg-white border border-gray-300 px-3 rounded-lg text-sm text-gray-700 placeholder-gray-400 focus:border focus:border-sky-400 outline-none">
                                        </div>
                                        <button type="button" @click="searchLocation()" :disabled="isSearching"
                                            class="h-9 px-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm font-medium transition-colors cursor-pointer">
                                            <span x-text="isSearching ? 'Mencari...' : 'Cari'"></span>
                                        </button>
                                        <button type="button" @click="useMyLocation()" :disabled="isLocating"
                                            class="h-9 px-3 bg-sky-50 hover:bg-sky-100 text-sky-400 border border-sky-400/30 rounded-lg text-sm font-medium transition-colors flex items-center gap-1 cursor-pointer shrink-0">
                                            <x-lucide-locate-fixed class="w-4 h-4" />
                                            <span x-text="isLocating ? 'Mencari...' : 'Lokasi Saya'"></span>
                                        </button>
                                    </div>

                                    <div x-show="searchResults.length > 0"
                                        class="max-h-32 overflow-y-auto border border-gray-200 rounded-lg divide-y divide-gray-100 text-xs">
                                        <template x-for="item in searchResults" :key="item.place_id">
                                            <button type="button"
                                                @click="setCoordinates(parseFloat(item.lat), parseFloat(item.lon), 16); searchResults = []"
                                                class="w-full text-left px-3 py-2 hover:bg-slate-50 text-gray-700 cursor-pointer"
                                                x-text="item.display_name"></button>
                                        </template>
                                    </div>

                                    <div id="leafletMap" class="w-full h-72 rounded-xl border border-gray-200 z-10">
                                    </div>

                                    <div class="flex items-center justify-between gap-2 pt-1">
                                        <p class="text-xs text-gray-400 truncate">
                                            Geser pin atau klik peta untuk menentukan titik lokasi.
                                        </p>
                                        <button type="button" @click="confirmLocation()"
                                            class="h-9 px-4 bg-sky-400 hover:bg-sky-500 text-white rounded-lg text-sm font-medium transition-colors shrink-0 cursor-pointer">
                                            Gunakan Lokasi Ini
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                    <div>
                        <label class="block font-medium text-dark-grey">Catatan</label>
                        <textarea name="catatan" x-model="form.catatan" placeholder="Catatan alamat untuk petugas"
                            class="mt-2 w-full min-h-24 bg-white border border-gray-300 px-3 py-2 rounded-lg text-sm text-gray-700 placeholder-gray-400 focus:border focus:border-sky-400 outline-none transition-all"></textarea>
                        @error('catatan')
                            <span class="text-sm text-red-600">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="grid grid-flow-row auto-rows-max gap-6">
                    <div>
                        <label>
                            <span
                                class="bodytext-dark after:ml-0.5 after:text-red-500 after:content-['*'] ...">Email</span>
                            <input type="email" name="email" x-model="form.email" placeholder="Email"
                                class="mt-2 w-full h-9 bg-white border border-gray-300 px-3 rounded-lg text-sm text-gray-700 placeholder-gray-400 focus:border focus:border-sky-400 outline-none transition-all"
                                required>
                            @error('email')
                                <span class="text-sm text-red-600">{{ $message }}</span>
                            @enderror
                        </label>
                    </div>
                    <div>
                        <label>
                            <span class="bodytext-dark after:ml-0.5 after:text-red-500 after:content-['*'] ...">Alamat
                                Lengkap</span>
                            <textarea name="alamat" x-model="form.alamat" placeholder="Alamat Lengkap"
                                class="mt-2 w-full min-h-24 bg-white border border-gray-300 px-3 py-2 rounded-lg text-sm text-gray-700 placeholder-gray-400 focus:border focus:border-sky-400 outline-none transition-all"
                                required></textarea>
                            @error('alamat')
                                <span class="text-sm text-red-600">{{ $message }}</span>
                            @enderror
                        </label>
                    </div>
                </div>
            </div>

            {{-- Form Informasi Order --}}
            <h3 class="mb-2">Informasi Order</h3>

            <div class="grid grid-flow-row auto-rows-max">
                <div class="flex flex-col md:flex-row space-y-6 md:space-x-6">
                    <div class="w-full md:w-64">
                        <label>
                            <span class="bodytext-dark after:ml-0.5 after:text-red-500 after:content-['*'] ...">Tanggal
                                Pengerjaan</span>
                        </label>
                        <div class="mt-2 relative" x-data="{
                            open: false,
                            displayDate: '',
                            formatDate(val) {
                                if (!val) return '';
                                const [y, m, d] = val.split('-');
                                const date = new Date(y, m - 1, d);
                                return new Intl.DateTimeFormat('id-ID', {
                                    day: '2-digit',
                                    month: 'long',
                                    year: 'numeric'
                                }).format(date);
                            },
                            init() {
                                if (this.form.tanggal) {
                                    this.displayDate = this.formatDate(this.form.tanggal);
                                }
                                this.$watch('form.tanggal', val => {
                                    this.displayDate = this.formatDate(val);
                                });
                            }
                        }">
                            <input type="hidden" x-ref="tanggal" name="tanggal" :value="form.tanggal" required>

                            <div class="relative" @click="open = !open">
                                <div
                                    class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                    <x-lucide-calendar class="h-4 w-4" />
                                </div>
                                <input type="text" readonly x-model="displayDate"
                                    placeholder="Pilih tanggal pengerjaan"
                                    class="w-full h-9 bg-white border border-gray-300 pl-9 pr-3 rounded-lg text-sm text-gray-700 placeholder-gray-400 focus:border focus:border-sky-400 outline-none transition-all cursor-pointer">
                            </div>

                            <div x-show="open" @click.away="open = false" x-transition.opacity.duration.150ms
                                style="display: none;" class="absolute left-0 mt-1.5 z-50">
                                <calendar-date
                                    class="cally bg-white border border-gray-200 shadow-lg rounded-xl text-sm"
                                    locale="id-ID" :min="minDate()" :value="form.tanggal"
                                    @change="
                                        form.tanggal = $event.target.value;
                                        displayDate = formatDate(form.tanggal);
                                        open = false;
                                    ">
                                    <svg aria-label="Previous" class="fill-current size-4" slot="previous"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                        <path fill="currentColor" d="M15.75 19.5 8.25 12l7.5-7.5"></path>
                                    </svg>
                                    <svg aria-label="Next" class="fill-current size-4" slot="next"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                        <path fill="currentColor" d="m8.25 4.5 7.5 7.5-7.5 7.5"></path>
                                    </svg>
                                    <calendar-month></calendar-month>
                                </calendar-date>
                            </div>
                        </div>
                        @error('tanggal')
                            <span class="text-sm text-red-600">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="w-full md:w-64">
                        <label>
                            <span class="bodytext-dark after:ml-0.5 after:text-red-500 after:content-['*'] ...">Jam
                                Pengerjaan</span>
                        </label>
                        <div class="mt-2 relative" x-data="{
                            open: false,
                            selectedHour: '09',
                            selectedMinute: '00',
                            hours: Array.from({ length: 24 }, (_, i) => String(i).padStart(2, '0')),
                            minutes: Array.from({ length: 12 }, (_, i) => String(i * 5).padStart(2, '0')),
                            syncParts(val) {
                                if (val && val.includes(':')) {
                                    const [h, m] = val.split(':');
                                    this.selectedHour = h.padStart(2, '0');
                                    this.selectedMinute = m.padStart(2, '0');
                                }
                            },
                            init() {
                                this.syncParts(this.form.waktu);
                                this.$watch('form.waktu', val => this.syncParts(val));
                            },
                            updateTime(closeAfter = false) {
                                this.form.waktu = `${this.selectedHour}:${this.selectedMinute}`;
                                if (closeAfter) this.open = false;
                            }
                        }">
                            <input type="hidden" name="waktu" :value="form.waktu" required>

                            <div class="relative" @click="open = !open">
                                <div
                                    class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                    <x-lucide-clock class="h-4 w-4" />
                                </div>
                                <input type="text" readonly x-model="form.waktu"
                                    placeholder="Pilih jam pengerjaan"
                                    class="w-full h-9 bg-white border border-gray-300 pl-9 pr-3 rounded-lg text-sm text-gray-700 placeholder-gray-400 focus:border focus:border-sky-400 outline-none transition-all cursor-pointer">
                            </div>

                            <div x-show="open" @click.away="open = false" x-transition.opacity.duration.150ms
                                style="display: none;"
                                class="absolute left-0 mt-1.5 z-50 w-52 bg-white border border-gray-200 shadow-lg rounded-xl p-2">
                                <div class="grid grid-cols-2 gap-1.5 text-center text-xs">
                                    <div>
                                        <div class="font-medium text-gray-400 pb-1 border-b border-gray-100 mb-1">Jam
                                        </div>
                                        <div class="max-h-44 overflow-y-auto space-y-0.5 pr-1">
                                            <template x-for="h in hours" :key="h">
                                                <button type="button" @click="selectedHour = h; updateTime(false)"
                                                    :class="selectedHour === h && form.waktu ?
                                                        'bg-sky-400 text-white font-medium' :
                                                        'text-gray-700 hover:bg-gray-100'"
                                                    class="w-full py-1.5 rounded-md transition-colors cursor-pointer"
                                                    x-text="h"></button>
                                            </template>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="font-medium text-gray-400 pb-1 border-b border-gray-100 mb-1">Menit
                                        </div>
                                        <div class="max-h-44 overflow-y-auto space-y-0.5 pr-1">
                                            <template x-for="m in minutes" :key="m">
                                                <button type="button" @click="selectedMinute = m; updateTime(true)"
                                                    :class="selectedMinute === m && form.waktu ?
                                                        'bg-sky-400 text-white font-medium' :
                                                        'text-gray-700 hover:bg-gray-100'"
                                                    class="w-full py-1.5 rounded-md transition-colors cursor-pointer"
                                                    x-text="m"></button>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 md:mt-0">
                    <div class="mb-4">
                        <label>
                            <span class="bodytext-dark after:ml-0.5 after:text-red-500 after:content-['*'] ...">Pilih
                                Layanan</span>
                            <p class="text-sm text-gray-500 mb-2">Bisa pilih lebih dari 1 layanan</p>
                        </label>

                        {{-- Dropdown Layanan --}}
                        @include('form.partials.dropdown-layanan')

                        @error('layanan')
                            <span class="text-sm text-red-600">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-4">
                        <template x-for="(layanan, index) in selectedLayanan" :key="layanan.id">
                            <div
                                class="px-5 py-2 bg-white border border-gray-100 rounded-xl shadow-sm hover:shadow-md transition-all duration-300 relative group min-w-0 flex flex-col items-start min-h-31.25">
                                <button type="button" @click="removeLayanan(layanan.id)"
                                    class="absolute top-2 right-2 text-gray-500 hover:bg-gray-200 rounded-md">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.4" stroke="currentColor" class="size-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M6 18 18 6M6 6l12 12" />
                                    </svg>
                                </button>
                                <p class="font-semibold text-sky-400 md:mr-6" x-text="layanan.nama_rootkategori"></p>
                                <h4 class="bodytext-dark-sm mb-4" x-text="layanan.nama_subkategori"></h4>
                                <p class="mt-auto bodytext-dark"
                                    x-text="'Rp. ' + Intl.NumberFormat('id-ID').format(layanan.harga)"></p>
                            </div>
                        </template>
                    </div>

                    <template x-for="(layanan, index) in selectedLayanan" :key="layanan.id">
                        <input type="hidden" name="layanan[]" :value="layanan.id">
                    </template>
                </div>
                <div class="max-w-full md:max-w-48 mb-2">
                    <label>
                        <span class="bodytext-dark after:ml-0.5">Kode Promo</span>
                        <input type="text" name="promo" x-model="form.promo" @change="checkPromoCode"
                            placeholder="Kode Promo"
                            class="mt-2 w-full h-9 bg-white border border-gray-300 px-3 rounded-lg text-sm text-gray-700 placeholder-gray-400 focus:border focus:border-sky-400 outline-none transition-all">
                    </label>
                </div>
            </div>

            {{-- Button Booking Sekarang --}}
            <button type="button" @click="openBookingDetail"
                class="w-full mt-8 px-6 py-2 bg-sky-400 text-white rounded-lg hover:bg-sky-500 disabled:bg-gray-300 disabled:cursor-not-allowed">
                <span x-show="!isLoading" x-cloak>Booking Sekarang</span>
                <span x-show="isLoading" x-cloak class="flex items-center justify-center">
                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                            stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                    </svg>
                    Memproses...
                </span>
            </button>

            {{-- Debug Bypass Validation --}}
            {{-- <button type="button" class="mt-4 underline text-sm text-gray-500"
                    @click="debugBypassValidation = true; openBookingDetail()">
                    [Test Pop-Up] Buka Booking Detail tanpa isi form
                </button> --}}

            {{-- Modal Booking Detail --}}
            @include('form.partials.modal-booking-detail')

            {{-- Modal Success Booking --}}
            @include('form.partials.modal-success')
        </form>

    </div>
    <script type="application/json" id="layanan-data">
            {!! json_encode($layanan) !!}
        </script>
    <script type="application/json" id="kota-data">
            {!! json_encode($kota) !!}
        </script>
</body>

</html>
