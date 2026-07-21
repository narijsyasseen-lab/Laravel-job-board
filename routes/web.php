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

//##Protected Routes
Route::middleware('auth')->group(function(){
    Route::resource('blog', PostController::class);//->except(['destroy']);
    Route::resource('comments', CommentController::class);//->only(['show']);
});

Route::middleware('onlyMe')->group(function(){
    Route::get('/about', AboutController::class);

});