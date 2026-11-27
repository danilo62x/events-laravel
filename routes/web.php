<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\AppEventController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// ─── Public site (navbar + footer) ───────────────────────────
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/eventos', [SiteController::class, 'events'])->name('events');
Route::get('/eventos/{slug}', [SiteController::class, 'event'])->name('event');
Route::get('/carrinho', [CartController::class, 'cart'])->name('cart');
Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
Route::get('/meus-ingressos', [CartController::class, 'myTickets'])->name('tickets');
Route::get('/sobre', [SiteController::class, 'about'])->name('about');
Route::get('/contato', [SiteController::class, 'contact'])->name('contact');

// ─── Auth (guest only, blank layout) ─────────────────────────
Route::middleware('guest.mock')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── App (organizer — sidebar + topbar, auth-gated mock) ─────
Route::middleware('auth.mock')->group(function () {
    Route::get('/app', [AppController::class, 'dashboard'])->name('dashboard');
    Route::get('/app/eventos', [AppEventController::class, 'index'])->name('app.events');
    Route::get('/app/eventos/{id}', [AppEventController::class, 'sales'])->whereNumber('id')->name('app.event');
    Route::get('/app/checkin', [AppController::class, 'checkin'])->name('app.checkin');
    Route::get('/app/participantes', [AppController::class, 'attendees'])->name('app.attendees');
    Route::get('/app/financeiro', [AppController::class, 'finance'])->name('app.finance');
    Route::get('/app/configuracoes', [AppController::class, 'settings'])->name('app.settings');
});

// ─── Fallback 404 ────────────────────────────────────────────
Route::fallback(fn () => response()->view('pages.not-found', ['pageTitle' => '404'], 404));
