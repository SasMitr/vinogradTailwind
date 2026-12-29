<?php

namespace App\Http\Controllers\Admin\Shop\Delivery;

use App\Http\Controllers\Controller;
use App\Models\Shop\DeliveryMethod;
use Illuminate\Http\JsonResponse;

class ToggleStatusDeliveryController extends Controller
{
    public function __invoke(DeliveryMethod $delivery): JsonResponse
    {
        $delivery->toggledsStatus();

        return response()->json([
            'success' => ['id' => $delivery->id],
        ]);
    }
}
