<?php

use Illuminate\Support\Facades\Route;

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
    return view('homepage');
})->name('home');
Route::get('task', function () {
    return view('task');
})->name('task');
Route::get('/vip', function () {
    return view('vip');
})->name('vip');
Route::get('/profit', function () {
    return view('profit');
})->name('profit');
Route::get('/my', function () {
    return view('my');
})->name('my');
// authentication
Route::get('/signin', function () {
    return view('authentication.signin');
})->name('signin');

Route::get('/signup', function () {
    return view('authentication.signup'); 
})->name('signup');
Route::get('/forgotpassword', function () {
    return view('authentication.forgotpassword'); 
})->name('forgotpassword');



