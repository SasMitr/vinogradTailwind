<?php

namespace App\Http\Controllers\Admin\Shop\Page;

use App\Http\Controllers\Controller;
use App\Models\Shop\Page;
use App\Services\Page\PageSortService;
use App\Support\Transaction;
use Illuminate\Http\Request;

class RemovePageController extends Controller
{
    public function __construct(private readonly PageSortService $sortService)
    {
    }

    public function confirm(Page $page): array
    {
        return [
            'success' => [
                'body' => view('admin.components.confirm', [
                    'route' => route('admin.page.remove', $page),
                    'method' => 'patch',
                    'text' => 'Удалить страницу',
                    'module' => 'redirect',
                ])->render(),
                'header' => 'Удаление страницы - ' . $page->name,
            ],
        ];
    }

    public function remove(Request $request, Page $page)
    {
        $transaction = new Transaction();

        $transaction->setAction(function () use ($request, $page) {
            $page->remove();
            $this->sortService->reindex();

            return $request->ajax()
                ? ['success' => route('admin.page.index')]
                : redirect()->route('admin.page.index');
        });

        $transaction->setError(function (\Throwable $e) use ($request) {
            return $request->ajax()
                ? ['errors' => [$e->getMessage()]]
                : back()->withErrors([$e->getMessage()]);
        });

        return $transaction->execute();
    }
}
