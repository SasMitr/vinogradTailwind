<?php

namespace App\Http\Controllers\Admin\Shop\Page;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Shop\Page\CreatePageRequest;
use App\Models\Shop\Page;
use App\Services\Page\PageSortService;
use App\Support\Transaction;
use Illuminate\Http\Request;

class CreatePageController extends Controller
{
    public function __construct(private readonly PageSortService $sortService)
    {
    }

    public function form(Request $request)
    {
        if ($request->ajax()) {
            return response()->json([
                'success' => [
                    'body' => view('admin.shop.page.partials._form')->render(),
                    'header' => 'Добавить страницу',
                ],
            ]);
        }

        return view('admin.shop.page.create');
    }

    public function create(CreatePageRequest $request)
    {
        $transaction = new Transaction();

        $transaction->setAction(function () use ($request) {
            $page = Page::add($request);
            $this->sortService->append($page);

            return $request->ajax()
                ? [
                    'success' => view('admin.shop.page.partials._tr', ['page' => $page])->render(),
                    'id' => $page->id,
                ]
                : redirect()->route('admin.page.index');
        });

        $transaction->setError(function (\Throwable $e) use ($request) {
            return $request->ajax()
                ? ['errors' => $e->getMessage()]
                : back()->withErrors([$e->getMessage()]);
        });

        return $transaction->execute();
    }
}
