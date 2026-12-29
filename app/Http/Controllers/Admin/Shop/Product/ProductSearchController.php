<?php

namespace App\Http\Controllers\Admin\Shop\Product;

use App\Http\Controllers\Controller;
use App\Models\Shop\Product;
use Illuminate\Http\Request;

class ProductSearchController extends Controller
{
    public function search(Request $request)
    {
        $query = trim((string) $request->query('q', ''));

        if (mb_strlen($query) < 3) {
            return response()->json(['items' => []]);
        }

        return response()->json([
            'items' => Product::query()->adminSearchProducts($query),
        ]);
    }

    public function row(Product $product)
    {
        $product->load(['category:id,name', 'adminModifications.property:id,name']);

        return response()->json([
            'success' => [
                'id' => $product->id,
                'html' => view('admin.shop.product.partials._row', [
                    'product' => $product,
                ])->render(),
            ],
        ]);
    }
}
