<?php

namespace App\Http\Controllers\Admin\Blog\Post;

use App\Http\Controllers\Controller;
use App\Models\Blog\Post;
use Illuminate\Http\JsonResponse;
class BlogPostFeaturedController extends Controller
{
    public function __invoke(Post $post): JsonResponse
    {
        $isFeatured = (int) $post->featured === 1;

        $isFeatured ? $post->setStandart() : $post->setFeatured();

        return response()->json([
            'success' => true,
            'active' => !$isFeatured,
            'label' => !$isFeatured ? 'Да' : 'Нет',
        ]);
    }
}
