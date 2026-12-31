<?php

namespace App\Http\Controllers\Admin\Shop\Category;

use App\Http\Controllers\Controller;
use App\Models\Shop\Product;
use App\Services\Category\CategoryService;
use App\Services\Category\CategoryShowService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryShowController extends Controller
{
    public function __invoke(Request $request, int $id): View
    {
        $type = (string) $request->route('type', 'category');
        $service = new CategoryService();

        $category = $service->find($type, $id);
        $category->loadProductsCount();

        if ($type === 'selection') {
            $category->load('country');
        }

        return view('admin.shop.category.show',
            [
                'type' => $type,
                'label' => $service->label($type),
                'category' => $category,
                'products' => Product::query()->adminByCategory($category, 10),
            ]
        );
    }
}
