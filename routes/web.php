<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Home');
});

Route::get('/users', function () {
    $user = 'Ben';
    // return Inertia::render('User/All');
    return inertia('User/All', [
        // data dioper ke halaman view dengan props
        'user' => $user
    ]);
});
