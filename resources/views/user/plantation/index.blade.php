@extends('layouts.user.app')

@section('title', 'WimsNift | Plantations')

@section('content')
    {{-- CONTAINER --}}
    <div class="container-fluid p-0">
        <div class="row  m-0 mt-5" id="map-wrapper" style="height: 100vh;">
            
            <livewire:plantation /> 
        </div>
    </div>
    {{-- End CONTAINER --}}
@endsection
@section('script')
    <script
        src="https://maps.googleapis.com/maps/api/js?key={{ config('app.google_maps_api_key') }}&libraries=places&callback=initMap"
        defer></script>

        <script>
            async function initMap() {
               const { Map } = await google.maps.importLibrary("maps");
               const { AdvancedMarkerElement, PinElement } = await google.maps.importLibrary("marker",);
               const map = new Map(document.getElementById('map'), {
                   center: {
                       lat: 0,
                       lng: 0
                   }, // Default center before geolocation
                   zoom: 15,
                   mapId: 'd32cffbe9cbec241'
               });
   
               infoWindow = new google.maps.InfoWindow();
   
               let marker = null;
               const input = document.getElementById('location');
               const latitude = document.getElementById('latitude');
               const longitude = document.getElementById('longitude');
               const c = { lat: 16.5662, lng: 121.2626 };
               const defaultBounds = {
                   north: c.lat + 0.1,
                   south: c.lat - 0.1,
                   east: c.lng + 0.1,
                   west: c.lng - 0.1,
               };
               const options = {
                   bounds: defaultBounds,
                   componentRestrictions: { country: "ph" },
                   fields: ["address_components", "geometry", "icon", "name"],
                   strictBounds: false,
               };        
   
                const userLocation = {
                    // lat: parseFloat('15.218756272703734'),
                    // lng: parseFloat('120.70044596147004'),
                    lat: 15.218756272703734,
                    lng: 120.70044596147004,
                };

                // infoWindow.setPosition(userLocation);
                // infoWindow.setContent("Location found.");
                // infoWindow.open(map);
                map.setCenter(userLocation);
   

               window.addEventListener('contentChanged', (e) => {
                const geocoder = new google.maps.Geocoder();
                const location = {
                    // lat: parseFloat('15.218756272703734'),
                    // lng: parseFloat('120.70044596147004'),
                    lat: parseFloat(e.detail.lng),
                    lng: parseFloat(e.detail.lat),
                };
                geocoder.geocode({
                       location
                   });

                   marker = new AdvancedMarkerElement({
                            map,
                            position: location,
                            gmpDraggable: false, // Make the marker draggable
                            title:'Your pinned location'
                        });

                   map.setCenter(location);


                });
           }
       </script>
@endsection
