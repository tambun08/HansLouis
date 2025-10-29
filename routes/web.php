<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/hutabyte', function () {
    return view('contoh');
});
Route::get('/new', function () {
    return view('new');
});