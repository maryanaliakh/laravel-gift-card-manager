<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CardsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {return redirect('/login');});
Route::get('/register', [AuthController::class, 'getRegisterPage'])->name('register');
Route::get('/login', [AuthController::class, 'getLoginPage'])->name('login');

Route::post('/register', [AuthController::class, 'signUp'])->name('signUp');
Route::post('/login', [AuthController::class, 'signIn'])->name('signIn');

Route::middleware('auth')->group(function () {
    Route::get('/cards/create', [CardsController::class, 'getForm'])->name('cards.form');
    Route::get('/cards', [CardsController::class, 'getCards'])->name('cards');
    Route::get('/cards/{id}', [CardsController::class, 'getOneCard'])->whereNumber('id')->name('cards.one');

    Route::post('/cards/create', [CardsController::class, 'create'])->name('cards.create');
    Route::get('/cards/{id}/edit', [CardsController::class, 'edit'])->whereNumber('id')->name('cards.edit');
    Route::post('/cards/{id}/edit', [CardsController::class, 'update'])->whereNumber('id')->name('cards.update');
    Route::get('/cards/{id}/delete', [CardsController::class, 'delete'])->whereNumber('id')->name('cards.delete');

    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
});
