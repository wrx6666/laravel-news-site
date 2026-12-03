<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\CommentModerationController;
use App\Http\Controllers\MainController;
use App\Models\Article;
use App\Models\Comment;
use Illuminate\Auth\Middleware\Authorize;
use Illuminate\Support\Facades\Route;

Route::get('/', [MainController::class, 'index'])->name('home');
Route::resource('articles', ArticleController::class)
    ->middlewareFor(['create', 'store'], ['auth:sanctum', Authorize::using('create', Article::class)])
    ->middlewareFor(['edit', 'update'], ['auth:sanctum', Authorize::using('update', 'article')])
    ->middlewareFor('destroy', ['auth:sanctum', Authorize::using('delete', 'article')]);

Route::middleware('auth:sanctum')->scopeBindings()->group(function () {
    Route::resource('articles.comments', CommentController::class)
        ->only(['store', 'edit', 'update', 'destroy'])
        ->middlewareFor('store', Authorize::using('comment-on-article', 'article'))
        ->middlewareFor(['edit', 'update'], Authorize::using('update', 'comment'))
        ->middlewareFor('destroy', Authorize::using('delete', 'comment'));
});

Route::middleware(['auth:sanctum', Authorize::using('moderate', Comment::class)])
    ->prefix('moderation/comments')->name('moderation.comments.')->group(function () {
        Route::get('/', [CommentModerationController::class, 'index'])->name('index');
        Route::patch('/{comment}/approve', [CommentModerationController::class, 'approve'])->name('approve');
        Route::patch('/{comment}/reject', [CommentModerationController::class, 'reject'])->name('reject');
    });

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
