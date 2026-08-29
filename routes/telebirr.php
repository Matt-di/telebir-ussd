<?php

use Illuminate\Support\Facades\Route;
use Mattdi\Telebirr\Http\Controllers\TelebirrWebhookController;

Route::post(config('telebirr_ussd.webhook.path', 'telebirr/callback'), TelebirrWebhookController::class)
    ->middleware(config('telebirr_ussd.webhook.middleware', ['api']))
    ->name('telebirr.callback');
