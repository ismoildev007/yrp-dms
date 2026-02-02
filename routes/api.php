<?php

use App\Http\Controllers\Bot\TelegramBotController;
use Illuminate\Support\Facades\Route;

// Telegram Bot Webhook
Route::post('/telegram/webhook', [TelegramBotController::class, 'webhook']);
