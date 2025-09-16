<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/images/{filename}', function ($filename) {
    $path = public_path('images/' . $filename);
    if (!File::exists($path)) {
        abort(404);
    }
    return response()->file($path);
});
