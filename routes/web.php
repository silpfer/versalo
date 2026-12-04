<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('landing'));

Route::post('/signup', function (Request $request) {
    $data = $request->validate([
        'name'  => ['required', 'string', 'max:100'],
        'email' => ['required', 'email', 'max:255'],
    ]);

    logger()->info('Lead', $data);

    return response()->json(['ok' => true]);
})->name('signup');
