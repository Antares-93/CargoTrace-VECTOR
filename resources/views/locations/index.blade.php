@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 bg-white dark:bg-[#121A28] border border-slate-200/80 dark:border-[#1F2C42] rounded-3xl p-5 sm:p-6 shadow-sm">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight flex items-center gap-2">
                <span data-i18n="hubs_title">Global Hubs &amp; Terminal Nodes</span>
            </h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                Strategic seaports, air freight gateways, and transit choke points (Suez, Singapore, Rotterdam).
            </p>
        </div>

        @if (auth()->check() && auth()->user()->isAdmin())
        <button onclick="openLocationModal()" 
                class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs rounded-xl shadow-md transition flex items-center gap-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Add Location Node</span>
        </button>
        @endif
    </div>

    <!-- Table & Mobile Cards of Nodes -->
    <div class="bg-white dark:bg-[#121A28] border border-slate-200/80 dark:border-[#1F2C42] rounded-3xl p-4 sm:p-5 shadow-sm">
        
        <!-- Mobile Card List (Visible on phones < md) -->
        <div class="block md:hidden space-y-3">
            @foreach($locations as $loc)
            <div class="bg-slate-50 dark:bg-[#0E1522] border border-slate-200/90 dark:border-slate-800 rounded-2xl p-4 space-y-2.5 shadow-2xs">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="font-mono font-black text-sm text-cyan-600 dark:text-cyan-400">{{ $loc->code }}</span>
                        <span class="px-2 py-0.5 rounded-full text-[9px] font-bold {{ $loc->type === 'SEAPORT' ? 'bg-cyan-100 text-cyan-800 dark:bg-cyan-950 dark:text-cyan-300' : ($loc->type === 'AIRPORT' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300') }}">
                            {{ $loc->type }}
                        </span>
                    </div>
                    <span class="text-[11px] font-mono font-bold text-slate-700 dark:text-slate-300">
                        {{ $loc->shipments_as_origin_count + $loc->shipments_as_destination_count }} Shipments
                    </span>
                </div>
                <div>
                    <div class="font-bold text-slate-900 dark:text-white text-xs">{{ $loc->name }}</div>
                    <div class="text-[11px] text-slate-500 dark:text-slate-400">{{ $loc->country }}</div>
                </div>
                <div class="pt-2 border-t border-slate-200/80 dark:border-slate-800 text-[10px] font-mono text-slate-400">
                    GPS: {{ $loc->latitude }}, {{ $loc->longitude }}
                </div>
            </div>
            @endforeach
        </div>

        <!-- Desktop Table View (Hidden on mobile < md) -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-200 dark:border-[#1E293B] text-[10px] font-mono font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-3">UN/LOCODE</th>
                        <th class="py-3 px-3">Hub Name</th>
                        <th class="py-3 px-3">Category</th>
                        <th class="py-3 px-3">Country</th>
                        <th class="py-3 px-3">Coordinates (Lat, Lng)</th>
                        <th class="py-3 px-3 text-right">Associated Shipments</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-[#182338]">
                    @foreach($locations as $loc)
                    <tr class="hover:bg-slate-50 dark:hover:bg-[#162338] transition font-mono">
                        <td class="py-3 px-3 font-bold text-cyan-600 dark:text-cyan-400">{{ $loc->code }}</td>
                        <td class="py-3 px-3 font-sans font-semibold text-slate-800 dark:text-white">{{ $loc->name }}</td>
                        <td class="py-3 px-3">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $loc->type === 'SEAPORT' ? 'bg-cyan-100 text-cyan-800 dark:bg-cyan-950 dark:text-cyan-300' : ($loc->type === 'AIRPORT' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300') }}">
                                {{ $loc->type }}
                            </span>
                        </td>
                        <td class="py-3 px-3 font-sans text-slate-700 dark:text-slate-200">{{ $loc->country }}</td>
                        <td class="py-3 px-3 text-slate-500 dark:text-slate-400">{{ $loc->latitude }}, {{ $loc->longitude }}</td>
                        <td class="py-3 px-3 text-right font-bold text-slate-800 dark:text-slate-200">
                            {{ $loc->shipments_as_origin_count + $loc->shipments_as_destination_count }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Modal: Add Location -->
<div id="modal-location" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white dark:bg-[#121A28] border border-slate-200 dark:border-[#233550] rounded-3xl max-w-lg w-full p-6 shadow-2xl space-y-4 my-auto">
        <div class="flex items-center justify-between border-b border-slate-200 dark:border-[#1E293B] pb-3">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white uppercase font-mono tracking-wider">Register Location Node</h3>
            <button type="button" onclick="closeLocationModal()" class="text-slate-400 hover:text-slate-600 dark:hover:text-white text-xl">&times;</button>
        </div>

        <form action="{{ route('locations.store') }}" method="POST" class="space-y-3.5 text-xs">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 dark:text-slate-300 mb-1">Node Code (UN/LOCODE)</label>
                    <input type="text" name="code" required placeholder="IDTPP" maxlength="10"
                           class="w-full bg-slate-50 dark:bg-[#090D15] border border-slate-200 dark:border-[#1E293B] rounded-xl px-3 py-2 text-slate-900 dark:text-white font-mono uppercase">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 dark:text-slate-300 mb-1">Hub Name</label>
                    <input type="text" name="name" id="hubNameInput" required placeholder="Tanjung Priok Terminal"
                           class="w-full bg-slate-50 dark:bg-[#090D15] border border-slate-200 dark:border-[#1E293B] rounded-xl px-3 py-2 text-slate-900 dark:text-white">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 dark:text-slate-300 mb-1">Type</label>
                    <select name="type" required class="w-full bg-slate-50 dark:bg-[#090D15] border border-slate-200 dark:border-[#1E293B] rounded-xl px-3 py-2 text-slate-900 dark:text-white">
                        <option value="SEAPORT" selected>SEAPORT</option>
                        <option value="AIRPORT">AIRPORT</option>
                        <option value="CANAL">CANAL</option>
                        <option value="INLAND_HUB">INLAND HUB</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 dark:text-slate-300 mb-1">Country</label>
                    <input type="text" name="country" id="countryInput" required placeholder="Indonesia"
                           class="w-full bg-slate-50 dark:bg-[#090D15] border border-slate-200 dark:border-[#1E293B] rounded-xl px-3 py-2 text-slate-900 dark:text-white">
                </div>
            </div>

            <!-- Interactive Map Picker + Search -->
            <div class="space-y-2 pt-1">
                <label class="block font-semibold text-slate-700 dark:text-slate-300">
                    Select Pin on Map <span class="font-normal text-slate-400">(Search, click, or drag marker)</span>
                </label>
                
                <!-- Quick Search Bar -->
                <div class="flex gap-2">
                    <input type="text" id="mapSearchInput" placeholder="Find Location(e.g.: Belawan Port, Changi Airport)..."
                           onkeydown="if(event.key==='Enter'){event.preventDefault(); searchMapLocation();}"
                           class="flex-1 bg-slate-50 dark:bg-[#090D15] border border-slate-200 dark:border-[#1E293B] rounded-xl px-3 py-1.5 text-slate-900 dark:text-white">
                    <button type="button" onclick="searchMapLocation()" id="mapSearchBtn"
                            class="px-3 py-1.5 bg-cyan-600 hover:bg-cyan-500 text-white font-bold rounded-xl transition">
                        Cari
                    </button>
                </div>

                <!-- Map Container -->
                <div id="locationPickerMap" class="w-full h-52 rounded-2xl border border-slate-200 dark:border-[#1E293B] z-0 overflow-hidden"></div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 dark:text-slate-300 mb-1">Latitude</label>
                    <input type="number" step="0.000001" name="latitude" id="latInput" required value="-6.101700"
                           class="w-full bg-slate-50 dark:bg-[#090D15] border border-slate-200 dark:border-[#1E293B] rounded-xl px-3 py-2 text-slate-900 dark:text-white font-mono">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 dark:text-slate-300 mb-1">Longitude</label>
                    <input type="number" step="0.000001" name="longitude" id="lngInput" required value="106.883300"
                           class="w-full bg-slate-50 dark:bg-[#090D15] border border-slate-200 dark:border-[#1E293B] rounded-xl px-3 py-2 text-slate-900 dark:text-white font-mono">
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-2 border-t border-slate-200 dark:border-[#1E293B]">
                <button type="button" onclick="closeLocationModal()" class="px-4 py-2 bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 rounded-xl font-semibold">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white font-bold rounded-xl shadow">Save Node</button>
            </div>
        </form>
    </div>
</div>

<!-- Leaflet CSS & JS (Aman jika belum ada di layouts.app) -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
let pickerMap = null;
let pickerMarker = null;

function initLocationPickerMap() {
    if (pickerMap) {
        pickerMap.invalidateSize();
        return;
    }

    const latInput = document.getElementById('latInput');
    const lngInput = document.getElementById('lngInput');

    const startLat = parseFloat(latInput.value) || -6.101700;
    const startLng = parseFloat(lngInput.value) || 106.883300;

    pickerMap = L.map('locationPickerMap').setView([startLat, startLng], 5);

    // OpenStreetMap Tile Layer - 100% Free, NO API Key watermark
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(pickerMap);

    pickerMarker = L.marker([startLat, startLng], { draggable: true }).addTo(pickerMap);

    function setCoordinates(lat, lng) {
        latInput.value = lat.toFixed(6);
        lngInput.value = lng.toFixed(6);
    }

    // 1. Klik di mana saja pada map
    pickerMap.on('click', function (e) {
        pickerMarker.setLatLng(e.latlng);
        setCoordinates(e.latlng.lat, e.latlng.lng);
    });

    // 2. Geser (drag) pin marker
    pickerMarker.on('dragend', function () {
        const pos = pickerMarker.getLatLng();
        setCoordinates(pos.lat, pos.lng);
    });

    // 3. Jika diketik manual di input Latitude / Longitude
    function syncFromInputs() {
        const lat = parseFloat(latInput.value);
        const lng = parseFloat(lngInput.value);
        if (!isNaN(lat) && !isNaN(lng)) {
            pickerMarker.setLatLng([lat, lng]);
            pickerMap.panTo([lat, lng]);
        }
    }
    latInput.addEventListener('change', syncFromInputs);
    lngInput.addEventListener('change', syncFromInputs);
}

function openLocationModal() {
    document.getElementById('modal-location').classList.remove('hidden');
    setTimeout(() => {
        initLocationPickerMap();
        pickerMap.invalidateSize();
    }, 100);
}

function closeLocationModal() {
    document.getElementById('modal-location').classList.add('hidden');
}

// Fitur Cari Lokasi menggunakan Nominatim (OpenStreetMap Gratis)
async function searchMapLocation() {
    const query = document.getElementById('mapSearchInput').value.trim();
    const btn = document.getElementById('mapSearchBtn');
    if (!query) return;

    btn.textContent = '...';
    btn.disabled = true;

    try {
        const res = await fetch(`https://nominatim.openstreetmap.org/search?format=json&limit=1&q=${encodeURIComponent(query)}`);
        const data = await res.json();

        if (data && data.length > 0) {
            const lat = parseFloat(data[0].lat);
            const lon = parseFloat(data[0].lon);

            pickerMap.setView([lat, lon], 13);
            pickerMarker.setLatLng([lat, lon]);
            document.getElementById('latInput').value = lat.toFixed(6);
            document.getElementById('lngInput').value = lon.toFixed(6);
        } else {
            alert('Lokasi tidak ditemukan. Coba kata kunci yang lebih umum (misal: nama pelabuhan atau kota).');
        }
    } catch (err) {
        alert('Gagal mencari lokasi. Pastikan koneksi internet aktif.');
    } finally {
        btn.textContent = 'Cari';
        btn.disabled = false;
    }
}
</script>
@endsection