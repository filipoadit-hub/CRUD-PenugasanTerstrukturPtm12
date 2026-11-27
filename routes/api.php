<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MahasiswaApiController;

Route::apiResource('mahasiswa', MahasiswaApiController::class);