<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/docs', fn () => response()->view('docs'));

Route::get('/docs/openapi.yaml', function () {
    return response()->file(public_path('openapi.yaml'), [
        'Content-Type' => 'application/yaml',
    ]);
});
