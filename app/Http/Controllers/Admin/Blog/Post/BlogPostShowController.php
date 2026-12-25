<?php

namespace App\Http\Controllers\Admin\Blog\Post;

use App\Http\Controllers\Controller;
use App\Models\Blog\Post;
use App\Services\PostContentService;
use Illuminate\View\View;

class BlogPostShowController extends Controller
{
    public function __invoke(Post $post): View
    {
        $post->load(['category:id,name,slug', 'author:id,name']);
        $post->loadCount('comments');

        $comments = $post->comments()
            ->with(['author:id,name', 'commentAuthor:id,name'])
            ->latest('id')
            ->limit(10)
            ->get();

        $contents = cache()->get($post->classNameByIDForCache());

        if (empty($contents)) {
            $contents = (new PostContentService)->contents($post);
        }

        return view('admin.blog.post.show', compact('post', 'comments', 'contents'));
    }
}
