<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;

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

#- - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - home - - - - - - - - - - - - - - - - - - - - - - - - - - - - 
Route::get('/', function () {
    return redirect()->route('auth.login.index');
})->name('home');

#- - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - auth - - - - - - - - - - - - - - - - - - - - - - - - - - - - 
Route::prefix('auth')->name('auth.')->group(function () {
    #Users authentication
    Route::view('login', 'auth.login.index')->name('login.index');

    Route::post('login', [AuthController::class, 'login'])->name('login.store');

    #Sign up
    Route::view('sign-up', 'auth.register.index')->name('register.index');

    Route::post('sign-up', [AuthController::class, 'register'])->name('register.store');

    # Logout
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
});