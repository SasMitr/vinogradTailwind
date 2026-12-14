<?php

namespace App\Http\Controllers;

use App\Models\Shop\Customer;
use App\Models\Shop\Order\Delivery;
use App\Models\Shop\Order\Order;
use App\Models\Shop\Product;
use App\Models\Shop\Profile;
use App\Models\Shop\Similar;
use App\Models\Shop\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SupportController extends Controller
{
    public function userMigrate()
    {
//        Переносим контактные данные из User в Profile
//        $users = User::query()->with('profile')->get();
//        foreach ($users as $item) {
//            if ($item->delivery) {
////                dd($item);
//                $item->profile()->create([
//                    'postal_code' => $item->delivery['index'],
//                    'address' => $item->delivery['address'],
//                    'phone' => $item->delivery['phone'] ? array(preg_replace("/[^\d]/", '', $item->delivery['phone'])) : null
//                ]);
//
//
////                dd($item->delivery);
//
//
//            }
//        }


        return 'OK';
    }

    public function orderMigrate()
    {
        //        Переносим контактные данные из Order в Customer
        $orders = Order::query()->where('id', '>', 1939)->get();

        foreach ($orders as $order) {

            if ($order->customer_id) { continue; }

            if ($order->user_id && !in_array($order->user_id, ['1', '2', '3', '4'])) {
                $this->setOfUserId($order);
                continue;
            }
            if (isset($order->customerr['email'])) {
//                dd($order, isset($order->customerr['email']));
                $this->setOfEmail($order);
                continue;
            }

            $this->setCustomer($order);
//            dd($order);

        }
        return 'OK';
    }

    private function setOfUserId(Order $order)
    {
        return DB::transaction(function () use ($order) {

            //   есть user_id но нет профайла
            $user = User::query()->find($order->user_id);
            if (!$user->profile) {
                $user->profile()->create([
                    'postal_code' => $order->delivery['index'] ?? null,
                    'address' => $order->delivery['address'] ?? null,
                    'phone' => collect([$order->customerr['phone'] ?? null, $order->customerr['other_phone'] ?? null])->filter()

                ]);

                return $user;
            }

            //   есть user_id и профайл, редактируем
//            dd($user, $order->customerr);
            $user->name = $user->name > $order->customerr['name'] ?: $order->customerr['name'];
            $user->save();

            $user->profile->postal_code = $user->profile->postal_code ?? $order->delivery['index'];
            $user->profile->address = $user->profile->address ?? $order->delivery['address'];
            $user->profile->phone = collect($user->profile->phone)->merge(collect([$order->customerr['phone'] ?? null, $order->customerr['other_phone'] ?? null]))->filter()->unique();
            $user->profile->save();

            return $user;
        });

    }

    private function setOfEmail(Order $order): User
    {
        return DB::transaction(function () use ($order) {

            // Юзера нет в базе, создаем юзера и юзер-профайл
            if(!$user = User::query()->where('email', $order->customerr['email'])->first()) {
                $password = Str::random(16);

                $user = User::query()->create([
                    'name' => $order->customerr['name'] ?? $order->customerr['email'],
                    'email' => $order->customerr['email'],
                    'password' => Hash::make($password)
                ]);

//                dd($order);

                $user->profile()->create([
                    'postal_code' => $order->delivery['index'] ?? null,
                    'address' => $order->delivery['address'] ?? null,
                    'phone' => collect([$order->customerr['phone'] ?? null, $order->customerr['other_phone'] ?? null])->filter()

                ]);

                $order->user_id = $user->id;
                $order->customer_id = null;
                $order->save();

                return $user;
            }

            // Юзер уже есть нет профайла
            if(!$user->profile) {

                $user->profile()->create([
                    'postal_code' => $order->delivery['index'] ?? null,
                    'address' => $order->delivery['address'] ?? null,
                    'phone' => collect([$order->customerr['phone'] ?? null, $order->customerr['other_phone'] ?? null])->filter()
                ]);
                $user->name = $user->name > $order->customerr['name'] ?: $order->customerr['name'];
                $user->save();

                $order->user_id = $user->id;
                $order->customer_id = null;
                $order->save();

                return $user;
            }

            // Юзер есть профайл есть
            $user->name = $user->name > $order->customerr['name'] ?: $order->customerr['name'];
            $user->save();

            $user->profile->postal_code = $user->profile->postal_code ?? $order->delivery['index'];
            $user->profile->address = $user->profile->address ?? $order->delivery['address'];
            $user->profile->phone = collect($user->profile->phone)->merge(collect([$order->customerr['phone'] ?? null, $order->customerr['other_phone'] ?? null]))->filter()->unique();
            $user->profile->save();

            $order->user_id = $user->id;
            $order->customer_id = null;
            $order->save();

            return $user;
        });
    }

    private function setCustomer(Order $order)
    {
//        dd($order, $order->customerr);
        if ($profile = Profile::query()->whereLike('phone', '%'. $order->customerr['phone'] .'%')->first()) {
//            dd($profile, $order);
            $order->user_id = $profile->user_id;
            $order->customer_id = null;
            $order->save();
            return $order;
        }
        return DB::transaction(function () use ($order) {

            if (isset($order->customerr['phone'])) {

                $customer = Customer::query()->whereLike('phone', '%'. ignorPhone($order->customerr['phone']) .'%')->first();
//                dd($order, $customer, (!$customer && isset($order->customerr['other_phone'])));
                if($customer) {
                    $order->customer()->associate($customer);
                    $order->user_id = null;
                    $order->save();
                    return $order;
                }

                if (isset($order->customerr['other_phone'])) {

                    $customer = Customer::query()->whereLike('phone', '%'. ignorPhone($order->customerr['other_phone']) .'%')->first();

                    if ($customer) {
                        $order->customer()->associate($customer);
                        $order->user_id = null;
                        $order->save();
                        return $order;
                    }
                }

            }
//            dd(333, !$customer, isset($order->customerr['other_phone']));
            $customer = Customer::create([
                'name' => $order->customerr['name'],
                'postal_code' => $order->delivery['index'] ?? null,
                'address' => $order->delivery['address'] ?? null,
                'phone' => collect([$order->customerr['phone'] ?? null, $order->customerr['other_phone'] ?? null])->filter()->unique()
            ]);
            $customer->save();
            $order->customer()->associate($customer);
            $order->user_id = null;
            $order->save();

//            dd($order, $customer);

            return $order;
        });
    }

    public function deliveryMigrate(): JsonResponse
    {
//        dd(123);
        $migratedCount = 0;
        $skippedCount = 0;

        DB::transaction(function () use (&$migratedCount, &$skippedCount) {
            Order::query()
                ->whereNotNull('delivery')
                ->orderBy('id')
                ->chunkById(200, function ($orders) use (&$migratedCount, &$skippedCount) {
                    foreach ($orders as $order) {
                        // Берем сырое значение из БД через getRawOriginal,
                        // чтобы имя колонки 'delivery' не конфликтовало со связью delivery()
                        $rawDelivery = $order->getRawOriginal('delivery');

                        $data = is_string($rawDelivery)
                            ? json_decode($rawDelivery, true)
                            : (array) $rawDelivery;

                        if (empty($data) || !is_array($data)) {
                            $skippedCount++;
                            continue;
                        }

                        Delivery::updateOrCreate(
                            ['order_id' => $order->id],
                            [
                                'postal_code' => $data['index'] ?? null,
                                'address'     => $data['address'] ?? null,
                                'method_id'   => $data['method_id'] ?? null,
                                'method_name' => $data['method_name'] ?? null,
                                'cost'        => $data['cost'] ?? 0,
                                'weight'      => $data['weight'] ?? 0,
                            ]
                        );

                        $migratedCount++;
                    }
                });
        });

        return response()->json([
            'status'   => 'done',
            'migrated' => $migratedCount,
            'skipped'  => $skippedCount,
        ]);
    }
}
