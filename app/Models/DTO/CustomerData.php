<?php

namespace App\Models\DTO;

use App\Models\Shop\Customer;
use App\Models\Shop\Order\Order;
use App\Models\Shop\User;
use App\Support\Traits\Makeable;
use Illuminate\Http\Request;

class CustomerData
{
    use Makeable;

    public function __construct(
        public string $name,
        public ?string $email,
        public array $phone,
        public ?string $address,
        public ?string $postalCode
    ) {}

    public static function fromOrder(Order $order): ?self
    {
        return $order->user_id
            ? self::fromUser($order->user)
            : self::fromCustomer($order->customer);
    }

    private static function fromUser(User $user): self
    {
        $profile = $user->profile;

        return new self(
            name:         $user->name,
            email:        $user->email,
            phone:        $profile?->phone ?? [],
            address:      $profile?->address ?? '',
            postalCode:   $profile?->postal_code ?? '',
        );
    }

    private static function fromCustomer(Customer $customer): self
    {
        return new self(
            name:         $customer->name,
            email:        null,
            phone:        $customer->phone ?? [],
            address:      $customer->address ?? '',
            postalCode:   $customer->postal_code ?? '',
        );
    }















//    use Makeable;
//
//    public function __construct(
//        public readonly string|null $phone,
//        public readonly string $name,
//        public readonly string|null $email,
//        public readonly string|null $other_phone = ''
//    ) {}
//
//    public static function fromRequest(Request $request): CustomerData
//    {
//        return static::make(...$request->input('customer'));
//    }
}
