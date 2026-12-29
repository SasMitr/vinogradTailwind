<?php

namespace App\Http\Controllers\Admin\Blog\Post;

use App\Http\Controllers\Controller;
use App\Models\Blog\Post;
use App\Models\Comment\Comment;
use App\Services\Comment\CommentTreeService;
use App\Services\PostContentService;
use Illuminate\View\View;

class BlogPostShowController extends Controller
{
    public function __construct(private readonly CommentTreeService $treeService)
    {
    }

    public function __invoke(Post $post): View
    {
        $post->load(['category:id,name,slug', 'author:id,name']);
        $post->loadCount('comments');

        $thread = $this->treeService->build(
            Comment::query()->threadForPost($post->id)
        );

        $contents = cache()->get($post->classNameByIDForCache());

        if (empty($contents)) {
            $contents = (new PostContentService)->contents($post);
        }

        return view('admin.blog.post.show', compact('post', 'thread', 'contents'));
    }
}
