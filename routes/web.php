<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\DashboardController::class, 'index'])->name('home');

Route::middleware(['auth'])->group(function () {
    Route::resource('appointments', App\Http\Controllers\AppointmentController::class);
    Route::resource('symptoms', App\Http\Controllers\SymptomController::class);
    Route::resource('health-records', App\Http\Controllers\HealthRecordController::class);
    Route::resource('conversations', App\Http\Controllers\ConversationController::class);
});

// Multi-channel webhook routes
Route::prefix('api/webhooks')->group(function () {
    Route::post('/sms', [App\Http\Controllers\Api\SmsController::class, 'receive'])->name('webhooks.sms');
    Route::post('/sms/status', [App\Http\Controllers\Api\SmsController::class, 'statusCallback'])->name('webhooks.sms.status');

    Route::post('/ussd', [App\Http\Controllers\Api\UssdController::class, 'handle'])->name('webhooks.ussd');

    Route::get('/whatsapp', [App\Http\Controllers\Api\WhatsAppController::class, 'verify'])->name('webhooks.whatsapp.verify');
    Route::post('/whatsapp', [App\Http\Controllers\Api\WhatsAppController::class, 'receive'])->name('webhooks.whatsapp.receive');
});

// Outgoing message API routes (can be protected with API auth later)
Route::prefix('api/channels')->group(function () {
    Route::post('/sms/send', [App\Http\Controllers\Api\SmsController::class, 'send'])->name('channels.sms.send');
    Route::post('/whatsapp/send', [App\Http\Controllers\Api\WhatsAppController::class, 'send'])->name('channels.whatsapp.send');
});
