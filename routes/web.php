<?php

use App\Livewire\FuelRequests;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', FuelRequests::class);