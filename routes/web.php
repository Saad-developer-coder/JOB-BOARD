<?php
use App\Http\Controllers\commentController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;


Route::get('/', [IndexController::class, 'index']);
Route::get('/about', [IndexController::class, 'about']);
Route::get('/contact', [IndexController::class, 'contact']);

// Blog routes
Route::get('/blog', [PostController::class,'index']);
Route::get('/blog/create', [PostController::class,'create']);
Route::get('/blog/{id}', [PostController::class,'showid']);


Route::delete('/blog/delete', [PostController::class,'delete']);

Route::get("/comments",[commentController::class,"index"]);
Route::get("/comments/create",[commentController::class,"create"]);

Route::get('/tags', [TagController::class,'index']);
Route::get('/tags/create', [TagController::class,'create']);
Route::get('/tags/test-many', [TagController::class,'testManyToMany']);




