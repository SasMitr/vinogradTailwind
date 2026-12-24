<?php

namespace App\Http\Controllers\Admin\Print;

use App\Http\Controllers\Controller;
use App\Models\Shop\Order\Order;
use App\Models\Shop\Order\OrderItem;
use Illuminate\Http\Request;

class PrintsController extends Controller
{
    public function printOrder(Request $request, Order $order)
    {
        $groupedItems = OrderItem::query()->getOrderItemsForPrint($order);

        if ($request->ajax()) {
            return response()->json([
                'success' => view('admin.shop.order.print.order', [
                    'order' => $order,
                    'groupedItems' => $groupedItems,
                ])->render(),
            ]);
        }
        return view('admin.print...'); // создать вид
    }

    public function cn22(Request $request)
    {
        if ($request->ajax()) {
            return response()->json([
                'success' => view('admin.shop.order.print.CN-22')->render(),
            ]);
        }
        return view('admin.print...'); // создать вид
    }

    private function sentOrdersForPrint ($orders, StatusService $statusService, OrderService $orderService): array
    {
        $transaction = new Transaction();

        $transaction->setAction(function ()  use ($orders, $statusService, $orderService) {
            $print_order = '';
            foreach ($orders as $order) {
                $items = OrderItem::getOrderSortedByItems($order);
                $quantityByModifications = OrderItem::getQuantityByModifications($items);

                $count = $orderService->setPrintCount($order);
                $statusService->setPrintStatus($order);

                $print_order .= view('admin.vinograd.order.components.print_order', [
                    'order' => $order,
                    'items' => $items,
                    'quantityByModifications' => $quantityByModifications,
//                    'currency' => Currency::where('code', $order->currency)->first()
                ])->render();
                $print_order .= '<div class="border border-dark"></div>';

            }
            return [
                'success' => [
                    'print_order' => $print_order,
                    'print_count' => '<i class="fa fa-print"></i> Распечатан ' . $count . ' раз'
                ]
            ];
        });

        $transaction->setError(function (\Throwable $e) {
            return ['errors' => [$e->getMessage()]];
        });

        return $transaction->execute();
    }
}
