<?php
use Illuminate\Support\Facades\Route;

Route::get('/autorizaciones', function () {
    return response()->json(['status' => 'ok']);
});

