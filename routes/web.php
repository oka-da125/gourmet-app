<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RestaurantController;

Route::get('/',[RestaurantController::class,'showSearch']);

Route::get('/result',[RestaurantController::class,'result'])->name('result');

Route::get('/detail/{id}',[RestaurantController::class,'detail']);
