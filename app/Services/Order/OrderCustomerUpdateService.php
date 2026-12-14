<?php

namespace App\Services\Order;

use App\Models\Shop\Customer;
use App\Models\Shop\Order\Order;
use App\Models\Shop\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class OrderCustomerUpdateService
{
    public function update(Order $order, Request $request): Order
    {
        $name = $request->input('customer.name');
        // Массив телефонов (может быть пустым [], если указан email)
        $phones = array_values($request->input('customer.phone', []));

        // Данные для таблицы profiles (без name, так как name лежит в users)
        $profileData = [
            'phone'       => $phones,
            'address'     => $request->input('customer.address'),
            'postal_code' => $request->input('customer.postal_code'),
        ];

        // Сценарий 1: customer[email] не передан или пустой -> редактируем customers (включая name)
        if (!$request->filled('customer.email')) {
            $customerData = array_merge(['name' => $name], $profileData);

            return $this->handleGuestCustomer($order, $customerData);
        }

        // Сценарий 2: customer[email] есть -> обновляем/создаем user (вместе с name) и его profile
        $email = $request->input('customer.email');
        $generatedPassword = Str::random(10);
        $user = $this->resolveUser($email, $name, $profileData, $generatedPassword);

        // Если заказ был гостевым — переводим заказы на юзера и удаляем старую запись из customers
        if ($order->customer_id) {
            $this->migrateCustomerOrdersToUser($order->customer, $user);
        } else {
            $order->update([
                'user_id'     => $user->id,
                'customer_id' => null,
            ]);
        }

        return $order->fresh(['user.profile', 'customer']);
    }

    private function handleGuestCustomer(Order $order, array $customerData): Order
    {
        if ($order->customer) {
            $order->customer->update($customerData);

            return $order->fresh(['customer']);
        }

        $customer = Customer::create($customerData);

        $order->update([
            'user_id'     => null,
            'customer_id' => $customer->id,
        ]);

        return $order->fresh(['customer']);
    }

    private function resolveUser(string $email, string $name, array $profileData, string $plainPassword): User
    {
        // Находим по email или создаем нового пользователя с указанным name
        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name'     => $name,
                'password' => Hash::make($plainPassword),
            ]
        );

        // Если пользователь уже существовал в БД — обновляем ему name на актуальное из формы
        if (!$user->wasRecentlyCreated && $user->name !== $name) {
            $user->update(['name' => $name]);
        }

        // Обновляем или создаем запись в profiles (телефоны и адрес)
        $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            $profileData
        );

        return $user;
    }

    private function migrateCustomerOrdersToUser(?Customer $customer, User $user): void
    {
        if (!$customer) {
            return;
        }

        Order::where('customer_id', $customer->id)->update([
            'user_id'     => $user->id,
            'customer_id' => null,
        ]);

        $customer->delete();
    }
}
