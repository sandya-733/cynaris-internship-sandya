<?php

namespace App\Http\Controllers;

use App\Models\Post;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::where('id', '>', 0)
            ->orderBy('created_at', 'desc')
            ->with('comments')
            ->get();

        return response()->json($posts);
    }
}