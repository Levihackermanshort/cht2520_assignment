<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SightingController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Redirect the root URL to the sightings index page
Route::redirect('/', '/sightings');

// Resourceful routes for the sightings CRUD operations
Route::resource('sightings', SightingController::class);