<?php

namespace App\Http\Controllers\Admin\Blog\Category;

use App\Http\Controllers\Controller;
use App\Models\Blog\Category;
use Illuminate\View\View;

class BlogCategoryShowController extends Controller
{
    public function __invoke(Category $category): View
    {
        $category->loadCount('posts');

        $posts = $category->posts()
            ->reorder()
            ->with(['author:id,name'])
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        return view('admin.blog.category.show', compact('category', 'posts'));
    }
}
