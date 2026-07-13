<?php

namespace App\Http\Controllers\api\v1;
use App\Models\Post;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PostApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data =Post::paginate(25); //get all data from post table
        return response($data, 200); //return the data as json response
    }

    /**
     * Store a newly created resource in storage.
     */
   // 1. دالة إنشاء بوست جديد
public function store(Request $request)
{
    $data = Post::create($request->all());

    return response()->json([
        'message' => 'post created successfully',
        'data'    => $data
    ], 201);
}

// 2. دالة عرض بوست محدد بـ ID
public function show(string $id)
{
    $data = Post::find($id);
     if (!$data) {
        return response()->json([
            'message' => 'post not found'
        ], 404);
    }
    return response()->json([
        'message' => 'post fetched successfully',
        'data'    => $data
    ], 200);
}
       
    

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = Post::find($id);
        if (!$data) {
            return response()->json([
                'message' => 'post not found'
            ], 404);
        }
        $data->update($request->all());

        return response()->json([
            'message' => 'post updated successfully',
            'data'    => $data
        ], 200);
         
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = Post::find($id);
        if (!$data) {
            return response()->json([
                'message' => 'post not found'
            ], 404);
        }
        $data->delete();

        return response()->json([
            'message' => 'post deleted successfully'
        ], 204);
    }
}
