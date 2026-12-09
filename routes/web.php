<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FlightController;
use App\Http\Controllers\LavatoryBookingController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\LavatoryController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\SavedPostController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/', [PostController::class, 'index'])->name('home');
    Route::resource('posts', PostController::class)->only(['show', 'create', 'store', 'edit', 'update']);
    Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('posts.comments.store');
    Route::get('/comments/{comment}/edit', [CommentController::class, 'edit'])->name('comments.edit');
    Route::put('/comments/{comment}', [CommentController::class, 'update'])->name('comments.update');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::post('/posts/{post}/save', [SavedPostController::class, 'toggle'])->name('posts.save');
    Route::post('/posts/{post}/like', [LikeController::class, 'toggle'])->name('posts.like');
    Route::get('/flight', [FlightController::class, 'show'])->name('flight.show');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/lavatories', [LavatoryController::class, 'index'])->name('lavatories.index');
    Route::get('/lavatories/statuses', [LavatoryController::class, 'statuses'])->name('lavatories.statuses');
    Route::patch('/lavatories/{lavatory}/status', [LavatoryController::class, 'updateStatus'])->name('lavatories.status');
    Route::post('/lavatories/{lavatory}/bookings', [LavatoryBookingController::class, 'store'])->name('lavatories.bookings.store');
    Route::delete('/bookings/{booking}', [LavatoryBookingController::class, 'destroy'])->name('bookings.destroy');
    Route::post('/lavatories/{lavatory}/comments', [CommentController::class, 'storeOnLavatory'])->name('lavatories.comments.store');
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
});
