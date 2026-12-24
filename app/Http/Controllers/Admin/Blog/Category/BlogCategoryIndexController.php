<?php

namespace App\Http\Controllers\Admin\Blog\Category;

use App\Http\Controllers\Controller;
use App\Models\Blog\Category;
use Illuminate\View\View;

class BlogCategoryIndexController extends Controller
{
    public function __invoke(): View
    {
        $categories = Category::query()
            ->select(['id', 'name', 'title', 'slug', 'status'])
            ->withCount('posts')
            ->orderByDesc('id')
            ->paginate(20);

        return view('admin.blog.category.index', compact('categories'));
    }
}
