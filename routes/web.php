<?php

use App\Http\Controllers\AppShellController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CalculatorController;
use App\Http\Controllers\GuideController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/features', [PageController::class, 'features'])->name('features');
Route::get('/pricing', [PageController::class, 'pricing'])->name('pricing');
Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap');

Route::get('/calculators', [CalculatorController::class, 'index'])->name('calculators');
Route::get('/calculators/net-salary', [CalculatorController::class, 'salary'])->name('salary-calculator');
Route::get('/calculators/loan', [CalculatorController::class, 'loan'])->name('loan-calculator');
Route::get('/calculators/home-loan', [CalculatorController::class, 'homeLoan'])->name('home-loan-calculator');
Route::get('/calculators/inflation', [CalculatorController::class, 'inflation'])->name('inflation-calculator');

Route::get('/guides', [GuideController::class, 'index'])->name('guides');
Route::get('/guides/budget-template.xlsx', [GuideController::class, 'budgetTemplate'])->name('budget-template');
Route::get('/guides/{slug}', [GuideController::class, 'show'])->name('guide');

Route::prefix('sq')->name('sq.')->middleware('locale:sq')->group(function () {
    Route::get('/', [PageController::class, 'home'])->name('home');
    Route::get('/features', [PageController::class, 'features'])->name('features');
    Route::get('/pricing', [PageController::class, 'pricing'])->name('pricing');
    Route::get('/kalkulatore', [CalculatorController::class, 'index'])->name('calculators');
    Route::get('/llogarit-pagen-neto', [CalculatorController::class, 'salary'])->name('salary-calculator');
    Route::get('/kalkulator-kredie', [CalculatorController::class, 'loan'])->name('loan-calculator');
    Route::get('/kalkulator-kredie-per-shtepi', [CalculatorController::class, 'homeLoan'])->name('home-loan-calculator');
    Route::get('/kalkulator-inflacioni', [CalculatorController::class, 'inflation'])->name('inflation-calculator');
    Route::get('/udhezues', [GuideController::class, 'index'])->name('guides');
    Route::get('/udhezues/shablloni-i-buxhetit.xlsx', [GuideController::class, 'budgetTemplate'])->name('budget-template');
    Route::get('/udhezues/{slug}', [GuideController::class, 'show'])->name('guide');
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:6,1');

    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:login');

    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
        ->middleware('throttle:password-reset')->name('password.email');

    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'send'])
        ->middleware('throttle:6,1')->name('verification.send');

    Route::get('/app/{path?}', AppShellController::class)
        ->where('path', '.*')
        ->middleware('verified')
        ->name('app');
});
