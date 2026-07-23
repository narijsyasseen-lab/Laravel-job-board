<?php
use App\Http\Controllers\api\v1\PostApiController;
//use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
//use App\Http\Controllers\CommentController;
//use App\Http\Controllers\TagController;

    //POST /v1/auth/login
    //POST /v1/auth/refersh token
    //GET /v1/auth/me
    //POST /v1/auth/logout

Route::prefix('v1')->group(function () {
    Route::apiResource('post', PostApiController::class);

     Route::prefix('auth')->group(function(){
        Route::post('login',[AuthController::class, 'login']);
        //
        Route::middleware('auth:api')->group(function(){
            Route::get('refresh',[AuthController::class,'refresh']);

            Route::get('me',[AuthController::class,'me']);
            Route::post('logout',[AuthController::class,'logout']);
        });
    });

  
});






//RESTful API routes for Post, Comment, and Tag resources
//request => get post delete put patch
//response => 200, 201, 204, 400, 404, 500
//Route::post('/blog', [PostController::class, 'create']);
  //Route::apiResource('comment', CommentApiController::class);
    //Route::apiResource('tag', TagApiController::class);