<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Specie;
use App\Http\Resources\SpeciesApiResource;





Route::middleware('auth')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/species', function (Request $request) {
    $species = SpeciesApiResource::collection(
        Specie::all()
    );
    return response()->json($species);
});


