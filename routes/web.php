<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $title = "Laravel Primi Passi";
    return view('home', compact('title'));
})->name('home');


Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/project', function () {
    return view('project');
})->name('project');