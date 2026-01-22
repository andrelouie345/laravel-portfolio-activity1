<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home'); 


Route::get('/about', function() {
    $name = 'Andre Louie B. Dulay';
    $course = 'BS Information Technology';
    $university = 'Central Mindanao University';

    return view('about', [
        'name'=>  $name,
        'course' => $course,
        'university' => $university
    ]);
})->name('about');

Route::get('/projects', function () {
    $projects = [
        ['title' => 'project 1', 'description' => 'My first laravel project'],
        ['title' => 'project 2', 'description' => 'My first frontend project'],
        ['title' => 'project 3', 'description' => 'My first backend project'],
    ];
    return view('projects', ['projects'=> $projects]);
})->name('projects'); 


Route::get('/contact', function () {
    $email = 's.dulay.andrelouie@cmu.edu.ph'; // Replace with YOUR email
    $phone = '+63 975 603 1810'; // Replace with YOUR phone

    return view('contact', [
        'email' => $email,
        'phone' => $phone
    ]);
})->name('contact');
