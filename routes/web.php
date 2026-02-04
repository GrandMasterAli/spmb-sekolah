<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PendaftaranController;
use Laravolt\Indonesia\Models\City;
use Laravolt\Indonesia\Models\District;
use Laravolt\Indonesia\Models\Village;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/daftar/{slug}', [PendaftaranController::class, 'index'])->name('pendaftaran.index');
Route::post('/daftar/{slug}', [PendaftaranController::class, 'store'])->name('pendaftaran.store');
Route::get('/cek-status', [PendaftaranController::class, 'check'])->name('pendaftaran.check');

Route::get('/get-cities/{province_code}', function ($province_code) {
    return City::where('province_code', $province_code)->pluck('name', 'code');
});

Route::get('/get-districts/{city_code}', function ($city_code) {
    return District::where('city_code', $city_code)->pluck('name', 'code');
});

Route::get('/get-villages/{district_code}', function ($district_code) {
    return Village::where('district_code', $district_code)->pluck('name', 'code');
});