<?php

use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\PayrollController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Auth::routes();


Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::resource('income', IncomeController::class);
Route::resource('expense', ExpenseController::class);
Route::resource('payroll', PayrollController::class);

Route::get('income/{id}/receipt', [IncomeController::class, 'receipt'])->name('receipt.pdf');
Route::get( '/financial-report', [HomeController::class, 'financialReport']) ->name('financial.report');
