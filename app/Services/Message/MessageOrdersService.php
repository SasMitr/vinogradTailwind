<?php

namespace App\Services\Message;

use App\Models\Shop\Customer;
use App\Models\Shop\Message;
use App\Models\Shop\Order\Order;
use App\Models\Shop\Profile;
use App\Models\Shop\User;

class MessageOrdersService
{
    public function find(Message $message): ?array
    {
        $user = null;
        $customer = null;

        $email = trim((string) $message->email);

        if ($email !== '') {
            $user = User::query()->where('email', $email)->first();
        }

        if (!$user) {
            $phone = $this->phoneTail($message->phone);

            if ($phone !== '') {
                $user = Profile::query()
                    ->where('phone', 'like', '%' . $phone . '%')
                    ->first()
                    ?->user;

                if (!$user) {
                    $customer = Customer::query()
                        ->where('phone', 'like', '%' . $phone . '%')
                        ->first();
                }
            }
        }

        if ($user) {
            $ordersQuery = Order::query()
                ->with(['delivery', 'user.profile', 'customer'])
                ->where('user_id', $user->id);
            $authorName = $user->name;
        } elseif ($customer) {
            $ordersQuery = Order::query()
                ->with(['delivery', 'user.profile', 'customer'])
                ->where('customer_id', $customer->id);
            $authorName = $customer->name;
        } else {
            return null;
        }

        $orders = $ordersQuery->orderByDesc('id')->get();

        if ($orders->isEmpty()) {
            return null;
        }

        return [
            'orders' => $orders,
            'author_name' => $authorName ?: ($email ?: $message->phone),
        ];
    }

    private function phoneTail(?string $phone): string
    {
        if (blank($phone)) {
            return '';
        }

        $digits = preg_replace('/\D+/', '', $phone);

        if (strlen($digits) < 9) {
            return '';
        }

        return substr($digits, -9);
    }
}
