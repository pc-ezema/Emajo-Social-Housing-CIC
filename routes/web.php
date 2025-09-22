<?php

use App\Http\Controllers\HomePageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomePageController::class, 'index'])->name('home');
Route::get('/about-us', [HomePageController::class, 'about'])->name('about');
Route::get('/living-with-us', [HomePageController::class, 'living'])->name('living');
Route::get('/complaints', [HomePageController::class, 'complaints'])->name('complaints');
Route::get('/join-the-team', [HomePageController::class, 'join'])->name('join-the-team');
Route::get('/contact-us', [HomePageController::class, 'contact'])->name('contact');
Route::post('/applications', [HomePageController::class, 'storeApplication']);
Route::post('/contact', [HomePageController::class, 'storeContactUs'])->name('contact.store');
Route::post('/complaints', [HomePageController::class, 'storeComplaints']);