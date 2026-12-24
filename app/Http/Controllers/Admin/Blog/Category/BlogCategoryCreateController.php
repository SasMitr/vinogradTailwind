<?php

namespace App\Http\Controllers\Admin\Blog\Category;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Blog\BlogCategoryRequest;
use App\Models\Blog\Category;
use App\Support\Transaction;
use Illuminate\Http\Request;

class BlogCategoryCreateController extends Controller
{
    public function form(Request $request)
    {
        if ($request->ajax()) {
            return response()->json([
                'success' => [
                    'body' => view('admin.blog.category.partials._form')->render(),
                    'header' => 'Добавить категорию',
                ],
            ]);
        }

        return view('admin.blog.category.create');
    }

    public function create(BlogCategoryRequest $request)
    {
        $transaction = new Transaction();

        $transaction->setAction(function () use ($request) {
            $category = Category::add($request->validated());
            $category->loadCount('posts');

            return $request->ajax()
                ? [
                    'success' => view('admin.blog.category.partials._tr', compact('category'))->render(),
                    'id' => $category->id,
                ]
                : redirect()
                    ->route('admin.blog.categories.index')
                    ->with('success', "Категория «{$category->name}» добавлена.");
        });

        $transaction->setError(function (\Throwable $e) use ($request) {
            return $request->ajax()
                ? ['errors' => $e->getMessage()]
                : back()->withErrors([$e->getMessage()]);
        });

        return $transaction->execute();
    }
}
