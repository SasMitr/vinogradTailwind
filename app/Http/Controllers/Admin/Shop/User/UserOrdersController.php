<?php

namespace App\Http\Controllers\Admin\Shop\User;

use App\Http\Controllers\Controller;
use App\Models\Shop\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserOrdersController extends Controller
{
    public function __invoke(Request $request, User $user)
    {
        $user->load(['orders.delivery']);
        if ($request->ajax()) {
            return response()->json([
                'success' => [
                    'body' => view('admin.user.partials.orders', [
                        'user' => $user,
                        'orders' => $user->orders
                    ])->render(),
                    'header' => 'Заказы юзера - ' . $user->name
                ]
            ]);
        }
        return view('admin.shop.user.orders');
    }
}
