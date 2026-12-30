<?php

namespace App\Http\Controllers\Admin\Shop\Page;

use App\Http\Controllers\Controller;
use App\Models\Shop\Page;
use Illuminate\Http\JsonResponse;

class ToggleStatusPageController extends Controller
{
    public function __invoke(Page $page): JsonResponse
    {
        $page->toggledsStatus();

        return response()->json([
            'success' => ['id' => $page->id],
        ]);
    }
}
