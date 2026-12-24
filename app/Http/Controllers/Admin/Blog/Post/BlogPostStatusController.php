<?php

namespace App\Http\Controllers\Admin\Blog\Post;

use App\Http\Controllers\Controller;
use App\Models\Blog\Post;
use Illuminate\Http\JsonResponse;

class BlogPostStatusController extends Controller
{
    public function __invoke(Post $post): JsonResponse
    {
        $post->toggledsStatus();
        return response()->json([
            'success' => [ 'id' => $post->id ]
        ]);

//        Cache::forget('posts_home');
    }
}
