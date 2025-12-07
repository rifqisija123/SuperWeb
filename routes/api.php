<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\City;
use App\Models\District;
use App\Models\Village;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/wilayah/cities/{province_id}', function ($province_id) {
    return City::where('province_id', $province_id)->get();
});

Route::get('/wilayah/districts/{city_id}', function ($city_id) {
    return District::where('city_id', $city_id)->get();
});

Route::get('/wilayah/villages/{district_id}', function ($district_id) {
    return Village::where('district_id', $district_id)->get();
});
