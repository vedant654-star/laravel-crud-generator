<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms\Category;

class CategoryController extends Controller
{
    public function show(string $slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $posts    = $category->posts()->published()->latest('published_at')->paginate(10);
        $archiveTitle       = $category->name;
        $archiveDescription = $category->description;
        return view('cms.archive', compact('posts', 'archiveTitle', 'archiveDescription'));
    }
}
