<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome', [
        'tasks' => [
            'Go to th market',
            'Walk the dog',
            'Watch a video tutorial',
        ],
        'emptyTasks' => [],
    ]);
});

Route::view('/about', 'about');
Route::view('/contact', 'contact');
