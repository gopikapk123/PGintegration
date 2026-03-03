<?php

use Illuminate\Support\Facades\Route;
 
Route::get('/', [App\Http\Controllers\Ordercontroller::class, 'index']);

// Route::middleware('auth.token')->group(function(){
    
//     Route::post('/orders',[App\Http\Controllers\Ordercontroller::class,'store']);

// });



Route::post('/orders',[App\Http\Controllers\Ordercontroller::class,'store']);

// web.php
Route::post('/orders',[App\Http\Controllers\Ordercontroller::class,'store']);
Route::post('/webhook/payment',[App\Http\Controllers\WebhookController::class,'handle']);