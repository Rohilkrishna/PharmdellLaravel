<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/',              [PageController::class, 'home'])->name('home');
Route::get('/delivery-app',  [PageController::class, 'deliveryApp'])->name('delivery-app');
Route::get('/patient-app',   [PageController::class, 'patientApp'])->name('patient-app');
Route::get('/scan-to-shelf', [PageController::class, 'scanToShelf'])->name('scan-to-shelf');
Route::get('/pgds',          [PageController::class, 'pgds'])->name('pgds');
Route::get('/websites',      [PageController::class, 'websites'])->name('websites');
Route::get('/book-demo',     [PageController::class, 'bookDemo'])->name('book-demo');
Route::get('/contact',       [PageController::class, 'contact'])->name('contact');
Route::post('/contact',      [PageController::class, 'contactSubmit'])->name('contact.submit');
Route::post('/book-demo',    [PageController::class, 'bookDemoSubmit'])->name('book-demo.submit');
