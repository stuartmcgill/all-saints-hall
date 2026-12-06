<?php

use App\Http\Controllers\PageDisplayController;
use App\Http\Controllers\RoomDisplayController;
use Illuminate\Support\Facades\Route;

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

Route::get('/', [PageDisplayController::class, 'home'])->name('frontend.home');
Route::get('{slug}', [PageDisplayController::class, 'show'])->name('frontend.page');
Route::get('/rooms/{slug}', [RoomDisplayController::class, 'show'])->name('frontend.room');
