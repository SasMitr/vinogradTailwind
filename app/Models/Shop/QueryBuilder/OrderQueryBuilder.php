<?php

namespace App\Models\Shop\QueryBuilder;

use App\Status\Status;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class OrderQueryBuilder extends Builder
{

    public function getAllUserOrders($user_id)
    {
        return $this->where('user_id', $user_id)
            ->orderBy('current_status')
            ->paginate(30);
    }

    public function quantityOrdersByStatus (): array
    {
        return Cache::rememberForever('quantity_orders_by_status', function () {
            return $this->
                select('current_status AS status')->
                selectRaw('COUNT(current_status) AS quantity_orders')->
                whereNotIn('current_status', [Status::COMPLETED, Status::CANCELLED, Status::CANCELLED_BY_CUSTOMER])->
                groupBy('status')->
                get()->
                pluck('quantity_orders', 'status')->
                toArray();
        });
    }

    public function getFilterOrders(Request $request, $status): LengthAwarePaginator
    {
//        Ищем через OR
        return
            $this->with(['user.profile', 'customer'])
                ->when($request->query(),
                function (Builder $query) use ($request, $status) {
                    $query
                        // 1. Поиск по ID в таблице orders
                        ->when($request->anyFilled(['id', 'email', 'phone', 'build']), function (Builder $query) use ($request) {
                            $query->where(function (Builder $orQuery) use ($request) {

                                // 1. Поиск по ID в таблице orders
                                if ($request->filled('id')) {
                                    $orQuery->orWhere('id', $request->input('id'));
                                }

                                // 2. Поиск по дате создания в таблице orders
                                if ($request->filled('build')) {
                                    $orQuery->orWhere('date_build', $request->input('build'));
                                }

                                // 3. Поиск по email в связанной таблице users
                                if ($request->filled('email')) {
                                    $orQuery->orWhereHas('user', function (Builder $userQuery) use ($request) {
                                        $userQuery->where('email', $request->input('email'));
                                    });
                                }

                                // 4. Поиск по phone в profiles ИЛИ customers
                                if ($request->filled('phone')) {
                                    $phone = $request->input('phone');

                                    $orQuery
                                        ->orWhereHas('user.profile', function (Builder $profileQuery) use ($phone) {
                                            $profileQuery->where('phone', 'like', '%' . $phone . '%');
                                        })
                                        ->orWhereHas('customer', function (Builder $customerQuery) use ($phone) {
                                            $customerQuery->where('phone', 'like', '%' . $phone . '%');
                                        });
                                }
                            });
                        });

                },
                function (Builder $query) use ($status) {
                    $query->status($status);
                })->
                orderBy('current_status')->
                orderBy('id', 'desc')->
                paginate(30)->
                withQueryString();
    }



//    public function getFilterOrders(Request $request, $status): LengthAwarePaginator
//    {

//        Ищем через AND

//        return
//            $this->with(['user.profile', 'customer'])
//                ->when($request->query(),
//                    function (Builder $query) use ($request, $status) {
//                        $query
//                            // 1. Поиск по ID в таблице orders
//                            ->when(filled($request->id ?? null), function (Builder $query) use ($request) {
//                                $query->where('id', $request->id);
//                            })
//
//                            // 2. Поиск по дате создания в таблице orders (игнорируем время, ищем за весь день)
//                            ->when(filled($request->build ?? null), function (Builder $query) use ($request) {
//                                $query->where('date_build', $request->build);
//                            })
//
//                            // 3. Поиск по email в связанной таблице users
//                            ->when(filled($request->email ?? null), function (Builder $query) use ($request) {
//                                $query->whereHas('user', function (Builder $userQuery) use ($request) {
//                                    $userQuery->where('email', $request->email);
//                                });
//                            })
//
//                            // 4. Поиск по phone (ищем ИЛИ в профиле юзера, ИЛИ у гостевого заказчика)
//                            ->when(filled($request->phone ?? null), function (Builder $query) use ($request) {
//                                $phone = $request->phone;
//
//                                $query->where(function (Builder $subQuery) use ($phone) {
//                                    $subQuery
//                                        ->whereHas('user.profile', function (Builder $profileQuery) use ($phone) {
//                                            $profileQuery->where('phone', 'like', '%' . ignorPhone($phone) . '%');
//                                        })
//                                        ->orWhereHas('customer', function (Builder $customerQuery) use ($phone) {
//                                            $customerQuery->where('phone', 'like', '%' . ignorPhone($phone) . '%');
//                                        });
//                                });
//                            });
//
//                    },
//                    function (Builder $query) use ($status) {
//                        $query->status($status);
//                    })->
//                orderBy('current_status')->
//                orderBy('id', 'desc')->
//                paginate(30)->
//                appends($request->all());
//    }

    public function status($status): Builder
    {
        return $this->when($status, function (Builder $query, string $status) {
            $query->where('current_status', $status);
        });
//        return $status
//            ? $this->where('current_status', $status)
//            : $this;
    }
}
