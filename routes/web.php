<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', [
        'title' => 'Laravel Primi Passi'
    ]);
})->name('home');


Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/project', function () {
    return view('project');
})->name('project');