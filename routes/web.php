<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AccountController;

Route::get('/', function () {
    return redirect()->route('accounts.index');
});

// Sąskaitų sąrašas
Route::get('/accounts', [AccountController::class, 'index'])->name('accounts.index');

// Nauja sąskaita
Route::get('/accounts/create', [AccountController::class, 'create'])->name('accounts.create');
Route::post('/accounts',       [AccountController::class, 'store'])->name('accounts.store');

// Pridėti lėšų
Route::get('/accounts/{account}/add',  [AccountController::class, 'showAdd'])->name('accounts.add');
Route::post('/accounts/{account}/add', [AccountController::class, 'add']);

// Nuskaičiuoti lėšas
Route::get('/accounts/{account}/withdraw',  [AccountController::class, 'showWithdraw'])->name('accounts.withdraw');
Route::post('/accounts/{account}/withdraw', [AccountController::class, 'withdraw']);

// Ištrinti sąskaitą
Route::delete('/accounts/{account}', [AccountController::class, 'destroy'])->name('accounts.destroy');
