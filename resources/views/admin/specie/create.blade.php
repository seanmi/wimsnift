@extends('layouts.admin.app')

@section('title', 'Admin | Create Specie')

@section('content')

    {{-- CONTAINER --}}
    <div class="container-fluid py-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.species.index') }}">
                        All Species
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    Create Specie
                </li>
            </ol>
        </nav>
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <br>
                        @include('layouts.includes.alert')
                        <form action="{{ route('admin.species.store') }}" method="post" enctype="multipart/form-data"
                            id="specie_form">
                            @csrf

                            
                            <div class="form-group mb-2">
                                <label class="form-label">Category *</label>
                                <select class="form-control" name="category_id" required>
                                    <option value="{{$categories[0]->id}}">{{ucwords($categories[0]->name)}}</option>
                                    {{-- @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach --}}
                                </select>
                            </div>

                            <div class="form-group mb-2">
                                <label class="form-label">Scientific Name *</label>
                                <input type="text" class="form-control" name="scientific_name"
                                    placeholder="Ex. Quercus alba" required>
                            </div>

                            <div class="form-group mb-2">
                                <label class="form-label">Generic Name *</label>
                                <input type="text" class="form-control" name="generic_name" placeholder="Ex. White Oak"
                                    required>
                            </div>


                            <div class="form-group mb-2">
                                <label class="form-label">Family *</label>
                                <input type="text" class="form-control" name="family" required>
                            </div>


                            <div class="form-group mb-2">
                                <label class="form-label">Description *</label>
                                <textarea class="form-control" name="description" rows="5"></textarea>
                            </div>

                            {{-- <div>
                                <input type="file" class="featured_photo" name="featured_photo">
                            </div> --}}


                            <div class="form-group">
                                <button type="button" class="btn btn-primary"
                                    onclick="promptStore(event, '#specie_form')">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- End CONTAINER --}}

@endsection

@section('script')
    <script>
        initiateFilePond('.featured_photo', ["image/png", "image/jpeg", "image/jpg", "image/webp"],
            'Select or <span class="filepond--label-action"> Browse Featured Photo *</span>')
    </script>
@endsection
