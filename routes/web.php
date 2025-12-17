<?php

use App\Http\Controllers\CustomerController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('home');
// });
Route::view('/', 'home');

Route::prefix('customers/')->controller(CustomerController::class)->group(function () {
    Route::get('/', 'index');
    Route::get('create', 'create');
    Route::get('edit/{id}', 'edit');
    Route::post('save', 'save');
    Route::post('update/{id}', 'update');
    Route::delete('delete/{id}', 'delete');
});
