<?php

use Illuminate\Support\Facades\Route;

// Portfolio Routes
Route::get('/', function () {
    return view('portfolio.index');
})->name('portfolio.index');

Route::get('/about', function () {
    return view('portfolio.about');
})->name('portfolio.about');

Route::get('/skills', function () {
    return view('portfolio.skills');
})->name('portfolio.skills');

Route::get('/projects', function () {
    return view('portfolio.projects');
})->name('portfolio.projects');

Route::get('/contact', function () {
    return view('portfolio.contact');
})->name('portfolio.contact');
