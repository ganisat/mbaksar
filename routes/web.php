<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SegmentController;
use App\Http\Controllers\InteractionController;
use App\Http\Controllers\FollowupController;
use App\Http\Controllers\AfterSalesController;
use App\Http\Controllers\LoyaltyController;

Route::get('/', fn () => redirect()->route('dashboard'))->name('home');

Route::view('/dashboard', 'pages.dashboard')->name('dashboard');

/**
 * CUSTOMERS
 */
Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
Route::get('/customers/{id}', [CustomerController::class, 'show'])->name('customers.show');

/**
 * SEGMENTS
 */
Route::get('/segments', [SegmentController::class, 'index'])->name('segments.index');

/**
 * INTERACTIONS (Customer Timeline)
 */
Route::get('/interactions', [InteractionController::class, 'index'])->name('interactions.index');
Route::post('/interactions', [InteractionController::class, 'store'])->name('interactions.store');

/**
 * FOLLOWUPS & REMINDERS
 * HAPUS Route::view('/followups', ...) karena sudah pakai controller
 */
Route::get('/followups', [FollowupController::class, 'index'])->name('followups.index');
Route::post('/followups', [FollowupController::class, 'store'])->name('followups.store');
Route::patch('/followups/{followup}/done', [FollowupController::class, 'done'])->name('followups.done');
Route::post('/followups/generate-auto', [FollowupController::class, 'generateAuto'])->name('followups.generate');

/**
 * PAGES LAIN (sementara view dulu)
 */
Route::get('/after-sales', [AfterSalesController::class, 'index'])->name('aftersales.index');
Route::post('/after-sales', [AfterSalesController::class, 'store'])->name('aftersales.store');
Route::patch('/after-sales/{complaint}/status', [AfterSalesController::class, 'setStatus'])->name('aftersales.status');


Route::get('/loyalty', [LoyaltyController::class, 'index'])->name('loyalty.index');
Route::post('/loyalty/recalc', [LoyaltyController::class, 'recalc'])->name('loyalty.recalc');
Route::post('/loyalty/redeem', [LoyaltyController::class, 'redeem'])->name('loyalty.redeem');
Route::post('/loyalty/rewards', [LoyaltyController::class, 'rewardStore'])->name('loyalty.rewards.store');
