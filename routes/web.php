<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

/* ===== Pages ===== */
Route::get('/', [PageController::class, 'dashboard'])->name('dashboard');
Route::get('/cashier', [PageController::class, 'cashier'])->name('cashier');
Route::get('/transactions', [PageController::class, 'transactions'])->name('transactions');
Route::get('/catalog', [PageController::class, 'catalog'])->name('catalog');
Route::get('/customers', [PageController::class, 'customers'])->name('customers');
Route::get('/expenses', [PageController::class, 'expenses'])->name('expenses');
Route::get('/settings', [PageController::class, 'settings'])->name('settings');

/* ===== Services (Catalog) ===== */
Route::post('/catalog', [ServiceController::class, 'store'])->name('catalog.store');
Route::put('/catalog/{service}', [ServiceController::class, 'update'])->name('catalog.update');
Route::delete('/catalog/{service}', [ServiceController::class, 'destroy'])->name('catalog.destroy');

/* ===== Customers ===== */
Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
Route::put('/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');
Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');
Route::get('/customers/{customer}', [CustomerController::class, 'show'])->name('customers.show');

/* ===== Transactions ===== */
Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
Route::get('/transactions/{transaction}/receipt', [TransactionController::class, 'receipt'])->name('transactions.receipt');
Route::delete('/transactions/{transaction}', [TransactionController::class, 'destroy'])->name('transactions.destroy');

/* ===== Expenses ===== */
Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');

/* ===== Settings ===== */
Route::post('/settings', [SettingController::class, 'store'])->name('settings.store');
Route::get('/settings/export', [SettingController::class, 'export'])->name('settings.export');
Route::post('/settings/reset', [SettingController::class, 'reset'])->name('settings.reset');
