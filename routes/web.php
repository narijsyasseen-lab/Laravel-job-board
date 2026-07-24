<?php
use App\Http\Controllers\IndexController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OnlyMe;

//##Public Routes
Route::get('/', IndexController::class);

Route::get('/contact', ContactController::class);

Route::get('/job',[JobController::class, 'index']);

Route::resource('tags', TagController::class);

Route::get('/signup',[AuthController::class,"showSignupForm"])->name('signup');
Route::get('/login',[AuthController::class,"showLoginForm"])->name('login');
//php artisan route:list لفحص تيرمينل
Route::post('/signup',[AuthController::class,'signup']);
Route::post('/login',[AuthController::class,'login']);
Route::post('/logout',[AuthController::class,'logout'])->name('logout');

  
    Route::middleware('role:admin')->group(function(){
        //Admin
         
        Route::delete('/blog/{post}',[ PostController::class,'destroy']);
    });

     // Editor,Admin
    Route::middleware('role:editor,admin')->group(function(){
        Route::get('/blog/create', [PostController::class,'create']);
        Route::post('/blog', [PostController::class,'store']);

        Route::middleware('can:update,post')->group(function(){
          Route::get('/blog/{post}/edit',[ PostController::class,'edit']); 
          Route::Patch('/blog/{post}',[ PostController::class,'update']); 
        });

    });

//##Protected Routes
Route::middleware('auth')->group(function(){
    //Viewer, Editor,Admin

    Route::middleware('role:viewer,editor,admin')->group(function(){
        Route::get('/blog', [PostController::class,'index']);
        Route::get('/blog/{post}',[ PostController::class,'show']);
        Route::resource('comments', CommentController::class);
    });
   

  
   
});

Route::middleware('onlyMe')->group(function(){
    Route::get('/about', AboutController::class);
});