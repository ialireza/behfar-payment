<?php

use IAliReza\BehfarPayment\Http\Controllers\CallbackController;
use Illuminate\Support\Facades\Route;

Route::get('behfar/callback', [CallbackController::class, 'handle'])->name('behfar.callback');
