<?php

namespace App\Models\DTO;

use App\Models\Shop\Ignore;
use App\Support\Traits\Makeable;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Fluent;

class IgnoreData
{
    use Makeable;

    public function __construct(
        public readonly array $phone = [],
        public readonly string|null $email = '',
        public readonly string|null $id = '',
        public readonly string|null $note = ''
    ) {}

    public static function fromRequest($data): Fluent
    {
        $data = static::make(...$data);

        $ignor = collect(
            Ignore::getIgnore($data->email, $data->phone) ?: []
        )->filter();

        return new Fluent($ignor->merge(
            collect(
                [
                    'phone' => $data->phone,
                    'email' => $data->email,
                    'note' => $data->id
                        ? 'Заблокировано из заказа №: ' . $data->id . (!isset($ignor['note']) ? '' : PHP_EOL . $ignor['note'])
                        : $data->note,
                ]
            )->filter()
        ));
    }
}
