<?php

namespace App\Http\Controllers\Admin\Shop\Page;

use App\Http\Controllers\Controller;
use App\Models\Shop\Page;
use App\Services\Page\PageSortService;
use Illuminate\Http\Request;

class SortPageController extends Controller
{
    public function __construct(private readonly PageSortService $sortService)
    {
    }

    public function up(Request $request, Page $page)
    {
        $this->sortService->moveUp($page);

        return $this->response($request, $page);
    }

    public function down(Request $request, Page $page)
    {
        $this->sortService->moveDown($page);

        return $this->response($request, $page);
    }

    private function response(Request $request, Page $page)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => ['id' => $page->id],
            ]);
        }

        return redirect()->route('admin.page.index');
    }
}
