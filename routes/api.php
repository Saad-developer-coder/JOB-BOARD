<?php

use App\Http\Controllers\Api\v1\PostApiController;






Route::prefix('v1')->group(function () {

Route::apiResource('post', PostApiController::class);});






