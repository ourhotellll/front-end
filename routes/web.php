<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home');
Route::view('/', 'pages.home')->name('home');
Route::view('/about', 'pages.about')->name('about');
Route::view('/rooms', 'pages.rooms')->name('rooms');
Route::view('/booking', 'pages.booking')->name('booking');
Route::view('/gallery', 'pages.gallery')->name('gallery');
Route::view('/contact', 'pages.contact')->name('contact');