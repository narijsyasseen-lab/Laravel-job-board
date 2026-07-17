<?php

namespace App\Http\Controllers;
use App\Models\Post;
use Illuminate\Http\Request;
use App\Http\Requests\BlogPostRequest;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         //Eloquent ORM ->get all data from post table
         $data = Post::latest()->paginate(10); //paginate the data to 10 per page
         //pass the data to the view
         return view('post.index', ['posts' => $data,"pageTitle" => "Blog"]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('post.create', ["pageTitle" => "Blog - Create New Post"]);
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(BlogPostRequest $request)
{
    $Post = new Post();
    $Post->title = $request->input('title');
    $Post->author = $request->input('author');
    $Post->body = $request->input('body');
    $Post->published =$request->has('published') ;  
    $Post->save(); 
    return redirect('/blog')->with('success', 'Post created successfully!');

}
    public function show(string $id)
    {
        $post = Post::findOrFail($id);
        return view('post.show', ['post' => $post, "pageTitle" => $post->title]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $post=Post::findOrFail($id);
        return view('post.edit', ["post"=>$post,"pageTitle" => "Blog - Edit Post " . $post-> title ]);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BlogPostRequest $request, string $id)
    {
        
         $Post =Post::findOrFail($id);
         $Post->title = $request->input('title');
         $Post->author = $request->input('author');
         $Post->body = $request->input('body');
         $Post->published =$request->has('published') ;
         $Post->save(); 
         return redirect('/blog')->with('success', 'Post Update successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
       $Post =Post::findOrFail($id);
       $Post->delete(); 
       return redirect('/blog')->with('success', 'Post Deleted successfully!');
    }
}
