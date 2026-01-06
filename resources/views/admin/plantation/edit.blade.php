@extends('layouts.admin.app')

@section('title', 'Admin | Edit Plantation')

@section('content')

    {{-- CONTAINER --}}
    <div class="container-fluid py-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.plantations.index') }}">
                        All Plantations
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    Edit Plantation
                </li>
            </ol>
        </nav>
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                @include('layouts.includes.alert')
                                <form action="{{ route('admin.plantations.update', $plantation) }}" method="post"
                                    id="plantation_form">
                                    @csrf @method('PUT')

                                    <div class="form-group mb-3">
                                        <label class="form-label">No. of Accessions</label>
                                        <input class="form-control" type="number" name="no_accessions" value="{{$plantation->no_accessions}}" min="0"
                                            required>
                                    </div>
                                    <div class="form-group mb-2">
                                        <label class="form-label">Source Plant (Accession) *</label>
                                        <select class="form-control" name="location_id" required>
                                            <option value=""></option>
                                            @foreach ($locations as $location)
                                                <option value="{{ $location->id }}" {{$location->id == $plantation->location_id? 'selected' : ''}}>{{ "[".$location->plant_uniqid."] ".$location->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="form-label">Date of Collection</label>
                                        <input class="form-control" type="date" name="collection_date" value="{{ $plantation->collection_date }}"  required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="form-label">Latitude *</label>
                                        <input class="form-control" type="number" step="0.00000000001" value="{{ $plantation->latitude }}" name="latitude"
                                            id="latitude" required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="form-label">Longitude *</label>
                                        <input class="form-control" type="number" step="0.00000000001" value="{{ $plantation->longitude }}" name="longitude"
                                            id="longitude" required>
                                    </div>

                                    {{-- <div class="form-group mb-2">
                                        <label class="form-label">Select Planting Method *</label>
                                        <select class="form-control" name="method" required>
                                            <option value=""></option>
                                            <option value="seedling">
                                                Seedling
                                            </option>
                                            <option value="sapling">
                                                Sapling
                                            </option>
                                        </select>
                                    </div> --}}

                                    <div class="form-group mb-3">
                                        <label class="form-label">Date Planted *</label>
                                        <input type="date" min="2020-01-01" max="{{ formatDate(now(), 'dateInput') }}"
                                            class="form-control" name="planted_at" value="{{ $plantation->planted_at }}" required>
                                    </div>

                                    <hr>
                                    <p class="text-center">No. of Propagules Collected</p>

                                    <div class="form-group mb-3">
                                        <label class="form-label">Seeds</label>
                                        <input class="form-control" name="seeds" value="{{ $plantation->seeds }}" type="number" min="0" required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="form-label">Seedlings</label>
                                        <input class="form-control" name="seedlings" value="{{ $plantation->seedlings }}" type="number" min="0" required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="form-label">Wildlings</label>
                                        <input class="form-control" name="wildlings"value="{{ $plantation->wildlings }}" type="number" min="0" required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="form-label">Cuttings</label>
                                        <input class="form-control" name="cuttings" value="{{ $plantation->cuttings }}" type="number" min="0" required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="form-label">Marcotted</label>
                                        <input class="form-control" name="marcotted" value="{{ $plantation->marcotted }}" type="number" min="0" required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="form-label">Plantation Site</label>
                                        <input class="form-control" name="plantation_site" value="{{ $plantation->plantation_site }}" type="number" min="0" required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="form-label">Code</label>
                                        <input class="form-control" name="code" value="{{ $plantation->code }}" type="text"  required>
                                    </div>


                                    <div class="form-group">
                                        <button type="button" class="btn btn-primary"
                                            onclick="promptUpdate(event, '#plantation_form')">Save</button>
                                    </div>

                                </form>
                            </div>

                            <div class="col-md-4">
                                <img class="img-fluid" src="{{ asset('img/farm/gardening.svg') }}" alt="plantation">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- End CONTAINER --}}

@endsection
