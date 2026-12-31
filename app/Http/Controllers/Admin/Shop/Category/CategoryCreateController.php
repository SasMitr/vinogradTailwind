<?php

namespace App\Http\Controllers\Admin\Shop\Category;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Shop\Category\CategoryRequest;
use App\Services\Category\CategoryService;
use App\Support\Transaction;
use Illuminate\Http\Request;

class CategoryCreateController extends Controller
{
    public function form(Request $request)
    {
        $type = (string) $request->route('type', 'category');
        $service = new CategoryService();
        $label = $service->label($type);
        $countries = $type === 'selection' ? $service->countryOptions() : [];

        if ($request->ajax()) {
            return response()->json([
                'success' => [
                    'body' => view('admin.shop.category.partials._form', [
                        'type' => $type,
                        'label' => $label,
                        'countries' => $countries,
                    ])->render(),
                    'header' => 'Добавить: ' . $label,
                ],
            ]);
        }

        return view('admin.shop.category.create', compact('type', 'label', 'countries'));
    }

    public function create(CategoryRequest $request)
    {
        $type = (string) $request->route('type', 'category');
        $service = new CategoryService();

        $transaction = new Transaction();

        $transaction->setAction(function () use ($request, $type, $service) {
            $category = $service->create($type, $request->validated());
            $category->loadProductsCount();

            return $request->ajax()
                ? [
                    'success' => view('admin.shop.category.partials._tr', [
                        'item' => $category,
                        'type' => $type,
                    ])->render(),
                    'id' => $type . '_' . $category->id,
                ]
                : redirect()
                    ->route('admin.category.index')
                    ->with('success', "Запись «{$category->name}» добавлена.");
        });

        $transaction->setError(function (\Throwable $e) use ($request) {
            return $request->ajax()
                ? ['errors' => [$e->getMessage()]]
                : back()->withErrors([$e->getMessage()]);
        });

        return $transaction->execute();
    }
}
