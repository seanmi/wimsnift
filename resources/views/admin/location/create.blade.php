@extends('layouts.admin.app')

@section('title', 'Admin | Create Location')

@section('content')

    {{-- CONTAINER --}}
    <div class="container-fluid py-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.locations.index') }}">
                        All Locations
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    Register Plant
                </li>
            </ol>
        </nav>
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <br>
                                @include('layouts.includes.alert')
                                <form action="{{ route('admin.locations.store') }}" method="post" id="location_form" enctype="multipart/form-data">
                                    @csrf

                                    <div id="map" style="height: 250px;"></div><br>
                                    <input type="hidden" name="plant_uniqid" value="{{uniqid()}}">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Select Species</label>
                                        <select class="form-control" name="specie_id" id="specie_id">
                                            <option  value="" selected></option>
                                            @foreach ($species as $s)
                                                <option value="{{$s->id}}">{{$s->generic_name}} ({{$s->scientific_name}})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    

                                    {{-- <div class="form-group mb-3">
                                        <label class="form-label">Location Name</label>
                                        <input class="form-control" type="text" name="name" id="location_name" readonly>
                                    </div> --}}

                                    <div class="form-group mb-3">
                                        <label class="form-label">Select Location <button type="button" class="btn btn-danger btn-sm" onclick="initMap()">Refresh location</button></label>
                                        <input class="form-control" type="text" name="name" id="location">
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="form-label">Latitude *</label>
                                        <input class="form-control" type="number" step="0.00000000001" name="latitude"
                                            id="latitude" required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="form-label">Longitude *</label>
                                        <input class="form-control" type="number" step="0.00000000001" name="longitude"
                                            id="longitude" required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <input type="file" class="form-control " name="image" accept="image/*">
                                    </div>


                                    <div class="form-group">
                                        <button type="button" class="btn btn-primary"
                                            onclick="promptStore(event, '#location_form')">Submit</button>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- End CONTAINER --}}

@endsection


@section('script')
    <script
        src="https://maps.googleapis.com/maps/api/js?key={{ config('app.google_maps_api_key') }}&libraries=places&callback=initMap"
        async defer></script>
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
            const autocomplete = new google.maps.places.Autocomplete(input, options);

            // Get the user's current location
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (position) => {


                        // User live location
                        // const userLocation = {
                        //     lat: parseFloat(position.coords.latitude),
                        //     lng: parseFloat(position.coords.longitude),
                        // };


                        const userLocation = {
                            // lat: parseFloat('15.218756272703734'),
                            // lng: parseFloat('120.70044596147004'),
                            lat: position.coords.latitude,
                            lng: position.coords.longitude,
                        };

                        // infoWindow.setPosition(userLocation);
                        // infoWindow.setContent("Location found.");
                        // infoWindow.open(map);
                         map.setCenter(userLocation);


                        // Add a movable marker for the user's current location
                        marker = new AdvancedMarkerElement({
                            map,
                            position: userLocation,
                            gmpDraggable: false, // Make the marker draggable
                            title:'Your pinned location'
                        });

                        // Update the input field when the marker is dragged
                        marker.addListener('dragend', function(event) {
                            const position = marker.position;
                            updateAddressInput(position);
                        });

                        // Populate the initial address in the input field
                        updateAddressInput(userLocation);
                    },
                    () => {
                        // Handle geolocation error
                        alert('Unable to retrieve your location.');
                    }
                );
            } else {
                // Browser doesn't support geolocation
                alert('Geolocation is not supported by your browser.');
            }

            // Update the input field with the address from the given coordinates
            function updateAddressInput(location) {
                const latitude = document.getElementById('latitude');
                const longitude = document.getElementById('longitude');
                const geocoder = new google.maps.Geocoder();

                geocoder.geocode({
                    location
                }, function(results, status) {

                    if (status === 'OK' && results[0] && results[0].geometry && results[0].geometry.location) {
                        input.value = results[0].formatted_address;

                        // Extract latitude and longitude from the location object
                        const {
                            lat,
                            lng
                        } = results[0].geometry.location;

                        // Set the latitude and longitude values in their respective input fields
                        latitude.value = lat();
                        longitude.value = lng();

                    } else {

                        input.value = ''; // Clear the input field if geocoding fails
                        latitude.value = '';
                        longitude.value = '';
                    }
                });
            }

            // Update the map when a place is selected from autocomplete
            autocomplete.addListener('place_changed', () => {
                const place = autocomplete.getPlace();
                console.log(place)
                if (!place.geometry || !place.geometry.location) {
                    return;
                }

                map.setCenter(place.geometry.location);
                // if (marker) {
                //     // marker.setPosition(place.geometry.location);
                //     console.log('marker')
                // } else {
                //     marker = new AdvancedMarkerElement({
                //             map,
                //             position: place.geometry.location,
                //             gmpDraggable: false, // Make the marker draggable
                //             title:'Your pinned location'
                //         });

                //     marker.addListener('dragend', function() {
                //         const position = marker.getPosition();
                //         updateAddressInput(position);
                //     });
                // }
                marker = new AdvancedMarkerElement({
                            map,
                            position: place.geometry.location,
                            gmpDraggable: false, // Make the marker draggable
                            title:'Your pinned location'
                        });

                    marker.addListener('dragend', function() {
                        const position = marker.getPosition();
                        updateAddressInput(position);
                    });
                updateAddressInput(place.geometry.location);
            });


          
        }

      
    </script>
@endsection
