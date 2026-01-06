@extends('layouts.admin.app')

@section('title', 'Admin | Manage Plantations')

@section('styles')
    <style>
        td {
            word-wrap: break-word;
            word-break: break-all;
            white-space: normal !important;
            text-align: justify;
        }
    </style>
@endsection

@section('content')

    {{-- CONTAINER --}}
    <div class="container-fluid py-4">

        @include('layouts.includes.alert')

        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <a class="float-right btn btn-sm btn-primary me-3"
                            href="{{ route('admin.plantations.create') }}">Create
                            Plantation +</a><br><br>

                        <br>

                        <div class="table-responsive">
                            <table class="table table-flush table-hover plantation_dt">
                                <caption>List of Plantations <i class="fas fa-seedling ml-1"></i></caption>
                                <thead class="thead-light">
                                    <tr>
                                        <th rowspan="2">ID</th>
                                        <th rowspan="2">No.of Accession</th>
                                        <th rowspan="2">Species</th>
                                        <th rowspan="2">Scientific Name</th>
                                        <th rowspan="2">Family Name</th>
                                        <th rowspan="2">Accession No.</th>
                                        <th rowspan="2">Date of Collection</th>
                                        <th rowspan="2">Place of Collection</th>
                                        <th colspan="2" class="text-center">Geotagged Location</th>
                                        <th colspan="5" class="text-center">No. of Propagules Collected</th>
                                        <th rowspan="2" >Total Propagated (Qty.) in Nursery</th>
                                        <th rowspan="2">Plantation Site</th>
                                        <th rowspan="2">Code</th>
                                        <th rowspan="2">Action</th>
                                    </tr>
                                    <tr>
                                        <th>Latitude</th>
                                        <th>Longitutude</th>
                                        <th>Seeds</th>
                                        <th>Seedlings</th>
                                        <th>Wildlings</th>
                                        <th>Cuttings</th>
                                        <th>Marcotted</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- Display Plantations --}}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- End CONTAINER --}}


@endsection
