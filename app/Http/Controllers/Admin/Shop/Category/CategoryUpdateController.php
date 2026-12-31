<?php

namespace App\Http\Controllers\Admin\Shop\Category;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Shop\Category\CategoryRequest;
use App\Services\Category\CategoryService;
use App\Support\Transaction;
use Illuminate\Http\Request;

class CategoryUpdateController extends Controller
{
    public function form(Request $request, int $id)
    {
        $type = (string) $request->route('type', 'category');
        $service = new CategoryService();
        $category = $service->find($type, $id);
        $label = $service->label($type);
        $countries = $type === 'selection' ? $service->countryOptions() : [];

        if ($request->ajax()) {
            return response()->json([
                'success' => [
                    'body' => view('admin.shop.category.partials._form', [
                        'category' => $category,
                        'type' => $type,
                        'label' => $label,
                        'countries' => $countries,
                    ])->render(),
                    'header' => 'Редактировать: ' . $label . ' — ' . $category->name,
                ],
            ]);
        }

        return view('admin.shop.category.edit', compact('category', 'type', 'label', 'countries'));
    }

    public function edit(CategoryRequest $request, int $id)
    {
        $type = (string) $request->route('type', 'category');
        $service = new CategoryService();
        $category = $service->find($type, $id);

        $transaction = new Transaction();

        $transaction->setAction(function () use ($request, $category, $type, $service) {
            $service->update($category, $request->validated());
            $category->loadProductsCount();

            return $request->ajax()
                ? [
                    'success' => view('admin.shop.category.partials._tr', [
                        'item' => $category,
                        'type' => $type,
                    ])->render(),
                ]
                : redirect()
                    ->route('admin.category.index')
                    ->with('success', "Запись «{$category->name}» обновлена.");
        });

        $transaction->setError(function (\Throwable $e) use ($request) {
            return $request->ajax()
                ? ['errors' => [$e->getMessage()]]
                : back()->withErrors([$e->getMessage()]);
        });

        return $transaction->execute();
    }
}
