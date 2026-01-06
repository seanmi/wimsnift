@extends('layouts.admin.app')

@section('title', 'Admin | Edit Specie')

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
                    Edit Specie
                </li>
            </ol>
        </nav>
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <br>
                        @include('layouts.includes.alert')
                        <form action="{{ route('admin.species.update', $specie) }}" method="post"
                            enctype="multipart/form-data" id="product_form">
                            @csrf @method('PUT')




                            <div class="form-group mb-2">
                                <label class="form-label">Category *</label>
                                <select class="form-control" name="category_id" required>
                                    <option value=""></option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            @if ($specie->category_id == $category->id) selected @endif>
                                            {{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group mb-2">
                                <label class="form-label">Scientific Name *</label>
                                <input type="text" class="form-control" name="scientific_name"
                                    placeholder="Ex. Quercus alba" value="{{ $specie->scientific_name }}" required>
                            </div>

                            <div class="form-group mb-2">
                                <label class="form-label">Generic Name *</label>
                                <input type="text" class="form-control" name="generic_name"
                                    value="{{ $specie->generic_name }}" placeholder="Ex. White Oak" required>
                            </div>

                            <div class="form-group mb-2">
                                <label class="form-label">Family *</label>
                                <textarea class="form-control" name="family" rows="5">{{ $specie->family }}</textarea>
                            </div>

                            <div class="form-group mb-2">
                                <label class="form-label">Description *</label>
                                <textarea class="form-control" name="description" rows="5">{{ $specie->description }}</textarea>
                            </div>

                            <div>
                                <input type="file" class="featured_photo" name="featured_photo">
                            </div>

                            <div class="form-group">
                                <button type="button" class="btn btn-primary"
                                    onclick="promptUpdate(event, '#product_form')">Save</button>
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
