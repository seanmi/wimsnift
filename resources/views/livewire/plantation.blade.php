<div class="container1">
    
    <div class="plants-list">

        <ul>
            @foreach ($plantations as $plantation)
                <li class="plant">
                    <h2 class="text-muted">  Plantation ID: {{$plantation->id}}</h2>  
                    <div class="plant-specs mb-4">
                        <ul class="pl-2">
                            <li class="mb-1">Species: {{$plantation->location->specie->generic_name}} ({{$plantation->location->specie->scientific_name}})</li>
                            <li class="mb-1">Plant Unique ID: {{$plantation->location->plant_uniqid}}</li>
                            <li class="mb-1">Collection Date: {{Carbon\Carbon::parse($plantation->collection_date)->toFormattedDateString()}} </li>
                            <li class="mb-1">Total Propagation: 
                                {{$plantation->seeds + 
                                $plantation->seedlings + 
                                $plantation->wildlings + 
                                $plantation->marcotted + 
                                $plantation->cuttingd  
                                }}    
                            </li>
                        </ul>
                    </div>                   
                    <button class="btn btn-primary" type="button" wire:click="loadPlantation({{$plantation->id}})">View Details</button>     
                </li>
            @endforeach
        </ul>
    </div>


        
        <div class="plant-details " style=" margin-left:5px ;max-height:900px">
            <div class="plant-info">
                <div id="map" wire:ignore style="height: 250px;"></div><br>
                <div style="width: 100%">
                    <h2 class="text-muted mb-2 text-center"> Plantation ID : {{$plantation_selected ? $plantation_selected->id: ''}}</h2>
                    
                    <h3 class="text-muted">Species Details</h3>
                    <table class="table table-flush">
                        <thead>
                            <tr class="text-primary">
                                <th rowspan="2" style="vertical-align : middle;text-align:center;">No. of Accession</th>
                                <th rowspan="2" style="vertical-align : middle;text-align:center;">Species</th>
                                <th rowspan="2" style="vertical-align : middle;text-align:center;">Scientific Name</th>
                                <th rowspan="2" style="vertical-align : middle;text-align:center;">Family Name</th>
                                <th rowspan="2" style="vertical-align : middle;text-align:center;">Plant Source / Accession</th>
                                <th colspan="2" class="text-center">Geotagged Location</th>
                            </tr>
                            <tr>
                                <th>Latitude</th>
                                <th>Longitude</th>
                            </tr>
                        </thead>

                        <tbody>
                            @if ($plantation_selected)        
                                <tr > 
                                    <td class="text-center">{{$plantation_selected->no_accessions}}</td>
                                    <td class="text-center">{{$plantation_selected->location->specie->generic_name}}</td>
                                    <td class="text-center">{{$plantation_selected->location->specie->scientific_name}}</td>
                                    <td class="text-center">{{$plantation_selected->location->specie->family}}</td>
                                    <td class="text-center">{{$plantation_selected->location->plant_uniqid}}</td>
                                    <td class="text-center">{{$plantation_selected->location->latitude}}</td>
                                    <td class="text-center">{{$plantation_selected->location->latitude}}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                <div style="width: 100%"  class="mb-4">
                    <h3 class="text-muted">Propagules Details</h3>
                    <table class="table table-flush">
                    <thead class="text-primary">
                        <th>Date of Collection</th>
                        <th>Place of Collection</th>
                        <th>Plantation Site</th>
                        <th>Code</th>
                    </thead>

                    <tbody >
                        @if ($plantation_selected)            
                            <td class="text-center">{{Carbon\Carbon::parse($plantation_selected->collection_date)->toFormattedDateString()}}</td>
                            <td >{{$plantation_selected->location->name}}</td>
                            <td >{{$plantation_selected->plantation_site}}</td>
                            <td >{{$plantation_selected->code}}</td>
                        @endif
                    </tbody>
                    </table>
                </div>
                <div style="width: 100%">
                    <h3 class="text-muted">Propagules Collected</h3>
                    <table class="table table-flush">
                    <thead>
                        <tr class="text-primary">
                            <th colspan="5" class="text-center">No. of Propagules Collected</th>
                        </tr>
                        <tr class="text-primary">
                            <th class="text-center">Seeds</th>
                            <th class="text-center">Seedlings</th>
                            <th class="text-center">Wildlings</th>
                            <th class="text-center">Cuttings</th>
                            <th class="text-center">Marcotted</th>
                            <th class="text-center">Total in Nursery (QTY)</th>
                        </tr>
                    </thead>

                    <tbody>
                        @if ($plantation_selected)
                            <tr>
                                <td class="text-center">{{$plantation_selected->seeds}}</td>
                                <td class="text-center">{{$plantation_selected->seedlings}}</td>
                                <td class="text-center">{{$plantation_selected->wildlings}}</td>
                                <td class="text-center">{{$plantation_selected->cuttings}}</td>
                                <td class="text-center">{{$plantation_selected->marcotted}}</td>
                                <td class="text-center"> {{$plantation_selected->seeds + 
                                    $plantation_selected->seedlings + 
                                    $plantation_selected->wildlings + 
                                    $plantation_selected->marcotted + 
                                    $plantation_selected->cuttings  
                                    }} </td>
                            </tr>
                        @endif
                    </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    
</div>