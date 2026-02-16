<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmailController;

Route::get('/', [EmailController::class, 'index'])->name('emails.index');
Route::get('/emails/create', [EmailController::class, 'create'])->name('emails.create');
Route::post('/emails', [EmailController::class, 'store'])->name('emails.store');
Route::get('/emails/{email}', [EmailController::class, 'show'])->name('emails.show');
Route::delete('/emails/{email}', [EmailController::class, 'destroy'])->name('emails.destroy');
Route::get('/emails/{email}/attachment/{index}', [EmailController::class, 'downloadAttachment'])
    ->name('emails.attachment.download');
// Resend email route
Route::post('/emails/{email}/resend', [EmailController::class, 'resend'])->name('emails.resend');

// Bulk operations (must come BEFORE the {email} route to avoid conflicts)
Route::post('/emails/bulk-send', [EmailController::class, 'bulkSend'])->name('emails.bulk-send');
Route::post('/emails/bulk-delete', [EmailController::class, 'bulkDelete'])->name('emails.bulk-delete');

// Test email routes
Route::get('/test-connection', [EmailController::class, 'testConnection'])->name('test.connection');
Route::post('/send-test-email', [EmailController::class, 'sendTestEmail'])->name('send.test.email');
