<?php
namespace App\Http\Controllers;
use App\Models\Post;
use Illuminate\Http\Request;
class PostController extends Controller
{
    function index(): \Illuminate\Contracts\View\Factory|\Illuminate\View\View
    {
        //Eloquent ORM ->get all data from post table
      $data = Post::Paginate(10); //paginate the data to 10 per page
      //pass the data to the view
      return view('post.index', ['posts' => $data,"pageTitle" => "Blog"]);
    }
    function show($id){
        $post = Post::findOrFail($id);
        return view('post.show', ['post' => $post, "pageTitle" => $post->title]);
    }
    function create(){
       // $post=Post::create(attributes: [
           // 'title' => 'New Post',
            //'body' => 'This is a new post.',
           // 'author' => 'John Doe',
            //'published' => true,
       // ]);
       Post::factory()->count(100)->create();
        return redirect(to: '/blog' );
    }
    function delete(){
        Post::destroy(2);
      
    }
}
