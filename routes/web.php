<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Home');
});

Route::get('/users', function () {
    $user = [
        'name' => 'Ben',
        'Age' => 20
    ];
    // return Inertia::render('User/All');
    return inertia('User/All', [
        'user' => $user
    ]);
});
