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
        $postsCount = $category->posts()->count();
        return [
            'success' => [
                'body' => view('admin.components.confirm', [
                    'route' => route('admin.blog.categories.delete', $category),
                    'text' => 'Удалить категорию ' . $category->name,
                    'module' => 'redirect',
                    'body' => $postsCount ? '<p class="rounded-lg border border-yellow-200 bg-yellow-50 px-3 py-2 text-yellow-800">К записи привязано ' . $postsCount . ' ' . trans_choice('пост|поста|постов', $postsCount) . '. Удалить запись нельзя, пока к ней привязаны посты.</p>' : ''
                ])->render(),
                'header' => 'Удалить запись #' . $category->id . '?',
            ]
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
