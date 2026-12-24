<?php

namespace App\Http\Controllers\Admin\Blog\Category;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Blog\BlogCategoryRequest;
use App\Models\Blog\Category;
use App\Support\Transaction;
use Illuminate\Http\Request;

class BlogCategoryUpdateController extends Controller
{
    public function form(Request $request, Category $category)
    {
        if ($request->ajax()) {
            return response()->json([
                'success' => [
                    'body' => view('admin.blog.category.partials._form', compact('category'))->render(),
                    'header' => 'Редактировать категорию: ' . $category->name,
                ],
            ]);
        }

        return view('admin.blog.category.edit', compact('category'));
    }

    public function edit(BlogCategoryRequest $request, Category $category)
    {
        $transaction = new Transaction();

        $transaction->setAction(function () use ($request, $category) {
            $category->edit($request->validated());
            $category->loadCount('posts');

            return $request->ajax()
                ? ['success' => view('admin.blog.category.partials._tr', compact('category'))->render()]
                : redirect()
                    ->route('admin.blog.categories.index')
                    ->with('success', "Категория «{$category->name}» обновлена.");
        });

        $transaction->setError(function (\Throwable $e) use ($request) {
            return $request->ajax()
                ? ['errors' => $e->getMessage()]
                : back()->withErrors([$e->getMessage()]);
        });

        return $transaction->execute();
    }
}
