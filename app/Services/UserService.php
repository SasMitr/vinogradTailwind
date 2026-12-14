<?php

namespace App\Services;

use App\Models\Shop\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public static function resolve(array $customer)
    {
        if($customer['email'] && $user = User::query()->where('email', $customer['email'])->first()) {
            return static::upsert($user, $customer);
        }

        if($customer['phone'] && $user = User::query()->whereLike('delivery', '%'.ignorPhone($customer['phone']).'%')->first()) {
            return static::upsert($user, $customer);
        }

//        dd('не нашол', $customer, $user, $user);

        $user = User::create([
            'name' => $customer['name'],
            'email' => $customer['email'],
            'password' => Hash::make(123456789),
        ]);
        event(new Registered($user));
//        $user->save();

        dd($user);

        return 222;
    }

    private static function upsert(User $user, $data)
    {
        $delivery = collect($user->delivery ?? []);
        $user->delivery = $delivery->merge(collect($data)->filter()->except('email'));
        $user->email = $user->email ?: $data['email'] ?? null;



        dd('upsert', $data, $user);
        return $user->id;
    }
}
