<?php
namespace App\Http\Controllers;
use App\Models\Tag;
use App\Models\Post;
use Illuminate\Http\Request;

class TagController extends Controller
{
    function index(): \Illuminate\Contracts\View\Factory|\Illuminate\View\View
    {
        //Eloquent ORM ->get all data from post table
      $data = Tag::all();
      //pass the data to the view
      return view('Tag.index', ['tags' => $data,"pageTitle" => "tags"]);
    }
    function show($id){
        $tag = Tag::findOrFail($id);
        return view('Tag.index', ['tags' => [$tag], "pageTitle" => $tag->title]);
    }
    function create(){
        $tag= Tag::create( [
            'title' => 'Software Engineering',
        ]);
        return redirect(to: '/tags' );
    }
   function testManyToMany(){
    // 1. جلب منشورات موجودة بالفعل في جدولك (5 و 7) لحل مشكلة الـ null
    $post5 = Post::find(5); 
    $post7 = Post::find(7); 

    // 2. عمل الـ sync باستخدام IDs للتاغات موجودة بالفعل في جدولك (4 و 5 و 6)
    // استخدمنا sync لمنع تكرار الربط عند تحديث الصفحة
    $post5->tags()->sync([4, 6]); 
    $post7->tags()->sync([4, 5]);

    // 3. إرجاع النتيجة لرؤية البيانات والعلاقات التي تم ربطها بنجاح
    return response()->json([
        'post5_tags' => $post5->tags,
        'post7_tags' => $post7->tags,
        'tag4_posts' => Tag::find(4)->posts,
        'tag5_posts' => Tag::find(5)->posts,
        'tag6_posts' => Tag::find(6)->posts,
    ]);
    $tag = Tag::find(1);
    $tag->posts ()->attach([5, 7]); // جلب جميع المنشورات المرتبطة بالتاغ
    return response()->json([
        'tag' => $tag->title,
        'posts' => $tag->posts
    ]);
}

    
}