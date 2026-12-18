<?php

use App\Http\Controllers\Api\PaymentNotificationController;
use Illuminate\Support\Facades\Route;

// URL finale : POST /api/payment/notify (limitée à 6 requêtes / minute / IP pour éviter le spam de mails)
Route::post('/payment/notify', [PaymentNotificationController::class, 'notify'])
    ->middleware('throttle:6,1')
    ->name('api.payment.notify');
