<?php

declare(strict_types=1);

use A17\Twill\Facades\TwillRoutes;
use App\Http\Controllers\Twill\CalendarController;
use Illuminate\Support\Facades\Route;


TwillRoutes::module('pages');
TwillRoutes::module('rooms');
TwillRoutes::module('menuItems');

TwillRoutes::module('reservations');

Route::controller(CalendarController::class)->prefix('calendar')->name('calendar.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/new', 'create')->name('create');
    Route::get('/events', 'events')->name('events');
    Route::get('/kitchen', 'kitchen')->name('kitchen');
    Route::post('/', 'store')->name('store');
});
