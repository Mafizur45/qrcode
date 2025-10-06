<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\TwoStepLoginController;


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

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/login', [TwoStepLoginController::class, 'showEmailForm'])->name('login');
Route::post('/login/email', [TwoStepLoginController::class, 'submitEmail'])->name('login.email');
Route::get('/login/password', [TwoStepLoginController::class, 'showPasswordForm'])->name('login.password.form');
Route::post('/login/password', [TwoStepLoginController::class, 'submitPassword'])->name('login.password');
