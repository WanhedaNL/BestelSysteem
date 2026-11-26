<?php

use App\Http\Controllers\adminController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LogoutController;



Route::post('login',[LoginController::class,'login'])->name('login');







Route::post('/register',[RegisterController::class,'save'])
->name('register.store');
    




Route::post('/logout',[LogoutController::class,'logout'])
->middleware('auth')
->name('logout');

Route::get('/home', function () {
    return view('home');
})->name('home');

Route::get('/menu',function(){
    return view('menu');
})->name('product')
    ->middleware('auth');

Route::middleware('guest')->group(function () {

    Route::get('/login', function () {
        return view('login');
    })->name('login');

    Route::get('/register', function () {
        return view('register');
    })->name('register');

});