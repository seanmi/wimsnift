@extends('layouts.admin.app')

@section('content')
    <!-- Header -->
    <div class="header pb-6">
        <div class="container-fluid">
            <div class="header-body">
                <!-- Card stats -->
                <div class="row mt-3">
                    <div class="col-xl-3 col-md-6 d-flex align-self-stretch">
                        <div class="card card-stats w-100">
                            <!-- Card body -->
                            <div class="card-body d-flex and flex-column">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0">Total Active User</h5>
                                        <span class="h2 font-weight-bold mb-0">{{ $total_active_user }}</span>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape bg-primary text-white rounded-circle shadow">
                                            <i class="fas fa-users"></i>
                                        </div>
                                    </div>
                                </div>
                                <p class="mt-3 mb-0 text-sm">

                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 d-flex align-self-stretch">
                        <div class="card card-stats w-100">
                            <!-- Card body -->
                            <div class="card-body d-flex and flex-column">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0">Total Registered Plants</h5>
                                        <span class="h2 font-weight-bold mb-0">{{ $total_plants }}</span>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape bg-danger text-white rounded-circle shadow">
                                            <i class="fas fa-users"></i>
                                        </div>
                                    </div>
                                </div>
                                <p class="mt-3 mb-0 text-sm">

                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 d-flex align-self-stretch">
                        <div class="card card-stats w-100">
                            <!-- Card body -->
                            <div class="card-body d-flex and flex-column">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0">Total Species</h5>
                                        <span class="h2 font-weight-bold mb-0">{{ $total_species }}</span>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape bg-primary text-white rounded-circle shadow">
                                            <i class="fas fa-seedling"></i>
                                        </div>
                                    </div>
                                </div>
                                <p class="mt-3 mb-0 text-sm">
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 d-flex align-self-stretch">
                        <div class="card card-stats w-100">
                            <!-- Card body -->
                            <div class="card-body d-flex and flex-column">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0">Total Plantations</h5>
                                        <span class="h2 font-weight-bold mb-0">{{ $total_plantation }}</span>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape bg-primary text-white rounded-circle shadow">
                                            <i class="fas fa-clipboard-list"></i>
                                        </div>
                                    </div>
                                </div>
                                <p class="mt-3 mb-0 text-sm">

                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Page Content -->
    <div class="container-fluid mt--6">
        {{-- Row 0 --}}
        <div class="row justify-content-center align-items-center" id="map-wrapper">
            <div class="col-md-12">
                <div id="map" style="height:600px;width:100%">
                    {{-- Map --}}
                </div>
            </div>
        </div>
        <br>
        {{-- Row 1 --}}
        <div class="row">
            <div class="col-12 col-md-6 d-flex align-self-stretch">
                <div class="card w-100">
                    <div class="card-header bg-primary">
                        <div class="row align-items-center">
                            <div class="col">
                                <h6 class="text-white text-uppercase ls-1 mb-1">Total Species by Category</h6>
                            </div>
                        </div>
                    </div>
                    <div class="card-body d-flex and flex-column">
                        <!-- Chart -->
                        <div>
                            <canvas id="chart_total_species_by_category"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 d-flex align-self-stretch">
                <div class="card w-100">
                    <div class="card-header bg-primary">
                        <div class="row align-items-center">
                            <div class="col">
                                <h6 class="text-white text-uppercase ls-1 mb-1">Recent Location</h6>
                            </div>
                            <div class="col text-right">
                                <a class="btn btn-sm btn-warning" href="{{ route('admin.locations.index') }}">View all</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body d-flex and flex-column">
                        <div class="table-responsive">
                            <table class="table align-items-center table-hover">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Location</th>
                                        <th>Coordinates</th>
                                        <th>Created At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($locations as $location)
                                        <tr>
                                            <td>{{ $location->name }}</td>
                                            <td>{{ $location->latitude }}, {{ $location->longitude }}</td>
                                            <td>{{ formatDate($location->created_at) }}</td>
                                        </tr>
                                    @empty
                                    @endforelse
                                </tbody>
                            </table>
                            {{ $locations->links() }}
                            <br>
                        </div>
                    </div>


                </div>
            </div>
        </div>

        {{-- Row 2 --}}
        <div class="row">
            <div class="col-12 col-md-6 d-flex align-self-stretch">
                <div class="card w-100">
                    <div class="card-header bg-primary">
                        <div class="row align-items-center">
                            <div class="col">
                                <h6 class="text-white text-uppercase ls-1 mb-1">Monthly User</h6>
                            </div>
                        </div>
                    </div>
                    <div class="card-body d-flex and flex-column">
                        <!-- Chart -->
                        <div>
                            <canvas id="chart_monthly_user"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 d-flex align-self-stretch">
                <div class="card w-100">
                    <div class="card-header bg-primary">
                        <div class="row align-items-center">
                            <div class="col">
                                <h6 class="text-white text-uppercase ls-1 mb-1">Recent User</h6>
                            </div>
                            <div class="col text-right">
                                <a class="btn btn-sm btn-warning" href="{{ route('admin.users.index') }}">View all</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body d-flex and flex-column">
                        <div class="table-responsive">
                            <table class="table align-items-center table-hover">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Avatar</th>
                                        <th>Name</th>
                                        <th>Role</th>
                                        <th>Registered At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($users as $user)
                                        <tr>
                                            <td>
                                                <img class="avatar avatar-sm rounded-circle"
                                                    src="{{ handleNullAvatar($user->avatar_profile) }}" alt="avatar">
                                            </td>
                                            <td>{{ $user->full_name }}</td>
                                            <td>{{ $user->role->name }}</td>
                                            <td>{{ formatDate($user->created_at) }}</td>
                                        </tr>
                                    @empty
                                    @endforelse
                                </tbody>
                            </table>
                            {{ $users->links() }}
                            <br>
                        </div>
                    </div>


                </div>
            </div>
        </div>

        {{-- Row 3 --}}
        <div class="row">
    
            <div class="col-xl-3 d-flex align-self-stretch">
                <div class="card w-100">
                    <div class="card-header border-0 bg-primary">
                        <div class="row align-items-center">
                            <div class="col">
                                <h6 class="text-white text-uppercase ls-1 mb-1">Activity Logs</h6>
                            </div>
                            <div class="col text-right">
                                <a href="{{ route('admin.activity_logs.index') }}"
                                    class="btn btn-sm btn-warning">View</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body d-flex and flex-column">
                        @forelse ($activities as $al)
                            @php
                                $exploaded = explode('-', $al->description);
                            @endphp
                            <div class='border-left border-primary'>
                                <p class="m-0 pl-2 text-small">{{ $exploaded[0] }} - <span class='txt-lightblue'>
                                        {{ $exploaded[1] }} </span> </p>
                                <p class='pl-2 text-small'> {{ $al->created_at->diffForHumans() }} </p>
                            </div>
                            <br>
                        @empty
                            <img class="img-fluid" src="{{ asset('img/nodata.svg') }}" alt="nodata">
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Page Content -->
@endsection

