<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms\Tag;

class TagController extends Controller
{
    public function show(string $slug)
    {
        $tag   = Tag::where('slug', $slug)->firstOrFail();
        $posts = $tag->posts()->published()->latest('published_at')->paginate(10);
        $archiveTitle       = 'Tag: ' . $tag->name;
        $archiveDescription = null;
        return view('cms.archive', compact('posts', 'archiveTitle', 'archiveDescription'));
    }
}
