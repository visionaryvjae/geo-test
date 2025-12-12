@extends('layouts.app')

@section('content')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <div id="map" style="height: 500px; width: 100%;"></div>

    @php
        $location = Auth::user()->location;
        // dd('latitude: '.$location->latitude, 'longitude: '.$location->longitude);

        $lat = $location->latitude;
        $lng = $location->longitude;
    @endphp

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // 1. Initialize Map
        var userLat = {{$lat}}; 
        var userLng = {{$lng}};
        
        var map = L.map('map').setView([userLat, userLng], 13); // Default view
        
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        // 2. Fetch Freelancers from your Laravel API
        // (Assuming you have the user's current lat/lng from the browser or IP package)
        

        fetch(`/api/freelancers?lat=${userLat}&lng=${userLng}&radius=50`)
            .then(response => response.json())
            .then(data => {
                data.forEach(freelancer => {
                    // 3. Add Marker for each freelancer
                    L.marker([freelancer.lat, freelancer.lng])
                        .addTo(map)
                        .bindPopup(freelancer.popup);
                });
            });
    </script>
@endsection