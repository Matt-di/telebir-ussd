<?php

use Illuminate\Support\Facades\Route;
use Mattdi\Telebirr\Http\Controllers\TelebirrWebhookController;

Route::post(config('telebirr.webhook.path', 'telebirr/callback'), TelebirrWebhookController::class)
    ->middleware(config('telebirr.webhook.middleware', ['api']))
    ->name('telebirr.callback');
