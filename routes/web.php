<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PetController;
use App\Http\Controllers\OwnerController;

Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

Route::resource('owners', OwnerController::class);
Route::resource('pets', PetController::class);