<?php

use App\Http\Controllers\AgreementController;
use App\Http\Controllers\ReceiptController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Welcome Page (Calendar)
Route::get('/', function () {
    return Inertia::render('welcome');
})->name('welcome');

Route::inertia('/availability', 'availabilityCalendar');

// FAQ Page
Route::get('/faq', function () {
    return Inertia::render('faq');
})->name('faq');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

Route::get('/agreement/{bookingSlug}', [AgreementController::class, 'generate'])
    ->name('bookings.agreement')
    ->middleware(['auth']);

Route::get('/invoice/{bookingSlug}', [ReceiptController::class, 'generate'])
    ->name('bookings.receipt')
    ->middleware(['auth']);

require __DIR__.'/settings.php';
