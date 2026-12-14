<?php

namespace App\Services\Order;

use App\Mail\AccountCreatedMail;
use App\Models\DTO\DeliveryOrderData;
use App\Models\Shop\Customer;
use App\Models\Shop\Order\Order;
use App\Models\Shop\User;
use App\Services\OrderService;
use App\Status\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class OrderCreateService
{
    public function create(Request $request, $status): Order
    {
        $newUser = null;
        $plainPassword = null;

        $ownerKeys = $this->resolveOrderOwner($request, $newUser, $plainPassword);

        $order = Order::create(array_merge($ownerKeys, [
            'current_status' => $status,
            'statuses_json' => [ new Status($status, time()) ],
            'created_at' => time(),
        ]));

        $order->delivery()->create((DeliveryOrderData::default())->toArray());

        // Отправляем письмо из очереди только после коммита транзакции и только если заказ создал НЕ админ
        if ($newUser && $plainPassword && !is_admin()) {
            DB::afterCommit(function () use ($newUser, $plainPassword) {
                Mail::to($newUser->email)->queue(new AccountCreatedMail($newUser, $plainPassword));
            });
        }
        return $order->fresh(['user.profile', 'customer']);
    }

    private function resolveOrderOwner(Request $request, ?User &$newUser, ?string &$plainPassword): array
    {
        $name = $request->input('customer.name');
        $email = $request->input('customer.email');
        $phones = array_values($request->input('customer.phone', []));

        $authUser = $request->user();

        // 1. Авторизован обычный пользователь (НЕ админ) -> привязываем заказ к нему
        if ($authUser && !is_admin()) {
            $this->syncUserProfile($authUser, $name, $phones);

            return [
                'user_id'     => $authUser->id,
                'customer_id' => null,
            ];
        }

        // 2. Заказ создает гость или администратор, указан email -> ищем в users или регистрируем нового клиента
        if (filled($email)) {
            $generatedPassword = Str::random(10);

            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name'     => $name,
                    'password' => Hash::make($generatedPassword),
                ]
            );

            if ($user->wasRecentlyCreated) {
                $newUser = $user;
                $plainPassword = $generatedPassword;
            }

            $this->syncUserProfile($user, $name, $phones);

            return [
                'user_id'     => $user->id,
                'customer_id' => null,
            ];
        }

        // 3. Email не указан -> ищем среди зарегистрированных юзеров по телефону в profiles
        $existingUser = $this->findUserByPhone($phones);

        if ($existingUser) {
            $this->syncUserProfile($existingUser, $name, $phones);

            return [
                'user_id'     => $existingUser->id,
                'customer_id' => null,
            ];
        }

        // 4. В users не нашли -> ищем в customers по телефону или создаем нового гостя
        $customer = $this->resolveGuestByPhone($name, $phones);

        return [
            'user_id'     => null,
            'customer_id' => $customer->id,
        ];
    }

    private function findUserByPhone(array $phones): ?User
    {
        $searchPatterns = $this->extractSearchPhones($phones);

        if (empty($searchPatterns)) {
            return null;
        }

        return User::whereHas('profile', function ($query) use ($searchPatterns) {
            $query->where(function ($subQuery) use ($searchPatterns) {
                foreach ($searchPatterns as $digits) {
                    $subQuery->orWhere('phone', 'like', '%' . $digits . '%');
                }
            });
        })->first();
    }

    private function resolveGuestByPhone(?string $name, array $phones): Customer
    {
        $searchPatterns = $this->extractSearchPhones($phones);
        $customer = null;

        if (!empty($searchPatterns)) {
            $customer = Customer::where(function ($query) use ($searchPatterns) {
                foreach ($searchPatterns as $digits) {
                    $query->orWhere('phone', 'like', '%' . $digits . '%');
                }
            })->first();
        }

        if ($customer) {
            $existingPhones = Arr::wrap($customer->phone);
            $mergedPhones = array_values(array_unique(array_merge($existingPhones, $phones)));

            $customer->update([
                'name'  => filled($name) ? $name : $customer->name,
                'phone' => $mergedPhones,
            ]);

            return $customer;
        }

        return Customer::create([
            'name'  => $name,
            'phone' => $phones,
        ]);
    }

//   Извлекает последние 9 цифр из каждого номера телефона для поиска через LIKE.
    private function extractSearchPhones(array $phones): array
    {
        $patterns = [];

        foreach ($phones as $phone) {
            $patterns[] = substr($phone, -9);
        }

        return array_unique($patterns);
    }

    private function syncUserProfile(User $user, ?string $name, array $phones): void
    {
        if ($user->wasRecentlyCreated || blank($user->name)) {
            $user->update(['name' => $name]);
        }

        $existingPhones = $user->profile?->phone ?? [];
        $mergedPhones = array_values(array_unique(array_merge($existingPhones, $phones)));

        $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            ['phone' => $mergedPhones]
        );
    }
}

