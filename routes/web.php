<?php
use App\Http\Controllers\AboutContoller;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;


Route::get('/', IndexController::class);
Route::get('/about', AboutContoller::class);
Route::get('/contact', ContactController::class);
Route::resource('blog', PostController::class);
Route::resource('comment', CommentController::class);
Route::resource('tag', TagController::class);


// Route::get("/comments",[commentController::class,"index"]);
// // Route::post("/comments",[commentController::class,"create"]);

// Route::get('/tags', [TagController::class,'index']);
// // Route::post('/tags', [TagController::class,'create']);
// Route::get('/tags/test-many', [TagController::class,'testManyToMany']);




