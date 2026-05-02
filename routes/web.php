<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\CalculateController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FallbackController;
use App\Http\Controllers\Utils;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('home', [AboutController::class, 'home']);

Route::get('about', [AboutController::class, 'about']);

Route::group(['prefix' => 'user'], function(){
    
    Route::get('delete', [UserController::class, 'index']);

    Route::get('edit/{id}/{name}', [UserController::class, 'userEditIDName']);

    Route::get('edit/{id}', [UserController::class, 'userEditID'])->name('userID');

    Route::get('{id}/{name}', [UserController::class, 'userInputParam'])->name('userDisplay');

    Route::get('{id}', [UserController::class, 'userInputID'])->name('userIDOnly');

});

Route::get('user-input', [UserController::class, 'show'])->name('user-input.show');

Route::post('user-input', [UserController::class, 'addUser'])->name('user-input.addUser');


Route::get('calculate/{num1}/{num2}', [CalculateController::class, 'index']);

Route::fallback([FallbackController::class, 'displayErrorImage']);


