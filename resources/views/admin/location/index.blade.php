@extends('layouts.admin.app')

@section('title', 'Admin | Manage Plants')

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
                        <a class="float-right btn btn-sm btn-primary me-3" href="{{ route('admin.locations.create') }}">Register
                            Plant +</a><br><br>

                        <br>

                        <div class="table-responsive">
                            <table class="table table-flush table-hover location_dt">
                                <caption>List of Plants</caption>
                                <thead class="thead-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Plant Unique ID</th>
                                        <th>Species</th>
                                        <th>Location</th>
                                        <th>Latitude</th>
                                        <th>Longitude</th>
                                        <th>Created At</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- Display Locations --}}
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
