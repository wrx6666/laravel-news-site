<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MainController::class, 'index'])->name('home');
Route::resource('articles', ArticleController::class)
    ->middlewareFor(['create', 'store', 'edit', 'update', 'destroy'], 'auth:sanctum');
Route::get('/galery/{article}', [MainController::class, 'galery'])->whereNumber('article')->name('galery');
Route::view('/about', 'about')->name('about');

Route::middleware('guest:web')->group(function () {
    Route::get('/signin', [AuthController::class, 'create'])->name('signin');
    Route::post('/signin', [AuthController::class, 'registration'])
        ->middleware('throttle:10,1,register')->name('signin.registration');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1,login')->name('login.authenticate');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum')->name('logout');

Route::get('/contacts', function () {
    $contacts = [
        [
            'label' => 'Электронная почта',
            'value' => 'redaktsiya@example.com',
            'url' => 'mailto:redaktsiya@example.com',
        ],
        [
            'label' => 'Часы работы',
            'value' => 'Понедельник — пятница, 10:00–18:00 (МСК)',
        ],
    ];

    return view('contacts', ['contacts' => $contacts]);
})->name('contacts');
