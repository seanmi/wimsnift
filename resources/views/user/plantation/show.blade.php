@extends('layouts.user.app')

@section('title', 'WimsNift | Plantation Info')

@section('content')

    {{-- CONTAINER --}}
    <div class="container-fluid py-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('user.plantations.index') }}">
                        All Plantations
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    #{{ $plantation->id }}
                </li>
            </ol>
        </nav>

        @include('layouts.includes.alert')

        <div class="row justify-content-center">
            <div class="col-md-4 d-flex align-self-stretch">
                <div class="card w-100">
                    <div class="card-header bg-warning text-white">
                        Basic Info <i class="fas fa-info-circle ml-1"> </i>
                    </div>
                    <div class="card-body d-flex and flex-column">
                        <a href="{{ handleNullImage($plantation->specie->featured_photo) }}" class="glightbox">
                            <img class="img-fluid rounded" src="{{ handleNullImage($plantation->specie->featured_photo) }}"
                                width="400" alt="avatar">
                        </a>

                        <br>
                        <h3 class="font-weight-normal">Scientific Name: {{ $plantation->specie->scientific_name }} <i
                                class='fas fa-seedling ml-1 text-primary'></i></h3>
                        <h3 class="font-weight-normal">Generic Name: {{ $plantation->specie->generic_name }}</h3>
                        <h3 class="font-weight-normal">Family: {{ $plantation->specie->family }}</h3>
                        <h3 class="font-weight-normal">Description: {{ $plantation->specie->description }}</h3>
                        <h3 class="font-weight-normal">Location: {{ $plantation->location->name }} <i
                                class="fas fa-map-marker-alt ml-1 text-danger"></i></h3>
                        <h3 class="font-weight-normal">Coordinates: {{ $plantation->location->latitude }},
                            {{ $plantation->location->longitude }}
                        </h3>
                        <h3 class="font-weight-normal">Planted At: {{ formatDate($plantation->created_at) }}</h3>


                    </div>
                </div>
            </div>
            <div class="col-md-8 d-flex align-self-stretch">
                <div class="card w-100">
                    <div class="card-header bg-warning text-white">
                        Map Visualization <i class="fas fa-map-marker-alt ml-1 text-danger"> </i>
                    </div>
                    <div class="card-body d-flex and flex-column">
                        <div id="map"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- End CONTAINER --}}

    @endsection

    @section('script')

        <script defer
            src="https://maps.googleapis.com/maps/api/js?key={{ config('app.google_maps_api_key') }}&libraries=places&callback=initMap">
        </script>
        <script>
            let plantation = {!! $plantation !!};
            let lat = parseFloat(plantation.location.latitude);
            let lng = parseFloat(plantation.location.longitude);

            function initMap() {
                let map = new google.maps.Map(document.getElementById("map"), {
                    center: {
                        lat,
                        lng
                    },
                    zoom: 17, // street view
                });

                addMarker({
                    plantation,
                    position: {
                        lat,
                        lng
                    },
                    icon: '/img/marker/marker.png'
                }, map)

            }


            function addMarker(config, map) {
                // initialize marker
                const marker = new google.maps.Marker({
                    position: config.position,
                    animation: google.maps.Animation.BOUNCE,
                    map,
                    icon: config.icon ?? null,
                });

                let content;


                content = `

                        <h3 class="font-weight-normal">Scientific Name: ${config.plantation.specie.scientific_name} <i class='fas fa-seedling ml-1 text-primary'></i></h3>
                        <h4 class="font-weight-normal">Generic Name: ${config.plantation.specie.generic_name} </h4>
                        <h4 class="font-weight-normal">Family: ${config.plantation.specie.family} </h4>
                        <h4 class="font-weight-normal">Description: ${config.plantation.specie.description}</h4>
                        <h4 class="font-weight-normal">Location: ${config.plantation.location.name}  <i
                                class="fas fa-map-marker-alt ml-1 text-danger"></i></h4>
                        <h4 class="font-weight-normal">Coordinates:  ${config.plantation.location.latitude}, ${config.plantation.location.longitude} 
                        </h4>
                        <h4 class="font-weight-normal">Planted At: ${formatDate(config.plantation.created_at, 'full')}</h4>

                `;


                if (config.plantation !== undefined) {
                    const infoWindow = new google.maps.InfoWindow({
                        content: content,
                    });

                    marker.addListener("click", () => {
                        infoWindow.open(marker.getMap(), marker);
                    });
                }
            }

            window.initMap = initMap;
        </script>

    @endsection
