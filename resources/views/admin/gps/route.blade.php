@extends('layouts.app')
@section('title', 'GPS Route — ' . $employee->name)

@section('content')
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-bold">GPS Route: {{ $employee->name }}</h1>
        <form>
            <input type="date" name="date" value="{{ $date }}"
                class="border rounded-lg px-3 py-1.5 text-sm"
                onchange="this.form.submit()">
        </form>
    </div>

    @if($logs->count())
        <div id="map" class="w-full h-[500px] rounded-2xl overflow-hidden shadow-sm"></div>
        <p class="text-sm text-gray-500">{{ $logs->count() }} GPS points recorded on {{ $date }}</p>
    @else
        <div class="bg-white rounded-2xl p-10 text-center text-gray-400">
            No GPS data available for this date.
        </div>
    @endif
</div>

@push('scripts')
@if($logs->count())
<script>
    const GOOGLE_API_KEY = "{{ config('services.google.maps_key') }}";

    function initMap() {
        const points = @json($logs->map(fn($l) => ['lat' => (float)$l->latitude, 'lng' => (float)$l->longitude]));

        const map = new google.maps.Map(document.getElementById('map'), {
            zoom: 15,
            center: points[0],
        });

        const path = new google.maps.Polyline({
            path: points,
            geodesic: true,
            strokeColor: '#3B82F6',
            strokeOpacity: 1.0,
            strokeWeight: 3,
        });
        path.setMap(map);

        new google.maps.Marker({ position: points[0], map, label: 'IN' });
        new google.maps.Marker({ position: points[points.length - 1], map, label: 'OUT' });
    }
</script>
<script async src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.maps_key') }}&callback=initMap"></script>
@endif
@endpush
@endsection