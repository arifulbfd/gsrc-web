<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// })->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::livewire('/', 'pages::home.home')->name('home');

Route::livewire('/blogs', 'pages::blog.index')->name('blogs');
Route::livewire('/blogs/{slug}', 'pages::blog.show')->name('blog.show');

Route::livewire('/courses', 'pages::course.index')->name('courses');
Route::livewire('/course/{slug}', 'pages::course.show')->name('course.show');

Route::livewire('/team', 'pages::team.index')->name('team');
Route::livewire('/about', 'pages::about.index')->name('about');
Route::livewire('/contact', 'pages::contact.contact')->name('contact');

require __DIR__.'/settings.php';
