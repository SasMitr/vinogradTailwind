<?php

namespace App\Models\Shop\QueryBuilder;

use App\Status\Status;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class OrderItemQueryBuilder extends Builder
{
    public function getOrderItemsForPrint($order)
    {
        return DB::table('vinograd_order_items')
            ->leftJoin('vinograd_products as prod', 'prod.id', '=', 'vinograd_order_items.product_id')
            ->leftJoin('vinograd_product_modifications as prod_mod', 'prod_mod.id', '=', 'vinograd_order_items.modification_id')
            ->leftJoin('vinograd_modifications as mod', 'mod.id', '=', 'prod_mod.modification_id')
            ->where('vinograd_order_items.order_id', $order->id)
            ->select([
                'prod.name as product_name',
                'mod.name as modification_name',
                'vinograd_order_items.quantity as modification_quantity',
            ])
            ->orderBy('product_name', 'asc')
            ->get()
            ->groupBy('modification_name')
            ->map(fn ($items) => [
                'items' => $items,
                'total_quantity' => $items->sum('modification_quantity'),
            ]);
    }
}
