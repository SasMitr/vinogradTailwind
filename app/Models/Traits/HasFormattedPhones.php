<?php

namespace App\Models\Traits;

    use Illuminate\Database\Eloquent\Casts\Attribute;
    use Illuminate\Support\Arr;

trait HasFormattedPhones
{
    protected function phones(): Attribute
    {
        return Attribute::make(
            get: function (): array {
                $raw = $this->phone;

                if (blank($raw)) {
                    return [];
                }

                $phones = is_string($raw)
                    ? (json_decode($raw, true) ?? [])
                    : Arr::wrap($raw);

                return array_values(array_map(
                    fn (mixed $phone): string => $this->formatPhoneNumber((string) $phone),
                    $phones
                ));
            },
        );
    }

    private function formatPhoneNumber(string $phone): string
    {
        $digits = preg_replace('/\D/', '', $phone);

        return preg_replace(
            [
                '/^(?:375|80|0)?(25|29|33|44)(\d{3})(\d{2})(\d{2})$/',
                '/^(?:7|8)?(9\d{2})(\d{3})(\d{2})(\d{2})$/',
            ],
            [
                '+375 $1 $2 - $3 - $4',
                '+7 $1 $2 - $3 - $4',
            ],
            $digits
        );
    }
}
