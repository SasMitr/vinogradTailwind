<?php

namespace App\Http\Controllers\Admin\Shop\Category;

use App\Http\Controllers\Controller;
use App\Services\Category\CategoryService;
use App\Support\Transaction;
use Illuminate\Http\Request;

class CategoryDeleteController extends Controller
{
    public function confirm(Request $request, int $id): array
    {
        $type = (string) $request->route('type', 'category');
        $service = new CategoryService();
        $category = $service->find($type, $id);
        $productsCount = $category->productsQuery()->count();

        return [
            'success' => [
                'body' => view('admin.components.confirm', [
                    'route' => route("admin.{$type}.delete", $category->id),
                    'text' => 'Удалить категорию ' . $category->name,
                    'module' => 'redirect',
                    'body' => $productsCount ? '<p class="rounded-lg border border-yellow-200 bg-yellow-50 px-3 py-2 text-yellow-800">К записи привязано ' . $productsCount . ' ' . trans_choice('товар|товара|товаров', $productsCount) . '. Удалить запись нельзя, пока к ней привязаны товары.</p>' : ''
                ])->render(),
                'header' => 'Удалить запись #' . $category->id . '?',
            ],
        ];
    }

    public function remove(Request $request, int $id)
    {
        $type = (string) $request->route('type', 'category');
        $service = new CategoryService();
        $category = $service->find($type, $id);

        $transaction = new Transaction();

        $transaction->setAction(function () use ($request, $category, $service) {
            $name = $category->name;
            $service->delete($category);

            return $request->ajax()
                ? ['success' => route('admin.category.index')]
                : redirect()
                    ->route('admin.category.index')
                    ->with('success', "Запись «{$name}» удалена.");
        });

        $transaction->setError(function (\Throwable $e) use ($request) {
            return $request->ajax()
                ? ['errors' => [$e->getMessage()]]
                : back()->withErrors([$e->getMessage()]);
        });

        return $transaction->execute();
    }
}
