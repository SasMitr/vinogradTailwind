<?php

namespace App\Http\Controllers\Admin\Shop\Delivery;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Shop\Delivery\CreateDeliveryRequest;
use App\Models\Shop\DeliveryMethod;
use App\Support\Transaction;
use Illuminate\Http\Request;

class CreateDeliveryController extends Controller
{
    public function form(Request $request)
    {
        if ($request->ajax()) {
            return response()->json([
                'success' => [
                    'body' => view('admin.shop.delivery.partials._form')->render(),
                    'header' => 'Добавить способ доставки',
                ],
            ]);
        }

        return view('admin.shop.delivery.create');
    }

    public function create(CreateDeliveryRequest $request)
    {
        $transaction = new Transaction();

        $transaction->setAction(function ()  use ($request) {
            $delivery = DeliveryMethod::create($request);

            return $request->ajax()
                ? [
                    'success' => view('admin.shop.delivery.partials._tr', ['delivery' => $delivery])->render(),
                    'id' => $delivery->id,
                ]
                : redirect()->route('admin.delivery.index');
        });

        $transaction->setError(function (\Throwable $e)  use ($request) {
            return $request->ajax()
                ? ['errors' => $e->getMessage()]
                : back()->withErrors([$e->getMessage()]);
        });

        return $transaction->execute();
    }
}
