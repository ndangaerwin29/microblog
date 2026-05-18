<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\HashtagController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\CommentController;

Route::get('/', function () {
    return view('home');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

Route::resource('statuses', StatusController::class)
    ->middleware('auth');

Route::post('/follow/{user}', [FollowController::class, 'follow'])
    ->middleware('auth');

Route::delete('/unfollow/{user}', [FollowController::class, 'unfollow'])
    ->middleware('auth');

Route::get('/users', [FollowController::class, 'users'])
    ->middleware('auth');
Route::get('/hashtags/{tag}', [HashtagController::class, 'show']);

Route::get('/notifications', function () {

    $notifications = auth()->user()->notifications;

    return view('notifications.index', compact('notifications'));

})->middleware('auth');

Route::post('/like/{status}', [LikeController::class, 'like'])
    ->middleware('auth');

Route::delete('/unlike/{status}', [LikeController::class, 'unlike'])
    ->middleware('auth');

Route::post('/comments/{status}', [CommentController::class, 'store'])
    ->middleware('auth');

Route::get('/profile/{user}', [ProfileController::class, 'show'])
    ->middleware('auth');

Route::get('/profile/{user}/edit', [ProfileController::class, 'edit'])
    ->middleware('auth');

Route::post('/profile/{user}', [ProfileController::class, 'update'])
    ->middleware('auth');
require __DIR__.'/auth.php';