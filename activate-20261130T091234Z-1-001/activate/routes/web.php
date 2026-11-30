<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActivityController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/abaut', function () {
    return view('abaut', [
        'nombre' => 'ACTIVATE APP !!',
        'autor' => 'Eathan'
    ]);
})->name('abaut');

Route::get('/abaut/{nombre}', function (string $nombre) {
    return view('abaut', [
        'nombre' => $nombre,
        'autor' => 'Eathan'
    ]);
});

Route::get('/activate', function () {
    return "Probando Eathan";
});

Route::get('/activities', [ActivityController::class, 'index'])
    ->name('activities.index');

Route::get('/activities/{id}', [ActivityController::class, 'show'])
    ->name('activities.show');

Route::get('/probando', function () {
    return "Probando Eathan";
});

