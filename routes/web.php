
<?php
use App\Http\Controllers\IndexController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\TagController;

//Route::get(uri:'/', action:function(): Factory|View{
   // return view(view:'welcome');
//});
//Route::get('/', function () {
    //return view('welcome');
//});

//Route::get(uri:'/job', action:[JobController::class, 'index']);
Route::get('/', [IndexController::class, 'index']);
Route::get('/about', [IndexController::class, 'about']);
Route::get('/contact', [IndexController::class, 'contact']);
Route::get('/job',[JobController::class, 'index']);

Route::get('/blog',[PostController::class, 'index']);
Route::get('/blog/create', [PostController::class, 'create']);
Route::get('/blog/delete', [PostController::class, 'delete']);
Route::get('/blog/{id}', [PostController::class, 'show']);

Route::get('/comments',[CommentController::class, 'index']);
Route::get('/comments/create',[CommentController::class, 'create']);

Route::get('/tags',[TagController::class, 'index']);
Route::get('/tags/create', [TagController::class, 'create']);
Route::get('/tags/test-many-to-many', [TagController::class, 'testManyToMany'])->name('tags.testMany');

//use Illuminate\Support\Facades\Route;

//Route::get('/', function () {
   // return "Hello World!"; هذه كانت أول تجربة لي في لارافيل، ولكن الآن سأقوم بعرض صفحة ترحيبية بدلاً من ذلك
   // return view('welcome');// هذا هو الملف الذي يحتوي على الصفحة الترحيبية، يمكنك تعديله حسب رغبتك
//});
//Route::get('/new', function () {
    
    //return "Hello World new!";
//});


