<?php

namespace App\Http\Controllers\Admin\Shop\Category;

use App\Http\Controllers\Controller;
use App\Models\Shop\Product;
use App\Services\Category\CategoryService;
use Illuminate\Http\Request;

class CategoryProductsController extends Controller
{
    public function __invoke(Request $request, int $id)
    {
        try {
            $type = (string) $request->route('type', 'category');
            $category = (new CategoryService)->find($type, $id);

            return [
                'success' => [
                    'body' => view('admin.shop.category.partials._products',
                        [
                            'category' => $category,
                            'products' => Product::query()->adminByCategory($category),
                        ])->render(),
                    'header' => 'Товары — ' . e($category->name),
                ],
            ];
        } catch (\Throwable $e) {
            return ['errors' => [$e->getMessage()]];
        }
    }
}