@section('script')
    <script
        src="https://maps.googleapis.com/maps/api/js?key={{ config('app.google_maps_api_key') }}&libraries=places&callback=initMap"
        defer></script>
    <script>
        let lat = 15.218815089627935;
        let lng = 120.70103712348751;
        // let lat = 13.399041;
        // let lng = 123.308694;
        let markers = []; //  Array to store the markers of nearby gas stations
        let map,
            infoWindow,
            directionsService,
            directionsRenderer;

        let plantations = @json($map_plantations);


        function initMap() {

            infoWindow = new google.maps.InfoWindow();
            directionsService = new google.maps.DirectionsService();
            directionsRenderer = new google.maps.DirectionsRenderer({
                copyrights: "WimsNift",
                panel: document.getElementById('directionsPanel'),
                suppressMarkers: true
            });

            map = new google.maps.Map(document.getElementById("map"), {
                center: {
                    lat,
                    lng
                },
                zoom: 16, // street view
                gestureHandling: 'greedy',
            });

            directionsRenderer.setMap(map);

            let refactored_plantations = [];


            plantations.forEach((plantation) => {

                let route_show = route('admin.plantations.show', plantation.id)
                let name;


                name = `

                        <h3 class="font-weight-normal">Scientific Name: ${plantation.specie.scientific_name} <i class='fas fa-seedling ml-1 text-primary'></i></h3>
                        <h4 class="font-weight-normal">Generic Name: ${plantation.specie.generic_name} </h4>
                        <h4 class="font-weight-normal">Family: ${plantation.specie.family} </h4>
                        <h4 class="font-weight-normal">Description: ${plantation.specie.description}</h4>
                        <h4 class="font-weight-normal">Location: ${plantation.location.name}  <i
                                class="fas fa-map-marker-alt ml-1 text-danger"></i></h4>
                        <h4 class="font-weight-normal">Coordinates:  ${plantation.location.latitude}, ${plantation.location.longitude} 
                        </h4>
                        <h4 class="font-weight-normal">Planted At: ${formatDate(plantation.created_at, 'full')}</h4>

                `;


                refactored_plantations.push({
                    position: {
                        lat: parseFloat(plantation.location.latitude),
                        lng: parseFloat(plantation.location.longitude),
                    },
                    icon: '/img/marker/marker.png',
                    name: name
                });

            });

            addMarkers(refactored_plantations, map);


            // Try HTML5 geolocation.
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (position) => {

                        // live location
                        // const pos = {
                        //     lat: parseFloat(position.coords.latitude),
                        //     lng: parseFloat(position.coords.longitude),
                        // };


                        // temporary location
                        const current_location = {
                            lat: 15.218815089627935,
                            lng: 120.70103712348751,
                        };


                        const myLocation = new google.maps.Marker({
                            position: current_location, // temp location
                            animation: google.maps.Animation.DROP,
                            map, // display market to this map,
                            icon: '/img/marker/my-marker.png',
                        }); // display my location

                        myLocation.addListener('click', () => {
                            infoWindow.setContent('You are here')
                            infoWindow.open(map, myLocation)
                        })

                    },
                    () => {
                        handleLocationError(true, infoWindow, map.getCenter());
                    }
                );
            } else {
                // Browser doesn't support Geolocation
                handleLocationError(false, infoWindow, map.getCenter());
            }

        }

        function handleLocationError(browserHasGeolocation, infoWindow, pos) {
            infoWindow.setPosition(pos);
            infoWindow.setContent(
                browserHasGeolocation ?
                "Error: The Geolocation service failed." :
                "Error: Your browser doesn't support geolocation."
            );
            infoWindow.open(map);
        }

        function addMarkers(plantations, map) {
            plantations.forEach(plantation => {

                log(plantation);

                // initialize marker
                let marker = new google.maps.Marker({
                    position: plantation.position,
                    animation: google.maps.Animation.BOUNCE,
                    map: map, // display market to this map,
                    icon: plantation.icon ?? '/img/marker/marker.png',
                });

                google.maps.event.addListener(marker, "click", function(e) {
                    infoWindow.setContent(`${plantation.name}`);
                    infoWindow.open(map, marker);
                });

                markers.push(marker);
            });
        }
    </script>
    <script>
        const bgc = [
            '#2dce89',
            '#eeb72d',
            '#8965e0',
            '#eeb72d',
            '#2dce89',
            '#32325d',
            '#f5365c',
            '#8898aa',
            '#212539',
            '#8b2518',
            '#212529',
            '#95a5a6',
            '#2c3e50',
            '#ecf0f1',
        ];


        const CHART_A_species = @json($chart_total_species_by_category[0]);
        const CHART_A_total_species = @json($chart_total_species_by_category[1]);

        const chart_total_species_by_category = document.getElementById(
            'chart_total_species_by_category');
        const CHART_A = new Chart(chart_total_species_by_category, {
            type: 'doughnut', // bar , horizontal, line ,doughnut ,radar , polarArea
            data: {
                labels: CHART_A_species,
                datasets: [{
                    label: 'Total Species By Category',
                    data: CHART_A_total_species,
                    backgroundColor: bgc
                }],

            },
            options: {
                title: {
                    display: true,
                    text: 'Total Species By Gasoline Category'
                }
            }
        });


        const CHART_C_months = @json($chart_monthly_user[0]);
        const CHART_C_total_user = @json($chart_monthly_user[1]);

        const chart_monthly_user = document.getElementById('chart_monthly_user');
        const CHART_C = new Chart(chart_monthly_user, {
            type: 'bar', // bar , horizontal, line ,doughnut ,radar , polarArea
            data: {
                labels: CHART_C_months,
                datasets: [{
                    label: 'Total User',
                    data: CHART_C_total_user,
                    backgroundColor: bgc
                }],

            },
            options: {
                title: {
                    display: true,
                    text: 'Total Monthly User'
                }
            }
        });
    </script>
@endsection
