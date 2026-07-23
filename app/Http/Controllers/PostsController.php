<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Post;
use Illuminate\Http\Request;

class PostsController extends Controller
{
    public function index()
    {
//        $post = Post::all();
//        $post = Post::find([1, 2, 3]);
//        $post = Post::where('id', '>', 0)->get();
//        $post = Post::inRandomOrder()->limit(3)->get();
        $post = Post::orderBy('id', 'desc')->get();
        return view('posts.index')->with('posts', $post);
    }
}
