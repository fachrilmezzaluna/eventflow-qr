<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\TicketController;

// Redirect halaman utama langsung ke daftar acara
Route::get('/', fn () => redirect()->route('events.index'));

// Routes untuk Acara (Event)
Route::resource('events', EventController::class)->only(['index', 'create', 'store', 'show']);

// Routes untuk Tiket & QR Code
Route::post('/events/{event}/tickets', [TicketController::class, 'store'])->name('tickets.store');
Route::get('/tickets/{ticket}/download', [TicketController::class, 'downloadPdf'])->name('tickets.download');
Route::post('/tickets/check-in', [TicketController::class, 'checkIn'])->name('tickets.checkin');

Route::get('/scanner', function () {
    return view('scanner');
})->name('scanner');