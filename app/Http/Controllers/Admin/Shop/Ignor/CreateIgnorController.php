<?php

namespace App\Http\Controllers\Admin\Shop\Ignor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Shop\Ignore\CreateIgnoreRequest;
use App\Models\DTO\IgnoreData;
use App\Services\IgnoreService;
use App\Support\Transaction;
use Illuminate\Http\Request;

class CreateIgnorController extends Controller
{
    public function form(Request $request)
    {
        if ($request->ajax()) {
            return response()->json([
                'success' => [
                    'body' => view('admin.shop.ignor.partials._form')->render(),
                    'header' => 'Добавить в заблокированные'
                ]
            ]);
        }
        return view('admin.shop.ignor.create'); // создать вид
    }

    public function create(CreateIgnoreRequest $request)
    {
        $transaction = new Transaction();
        $transaction->setAction(function ()  use ($request) {

            $ignor = IgnoreService::upsert(
                IgnoreData::fromRequest($request->only('email', 'phone', 'note'))
            );

            return ($request->ajax())
                ? [
                    'success' => view('admin.shop.ignor.partials._tr', ['ignor' => $ignor])->render(),
                    'id' => $ignor->id
                ]
                : redirect()->route('admin.ignores.index');
        });

        $transaction->setError(function (\Throwable $e) use ($request) {
            return ($request->ajax()) ? ['errors' => $e->getMessage()] : back()->withErrors([$e->getMessage()]);
        });

        return $transaction->execute();
    }
}
