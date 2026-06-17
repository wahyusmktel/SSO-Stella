<?php

use App\Http\Controllers\SsoController;
use Illuminate\Support\Facades\Route;

Route::post('/token', [SsoController::class, 'token'])->middleware('throttle:30,1')->name('sso.token');
