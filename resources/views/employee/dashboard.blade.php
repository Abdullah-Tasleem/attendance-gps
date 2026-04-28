@extends('layouts.app')
@section('title', 'My Dashboard')

@section('content')
<div class="max-w-lg mx-auto space-y-6">

    {{-- Clock Card --}}
    <div class="bg-white rounded-2xl shadow-sm p-6 text-center">
        <p class="text-sm text-gray-500 mb-1">{{ now()->format('l, d M Y') }}</p>
        <p id="live-time" class="text-4xl font-bold text-gray-800 mb-6"></p>

        {{-- Status --}}
        @if($today)
            <div class="mb-4 text-sm">
                <span class="text-gray-500">Clocked in at:</span>
                <strong class="text-green-600">{{ $today->clock_in?->format('h:i A') }}</strong>
                @if($today->clock_out)
                    &nbsp;|&nbsp;
                    <span class="text-gray-500">Clocked out at:</span>
                    <strong class="text-red-500">{{ $today->clock_out->format('h:i A') }}</strong>
                @endif
            </div>
        @endif

        {{-- Location Status --}}
        <div id="location-status" class="mb-4 text-sm text-gray-400">
            Detecting location…
        </div>

        {{-- Big Clock In / Out Button --}}
        @if(!$isClockedIn && !($today && $today->clock_out))
            <button id="btn-clock-in"
                class="w-full py-5 rounded-2xl bg-green-500 hover:bg-green-600 text-white text-xl font-bold transition"
                onclick="doClockAction('in')">
                Clock In
            </button>
        @elseif($isClockedIn)
            <button id="btn-clock-out"
                class="w-full py-5 rounded-2xl bg-red-500 hover:bg-red-600 text-white text-xl font-bold transition"
                onclick="doClockAction('out')">
                Clock Out
            </button>
        @else
            <div class="py-5 rounded-2xl bg-gray-100 text-gray-500 text-center font-medium">
                Attendance complete for today ✓
            </div>
        @endif
    </div>

    {{-- Recent History --}}
    <div class="bg-white rounded-2xl shadow-sm p-5">
        <h2 class="font-semibold text-gray-700 mb-3">Recent Attendance</h2>
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-gray-400 text-xs border-b">
                    <th class="pb-2">Date</th>
                    <th class="pb-2">In</th>
                    <th class="pb-2">Out</th>
                    <th class="pb-2">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($history->take(7) as $record)
                <tr class="text-gray-600">
                    <td class="py-2">{{ $record->date->format('d M') }}</td>
                    <td>{{ $record->clock_in?->format('h:i A') ?? '—' }}</td>
                    <td>{{ $record->clock_out?->format('h:i A') ?? '—' }}</td>
                    <td>
                        @php
                            $badges = ['present' => 'bg-green-100 text-green-700',
                                       'late'    => 'bg-yellow-100 text-yellow-700',
                                       'half_day'=> 'bg-orange-100 text-orange-700',
                                       'absent'  => 'bg-red-100 text-red-700'];
                        @endphp
                        <span class="px-2 py-0.5 rounded-full text-xs {{ $badges[$record->status] ?? '' }}">
                            {{ ucfirst(str_replace('_', ' ', $record->status)) }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <a href="{{ route('attendance.history') }}" class="block mt-3 text-xs text-blue-500 hover:underline text-right">
            View full history →
        </a>
    </div>
</div>

@push('scripts')
<script>
// Live clock
function tick() {
    const now = new Date();
    document.getElementById('live-time').textContent =
        now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
}
setInterval(tick, 1000); tick();

let currentLat = null, currentLng = null;

// Get location
if (navigator.geolocation) {
    navigator.geolocation.watchPosition(pos => {
        currentLat = pos.coords.latitude;
        currentLng = pos.coords.longitude;
        document.getElementById('location-status').innerHTML =
            `<span class="text-green-500">📍 Location detected (${currentLat.toFixed(4)}, ${currentLng.toFixed(4)})</span>`;
    }, () => {
        document.getElementById('location-status').innerHTML =
            `<span class="text-red-500">⚠ Location permission denied. Please enable GPS.</span>`;
    }, { enableHighAccuracy: true, maximumAge: 10000 });
}

function doClockAction(type) {
    if (!currentLat || !currentLng) {
        alert('Waiting for GPS location. Please allow location access.');
        return;
    }

    const url  = type === 'in' ? '/attendance/clock-in' : '/attendance/clock-out';
    const data = { latitude: currentLat, longitude: currentLng, _token: '{{ csrf_token() }}' };

    fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': data._token },
        body: JSON.stringify(data),
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            location.reload();
        } else {
            alert(res.message);
        }
    });
}

// GPS logging every 2 minutes for tracked employees
@php $tracked = auth()->user()->gps_tracking_enabled && $isClockedIn; @endphp
@if($tracked)
setInterval(() => {
    if (!currentLat || !currentLng) return;
    fetch('/attendance/log-gps', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({
            latitude: currentLat,
            longitude: currentLng,
            attendance_id: {{ $today?->id ?? 'null' }},
        })
    });
}, 120000);
@endif
</script>
@endpush
@endsection