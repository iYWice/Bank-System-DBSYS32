<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\BankController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\TransactionController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('customers', CustomerController::class);
Route::resource('banks', BankController::class);
Route::resource('loans', LoanController::class);
Route::resource('transactions', TransactionController::class);

Route::post('/customers/{id}/deposit', [TransactionController::class, 'deposit'])->name('customers.deposit');
Route::post('/customers/{id}/withdraw', [TransactionController::class, 'withdraw'])->name('customers.withdraw');

Route::post('/loans/{id}/pay', [TransactionController::class, 'loanPayment'])->name('loans.pay');
Route::post('/loans/approve', [LoanController::class, 'approveLoan'])->name('loans.approve');
