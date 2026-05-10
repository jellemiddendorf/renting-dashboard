<?php

use App\Livewire\ItemList;
use App\Http\Controllers\ItemController;
use Illuminate\Support\Facades\Route;

// Hoofdpagina = Livewire ItemList component
Route::get('/', ItemList::class)->name('items.index');
Route::get('/items', ItemList::class);

// De rest via de controller
Route::get('/items/create', [ItemController::class, 'create'])->name('items.create');
Route::post('/items', [ItemController::class, 'store'])->name('items.store');
Route::get('/items/{item}/edit', [ItemController::class, 'edit'])->name('items.edit');
Route::put('/items/{item}', [ItemController::class, 'update'])->name('items.update');


// Route::get('/', function () {
//     return redirect()->route('items.index');
//     // return view('welcome');
// });

// Route::resource('items', ItemController::class);