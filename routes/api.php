<?php
use App\Http\Controllers\api\v1\PostApiController;
//use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
//use App\Http\Controllers\CommentController;
//use App\Http\Controllers\TagController;


//RESTful API routes for Post, Comment, and Tag resources
//request => get post delete put patch
//response => 200, 201, 204, 400, 404, 500
//Route::post('/blog', [PostController::class, 'create']);
Route::prefix('v1')->group(function () {
    Route::apiResource('post', PostApiController::class);
    //Route::apiResource('comment', CommentApiController::class);
    //Route::apiResource('tag', TagApiController::class);
});

