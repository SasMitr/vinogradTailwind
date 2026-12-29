<?php

namespace App\Http\Controllers\Admin\Shop\Delivery;

use App\Http\Controllers\Controller;
use App\Models\Shop\DeliveryMethod;

class IndexDeliveryController extends Controller
{
    public function __invoke()
    {
        return view('admin.shop.delivery.index', [
            'deliveries' => DeliveryMethod::query()->orderBy('sort')->orderBy('id')->get(),
        ]);
    }
}
