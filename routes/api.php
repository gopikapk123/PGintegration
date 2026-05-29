
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Ordercontroller;
use App\Http\Controllers\WebhookController;
use App\Http\Controllers\FileController     ;
use App\Http\Controllers\PaymentController;
use Illuminate\Types\Relations\Part;

Route::post('/orders',[Ordercontroller::class,'store']);
Route::post('/webhook/payment',[WebhookController::class,'handle']);
Route::post('/file-upload',[FileController::class,'upload'])->name('file.upload');// this file.upload must same as action route in form


//razorpay

Route::get('/',[PaymentController::class,'index'])->name('payment.index');
Route::post('/payment',[PaymentController::class,'store'])->name('payment.store');
Route::post('/PaymentSuccess',[PaymentController::class,'PaymentSuccess'])->name('payment.success');