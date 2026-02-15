<?php

use App\Http\Controllers\maincontroller;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/second', [maincontroller::class, 'show1']);

Route::get('/home', [maincontroller::class, 'showIndex']);

Route::get('/array', [maincontroller::class, 'showArray']);

Route::get('/array/shuffle', [maincontroller::class, 'shuffleArray']);
Route::get('/array/filter', [maincontroller::class, 'filterArray']);
Route::get('/array/sort', [maincontroller::class, 'sortArray']);