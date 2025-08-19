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

    Route::middleware('role:admin')->group(function () {

Route::delete('/blog/{id}', [PostController::class,'destroy']);
});

//editors admin
Route::middleware('role:editor,admin')->group(function () {
    
Route::get('/blog/create', [PostController::class,'create']);
Route::post('/blog', [PostController::class,'store']);


Route::middleware('can:update,post')->group(function () {
    Route::get('/blog/{post}/edit', [PostController::class,'edit']);
Route::put('/blog/{post}', [PostController::class,'update']);

});


});


// Route::resource('blog', PostController::class);
//viewers
Route::middleware('role:viewer,editor,admin')->group(function () {
    Route::get('/blog', [PostController::class, 'index']);
    Route::get('/blog/{id}', [PostController::class, 'show']);
Route::resource('comment', CommentController::class);});

});



//admin





Route::middleware('OnlyMe')->group(function () {

    Route::get('/about', AboutContoller::class);
    // Additional routes can be added here that are only accessible to the authenticated user
});
