<?php
use App\Http\Controllers\JobController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return "hello world";
});
Route::get('/job', [JobController::class, 'index']);  