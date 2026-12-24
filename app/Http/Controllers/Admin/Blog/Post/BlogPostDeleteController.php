<?php

namespace App\Http\Controllers\Admin\Blog\Post;

use App\Http\Controllers\Controller;
use App\Models\Blog\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;

class BlogPostDeleteController extends Controller
{
    public function __invoke(Post $post): RedirectResponse
    {
        $name = $post->name;
        $post->remove();
        Cache::forget('posts_home');

        return redirect()
            ->route('admin.blog.posts.index')
            ->with('success', "Статья «{$name}» удалена.");
    }
}

