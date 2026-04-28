@extends('layouts.app')
@section('title', 'Manage Locations')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-bold">Clock-in Locations</h1>
        <button onclick="openModal()" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
            + New Location
        </button>
    </div>

    <div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-100">
        <table class="w-full text-left">
            <thead class="bg-gray-50 text-xs font-semibold text-gray-500 uppercase tracking-wider border-b border-gray-100">
                <tr>
                    <th class="px-6 py-4">Name</th>
                    <th class="px-6 py-4">Coordinates</th>
                    <th class="px-6 py-4 text-center">Radius (m)</th>
                    <th class="px-6 py-4 text-center">Employees</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($locations as $loc)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 font-medium text-gray-800">{{ $loc->name }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500 font-mono">{{ $loc->latitude }}, {{ $loc->longitude }}</td>
                    <td class="px-6 py-4 text-center text-sm">{{ $loc->radius_meters }}m</td>
                    <td class="px-6 py-4 text-center text-sm font-medium text-blue-600 bg-blue-50/50 rounded-lg">{{ $loc->employees_count }}</td>
                    <td class="px-6 py-4 text-right">
                        <form action="{{ route('admin.locations.destroy', $loc) }}" method="POST" class="inline" onsubmit="return confirm('Delete this location?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-medium">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-400">No locations added yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Simple Modal for Adding Location --}}
<div id="locModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg overflow-hidden border border-gray-100">
        <form action="{{ route('admin.locations.store') }}" method="POST">
            @csrf
            <div class="p-6 space-y-4">
                <div class="flex justify-between items-center">
                    <h2 class="text-lg font-bold text-gray-800">Add New Location</h2>
                    <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-gray-600">✕</button>
                </div>
                
                <div class="space-y-1">
                    <label class="text-xs font-semibold text-gray-500 uppercase">Location Name</label>
                    <input type="text" name="name" required placeholder="e.g. Main Office" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-xs font-semibold text-gray-500 uppercase">Latitude</label>
                        <input type="text" id="lat" name="latitude" required class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-50 font-mono" readonly>
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-semibold text-gray-500 uppercase">Longitude</label>
                        <input type="text" id="lng" name="longitude" required class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-50 font-mono" readonly>
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="text-xs font-semibold text-gray-500 uppercase">Radius (meters)</label>
                    <input type="number" name="radius_meters" value="100" min="10" max="5000" required class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <div id="map-picker" class="w-full h-56 rounded-xl border border-gray-200 shadow-inner"></div>
                <p class="text-xs text-gray-400 italic">Click on the map to set the center point.</p>
            </div>
            <div class="bg-gray-50 px-6 py-4 flex justify-end gap-3 border-t border-gray-100">
                <button type="button" onclick="closeModal()" class="text-sm font-medium text-gray-500 px-4 py-2 hover:bg-gray-100 rounded-lg transition-colors">Cancel</button>
                <button type="submit" class="bg-blue-600 text-white rounded-lg px-6 py-2 text-sm font-medium hover:bg-blue-700 shadow-sm transition-colors">Save Location</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    let map, marker;
    function openModal() {
        document.getElementById('locModal').classList.remove('hidden');
        setTimeout(() => {
            if (!map) {
                // Initialize map
                map = L.map('map-picker').setView([20, 0], 2);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(map);

                map.on('click', function(e) {
                    setMarker(e.latlng.lat, e.latlng.lng);
                });

                // Try to center on user's current location
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(p => {
                        const userLat = p.coords.latitude;
                        const userLng = p.coords.longitude;
                        map.setView([userLat, userLng], 15);
                        setMarker(userLat, userLng);
                    }, () => {
                        console.log("Geolocation permission denied.");
                    });
                }
            } else {
                map.invalidateSize();
            }
        }, 200);
    }
    
    function closeModal() { 
        document.getElementById('locModal').classList.add('hidden'); 
    }
    
    function setMarker(lat, lng) {
        if (marker) map.removeLayer(marker);
        marker = L.marker([lat, lng]).addTo(map);
        document.getElementById('lat').value = lat.toFixed(7);
        document.getElementById('lng').value = lng.toFixed(7);
    }
</script>
@endpush