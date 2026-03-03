
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Ordercontroller;
use App\Http\Controllers\WebhookController;

Route::post('/orders',[Ordercontroller::class,'store']);
Route::post('/webhook/payment',[WebhookController::class,'handle']);