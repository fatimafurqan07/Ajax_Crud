<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::all();
        // gets ALL records from database table
        return view('posts', compact('posts'));
    }

    public function store(Request $request)
    {
        $post = new Post();
        $post->name = $request->name;
        $post->email = $request->email;
        $post->save();
    }

    public function edit($id)
    {
        return Post::find($id);
    }

    public function update(Request $request, $id)
    {
        $post = Post::find($id);
        $post->name = $request->name;
        $post->email = $request->email;
        $post->save();
    }

    public function destroy($id)
    {
        $post = Post::find($id);
        $post->delete();
    }
}