<div class="container1">
    
    <div class="plants-list">

        <ul>
            @foreach ($plants as $plant)
                <li class="plant">
                    <h2 class="text-muted">  Plant Unique ID: {{$plant->plant_uniqid}}</h2>  
                    <div class="plant-specs mb-4">
                        <ul class="pl-2">
                            <li class="mb-1">Species: {{$plant->specie->generic_name}} ({{$plant->specie->scientific_name}})</li>
                            <li class="mb-1">Family: {{$plant->specie->family}}</li>
                            <li class="mb-1">Location: {{$plant->name}}</li>
                        </ul>
                    </div>                   
                    <button class="btn btn-primary" type="button" wire:click="loadPlant({{$plant->id}})">View Details</button>     
                </li>
            @endforeach
        </ul>
    </div>


        
        <div class="plant-details " style=" margin-left:5px ;max-height:900px">
            <div class="plant-info">
                <div id="map" wire:ignore style="height: 250px;"></div><br>
                <div style="width: 100%">
                    {{-- <h2 class="text-muted mb-2 text-center"> Plantation ID : {{$plantation_selected ? $plantation_selected->id: ''}}</h2> --}}
                    
                    <h3 class="text-muted">Species Details</h3>
                    <table class="table table-flush">
                        <thead>
                            <tr class="text-primary">
                                <th rowspan="2" style="vertical-align : middle;text-align:center;">Plant Unique ID</th>
                                <th rowspan="2" style="vertical-align : middle;text-align:center;">Species</th>
                                <th rowspan="2" style="vertical-align : middle;text-align:center;">Family</th>
                                <th rowspan="2" style="vertical-align : middle;text-align:center;">Plant Image</th>
                            </tr>
                        </thead>

                        <tbody>
                            @if ($plant_selected)        
                                <tr >
                                    <td class="text-center">{{$plant_selected->plant_uniqid}}</td>
                                    <td class="text-center">{{$plant_selected->specie->generic_name}} ({{$plant_selected->specie->scientific_name}})</td>
                                    <td class="text-center">{{$plant_selected->specie->family}}</td>
                                    <td class="text-center"><img style="max-height: 100px; max-width: 100px"  src="{{asset('images/uploads/'.$plant_selected->image)}}" alt="img"></td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                <div style="width: 100%">
                    {{-- <h2 class="text-muted mb-2 text-center"> Plantation ID : {{$plantation_selected ? $plantation_selected->id: ''}}</h2> --}}
                    
                    <h3 class="text-muted">Location Details</h3>
                    <table class="table table-flush">
                        <thead>
                            <tr class="text-primary">
                                <th rowspan="2" style="vertical-align : middle;text-align:center;">Location</th>
                                <th colspan="2" class="text-center">Geotagged Location</th>
                            </tr>
                            <tr class="text-primary">
                                <th>Latitude</th>
                                <th>Longitude</th>
                            </tr>
                        </thead>

                        <tbody>
                            @if ($plant_selected)        
                                <tr>
                                    <td class="text-center">{{$plant_selected->name}}</td>
                                    <td class="text-center">{{$plant->latitude}}</td>
                                    <td class="text-center">{{$plant->longitude}}</td>

                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    
</div>