<?php

use App\Http\Controllers\BulletController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [CardController::class, 'index']);

Route::get('/cards', [CardController::class, 'index'])->name('cards.index');
Route::get('/cards/create', [CardController::class, 'create'])->name('cards.create');
Route::post('/cards/create/store', [CardController::class, 'store'])->name('cards.store');
Route::get('/cards/{id}', [CardController::class, 'show'])->name('cards.show');
Route::get('/cards/edit/{id}', [CardController::class, 'edit'])->name('cards.edit');
Route::put('/cards/update/{id}', [CardController::class, 'update'])->name('cards.update');
Route::delete('/cards/destroy/{id}', [CardController::class, 'destroy'])->name('cards.destroy');


Route::get('/bullets', [BulletController::class, 'index'])->name('bullets.index');
Route::get('/bullets/create', [BulletController::class, 'create'])->name('bullets.create');
Route::post('/bullets/create/store', [BulletController::class, 'store'])->name('bullets.store');
