<?php
namespace App\Http\Controllers;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    function index(): \Illuminate\Contracts\View\Factory|\Illuminate\View\View
    {
        //Eloquent ORM ->get all data from post table
      $data = Comment::all();
      //pass the data to the view
      return view('comment.index', ['comments' => $data,"pageTitle" => "blog "]);
    }
   
    function create(){
       // $comment= Comment::create( [
            //'author' => 'Jone Doe',
            //'content' => 'This is a test comment.',
            //'post_id' =>2,
        //]);
        Comment::factory(5)->create();
        return redirect(to: '/comments' );
    }
}