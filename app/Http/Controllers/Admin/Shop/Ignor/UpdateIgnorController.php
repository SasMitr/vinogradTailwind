<?php

namespace App\Http\Controllers\Admin\Shop\Ignor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Shop\Ignore\UpdateIgnoreRequest;
use App\Models\Shop\Ignore;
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

    public function update(UpdateIgnoreRequest $request, Ignore $ignor)
    {
        try {
            $ignor->edit($request);

            return ($request->ajax())
                ? ['success' => view('admin.shop.ignor.partials._tr', ['ignor' => $ignor])->render()]
                : redirect()->route('admin.ignores.index');

        } catch (\Exception $e) {
            return ($request->ajax()) ?  ['errors' => $e->getMessage()] : back()->withErrors([$e->getMessage()]);
        }
    }
}
