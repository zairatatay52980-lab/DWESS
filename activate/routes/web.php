<?php

<<<<<<< HEAD
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActivityController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/zaira', function() {
    return "Holaa Zairaaaa";
});

Route::get('/about.blade', function(){
    return view('about');
});

Route::get('/about.blade', function(){
    return view('about', ['nombre' => 'ACTIVATE']);
});

Route::get('/about/{nombre}', function (string $nombre){
    return view('about', ['nombre' => $nombre]);
});
=======
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::view('/about', 'about')->name('about');

Route::permanentRedirect('/actividades', '/activities');
>>>>>>> e919779406a5a17c37eaa36c1a8331a77dc2bee8

<<<<<<< HEAD
Route::get('/activities', [ActivityController::class, 'index'])
    ->name('activities.index');

<<<<<<< HEAD


=======
Route::get('/actividades', fn () => redirect()->route('activities.index', status: 301));



Route::get('/activities/create', [ActivityController::class, 'create'])
    ->name('activities.create');

Route::post('/activities', [ActivityController::class, 'store'])
    ->name('activities.store');

Route::get('/activities/{activity}', [ActivityController::class, 'show'])
    ->name('activities.show');
    
Route::get('/activities/{activity}', [ActivityController::class, 'show'])
    ->name('activities.show');
=======
Route::resource('activities', ActivityController::class);
>>>>>>> 9d2f67244268a033c350d93dda0d4524c685094c

Route::get('/categories/{category:slug}', [CategoryController::class, 'show'])
    ->name('categories.show');

Route::get('/users/{user}', [UserController::class, 'show'])
    ->name('users.show');

<<<<<<< HEAD
/*
Route::controller(ActivityController::class)
->prefix('activities')
->name('activities.')
->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/{id}', 'show')->whereNumber('id')->name('show');
});
*/
>>>>>>> e919779406a5a17c37eaa36c1a8331a77dc2bee8
=======
Route::get('/contact', [ContactController::class, 'create'])
    ->name('contact.create');

Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');

Route::resource('contact-messages', ContactMessageController::class)
    ->only(['index', 'show', 'update', 'destroy']);
>>>>>>> 9d2f67244268a033c350d93dda0d4524c685094c
