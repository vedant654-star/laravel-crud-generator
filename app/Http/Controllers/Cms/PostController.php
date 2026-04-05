<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::published()->with('categories')->latest('published_at')
                     ->paginate(10);
        return view('cms.home', compact('posts'));
    }

    public function show(string $slug)
    {
        $post = Post::published()->where('slug', $slug)->with(['categories', 'tags', 'author'])->firstOrFail();
        $prev = Post::published()->where('published_at', '<', $post->published_at)->latest('published_at')->first();
        $next = Post::published()->where('published_at', '>', $post->published_at)->oldest('published_at')->first();
        return view('cms.single', compact('post', 'prev', 'next'));
    }
}
