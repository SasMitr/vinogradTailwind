<?php

namespace App\Http\Controllers\Admin\Shop\Ignor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Shop\Ignore\CreateIgnoreRequest;
use App\Models\DTO\IgnoreData;
use App\Models\Shop\Order\Order;
use App\Services\IgnoreService;
use App\Support\Transaction;
use Illuminate\Http\Request;

class AddIgnorController extends Controller
{
    public function form(Request $request, Order $order)
    {
        $ignor = IgnoreData::fromRequest([
            'phone' => $order->contact->phone,
            'email' => $order->contact->email,
            'id' => $order->id
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => [
                    'body' => view('admin.shop.ignor.partials._add-form', ['ignor' => $ignor])->render(),
                    'header' => 'Заказ №: ' . $order->id . '. Добавить в заблокированные'
                ]
            ]);
        }
        return view('admin.shop.ignor.add'); // создать вид
    }

    public function store(CreateIgnoreRequest $request)
    {
        $transaction = new Transaction();

        $transaction->setAction(function ()  use ($request) {

            IgnoreService::upsert(
                IgnoreData::fromRequest($request->only('email', 'phone', 'note'))
            );

            return ($request->ajax())
                ? [ 'success' => 'OK', 'id' => 0 ]
                : redirect()->route('admin.ignores.index');
        });

        $transaction->setError(function (\Throwable $e) use ($request) {
            return ($request->ajax()) ? ['errors' => $e->getMessage()] : back()->withErrors([$e->getMessage()]);
        });

        return $transaction->execute();
    }
}
