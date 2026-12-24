<?php

namespace App\Http\Controllers\Admin\Shop\Ignor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Shop\Ignore\CreateIgnoreRequest;
use App\Models\Shop\Ignore;
use App\Support\Transaction;
use Illuminate\Http\Request;

class UpdateIgnorController extends Controller
{
    public function form(Request $request, Ignore $ignor)
    {
        if($request->ajax()){
            return response()->json([
                'success' => [
                    'body' => view('admin.shop.ignor.partials._form', ['ignor' => $ignor])->render(),
                    'header' => 'Редактировать заблокированного'
                ]
            ]);
        }
        return view('admin.shop.ignor.update', ['ignor' => $ignor]); // создать вид
    }

    public function update(CreateIgnoreRequest $request, Ignore $ignor)
    {
        $transaction = new Transaction();

        $transaction->setAction(function ()  use ($request, $ignor) {
            $ignor->edit($request);

            return ($request->ajax())
                ? [
                    'success' => view('admin.shop.ignor.partials._tr', ['ignor' => $ignor])->render()
                ]
                : redirect()->route('admin.ignores.index');
        });

        $transaction->setError(function (\Throwable $e) use ($request) {
            return ($request->ajax()) ? ['errors' => $e->getMessage()] : back()->withErrors([$e->getMessage()]);
        });

        return $transaction->execute();
    }
}
