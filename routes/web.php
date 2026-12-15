<?php

use App\Http\Controllers\DebtorController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\DailyCollectionReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Debtors
Route::get('/debtor', [DebtorController::class, 'index'])
    ->name('debtors.index');

Route::get('/debtor/{debtor}', [DebtorController::class, 'show'])
    ->name('debtors.show');

// Loans
Route::get('/loans', [LoanController::class, 'index'])
    ->name('loans.index');

Route::get('/loans/{loan}', [LoanController::class, 'show'])
    ->name('loans.show');

// Daily Collection Report
Route::get('/reports/daily-collection', [DailyCollectionReportController::class, 'index'])
    ->name('reports.daily-collection');
