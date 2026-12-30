<?php

namespace App\Http\Controllers\Admin\Shop\Page;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Shop\Page\UpdatePageRequest;
use App\Models\Shop\Page;
use App\Support\Transaction;
use Illuminate\Http\Request;

class UpdatePageController extends Controller
{
    public function form(Request $request, Page $page)
    {
        if ($request->ajax()) {
            return response()->json([
                'success' => [
                    'body' => view('admin.shop.page.partials._form', ['page' => $page])->render(),
                    'header' => $page->name . ' - редактировать',
                ],
            ]);
        }

        return view('admin.shop.page.update', ['page' => $page]);
    }

    public function update(UpdatePageRequest $request, Page $page)
    {
        $transaction = new Transaction();

        $transaction->setAction(function () use ($request, $page) {
            $page->edit($request);

            return $request->ajax()
                ? ['success' => view('admin.shop.page.partials._tr', ['page' => $page])->render()]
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
