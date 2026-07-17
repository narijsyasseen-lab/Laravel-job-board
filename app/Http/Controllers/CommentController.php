<?php

namespace App\Http\Controllers;
use App\Models\comment;
use Illuminate\Http\Request;


class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return redirect('/blog');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return redirect('/blog');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CommentRequest $request)
    {
        $post= Post::findOrFail($request->input('post_id'));
        $comment = new comment();
        $comment->author=request->input('author');
        $comment->content=request->input('content');
        $comment->post_id=request->input('post-id');
        $comment->save();
        return redirect("/blog/{$post->id}")->with('success', 'commment added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return redirect('/blog');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //TODO: this willbe completed in the forms section
    }
}