<?php

namespace App\Http\Controllers\Admin\Blog\Category;

use App\Http\Controllers\Controller;
use App\Models\Blog\Category;
use Illuminate\Http\JsonResponse;

class BlogCategoryStatusController extends Controller
{
    public function __invoke(Category $category): JsonResponse
    {
        $category->toggleStatus();

        return response()->json([
            'success' => ['id' => $category->id],
        ]);
    }
}
