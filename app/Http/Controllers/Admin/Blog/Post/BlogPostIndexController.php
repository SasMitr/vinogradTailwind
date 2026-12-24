<?php

namespace App\Http\Controllers\Admin\Blog\Post;

use App\Http\Controllers\Controller;
use App\Models\Blog\Post;
use Illuminate\View\View;

class BlogPostIndexController extends Controller
{
    public function __invoke(): View
    {
        $posts = Post::query()
            ->select(['id', 'name', 'slug', 'category_id', 'user_id', 'status', 'featured', 'view', 'date_add'])
            ->with(['category:id,name', 'author:id,name'])
            ->withCount('comments')
            ->orderByDesc('id')
            ->paginate(20);

        return view('admin.blog.post.index', compact('posts'));
    }
}
