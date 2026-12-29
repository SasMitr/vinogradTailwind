<?php

namespace App\Http\Controllers\Admin\Shop\Delivery;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Shop\Delivery\UpdateDeliveryRequest;
use App\Models\Shop\DeliveryMethod;
use App\Support\Transaction;
use Illuminate\Http\Request;

class UpdateDeliveryController extends Controller
{
    public function form(Request $request, DeliveryMethod $delivery)
    {
        if ($request->ajax()) {
            return response()->json([
                'success' => [
                    'body' => view('admin.shop.delivery.partials._form', ['delivery' => $delivery])->render(),
                    'header' => $delivery->name . ' - редактировать',
                ],
            ]);
        }

        return view('admin.shop.delivery.update', ['delivery' => $delivery]);
    }

    public function update(UpdateDeliveryRequest $request, DeliveryMethod $delivery)
    {
        $transaction = new Transaction();

        $transaction->setAction(function ()  use ($request, $delivery) {
            $delivery->edit($request);

            return $request->ajax()
                ? ['success' => view('admin.shop.delivery.partials._tr', ['delivery' => $delivery])->render()]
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
