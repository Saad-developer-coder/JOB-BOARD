<?php
use App\Http\Controllers\AboutContoller;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;

//these are public routes
Route::get('/', IndexController::class);
Route::get('/about', AboutContoller::class);
Route::get('/contact', ContactController::class);




    Route::get('/dashboard', [JobController::class, 'dashboard']);
    Route::resource('job', JobController::class);
   



Route::resource('tag', TagController::class);

Route::get('/signup', [AuthController::class, 'showSignupForm'])->name('signup');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');

Route::post('/signup', [AuthController::class, 'signup']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// Protected routes
 Route::middleware(['auth'])->group(function () {

Route::resource('blog', PostController::class);
Route::resource('comment', CommentController::class);});


Route::middleware('OnlyMe')->group(function () {

    Route::get('/about', AboutContoller::class);
    // Additional routes can be added here that are only accessible to the authenticated user
});
