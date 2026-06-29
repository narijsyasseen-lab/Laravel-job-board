
<?php
use App\Http\Controllers\IndexController;
use App\Http\Controllers\JobController;
use Illuminate\Support\Facades\Route;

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










//use Illuminate\Support\Facades\Route;

//Route::get('/', function () {
   // return "Hello World!"; هذه كانت أول تجربة لي في لارافيل، ولكن الآن سأقوم بعرض صفحة ترحيبية بدلاً من ذلك
   // return view('welcome');// هذا هو الملف الذي يحتوي على الصفحة الترحيبية، يمكنك تعديله حسب رغبتك
//});
//Route::get('/new', function () {
    
    //return "Hello World new!";
//});


