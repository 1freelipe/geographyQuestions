<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;

Route::view('/home', 'home');
Route::get('/showData', [MainController::class, 'showData']);
