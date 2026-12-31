<?php

namespace App\Http\Controllers\Admin\Shop\Category;

use App\Http\Controllers\Controller;
use App\Services\Category\CategoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryStatusController extends Controller
{
    public function __invoke(Request $request, int $id): JsonResponse
    {
        $type = (string) $request->route('type', 'category');
        $service = new CategoryService();
        $category = $service->find($type, $id);

        $service->toggleStatus($category);

        return response()->json([
            'success' => ['id' => $category->id],
        ]);
    }
}
