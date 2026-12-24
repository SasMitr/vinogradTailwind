<?php

namespace App\Http\Controllers\Admin\Blog\Category;

use App\Http\Controllers\Controller;
use App\Models\Blog\Category;
use App\Support\Transaction;
use Illuminate\Http\Request;

class BlogCategoryDeleteController extends Controller
{
    public function confirm(Category $category): array
    {
        return [
            'success' => [
                'body' => view('admin.blog.category.partials._confirm', [
                    'route' => route('admin.blog.categories.delete', $category),
                    'postsCount' => $category->posts()->count(),
                ])->render(),
                'header' => 'Удалить категорию #' . $category->id . '?',
            ],
        ];
    }

    public function remove(Request $request, Category $category)
    {
        $transaction = new Transaction();

        $transaction->setAction(function () use ($request, $category) {
            $name = $category->name;
            $category->delete();

            return $request->ajax()
                ? ['success' => route('admin.blog.categories.index')]
                : redirect()
                    ->route('admin.blog.categories.index')
                    ->with('success', "Категория «{$name}» удалена.");
        });

        $transaction->setError(function (\Throwable $e) use ($request) {
            return $request->ajax()
                ? ['errors' => $e->getMessage()]
                : back()->withErrors([$e->getMessage()]);
        });

        return $transaction->execute();
    }
}
