<?php

namespace App\Http\Requests\Admin\Shop\Order;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Route;

class CreateOrderRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $customer = $this->input('customer', []);
        if (isset($customer['phone']) && is_array($customer['phone'])) {
            $customer['phone'] = array_filter(
                array_map(
                    fn ($phone) => is_string($phone) ? preg_replace('/[^\d]/', '', $phone) : '',
                    $customer['phone']
                ),
                fn ($phone) => filled($phone)
            );

            $this->merge(['customer' => $customer]);
        }
    }

    public function rules()
    {
        return [
            'customer'             => ['required', 'array'],
            'customer.name'        => ['required', 'string', 'max:255'],
            'customer.email'       => ['nullable', 'required_without:customer.phone', 'email', 'max:255'],

            // Может быть пустым массивом (0 номеров), если есть email.
            // Если email нет — required_without потребует непустой массив.
            'customer.phone'       => ['nullable', 'required_without:customer.email', 'array'],
            'customer.phone.*'     => ['string', 'max:20', 'min:9', 'regex:/^(?:(?:375|80|0)?(?:25|29|33|44)\d{7}|(?:7|8)?9\d{9})$/', 'distinct'],
        ];
    }

    public function messages()
    {
        return [
            'customer.name.required'           => 'Укажите имя заказчика.',
            'customer.email.required_without'  => 'Укажите email или хотя бы один номер телефона.',
            'customer.email.email'             => 'Введите корректный адрес электронной почты.',
            'customer.phone.required_without'  => 'Укажите хотя бы один номер телефона или email.',
            'customer.phone.min'               => 'Необходимо указать минимум один номер телефона.',
            'customer.phone.*.regex'           => 'Введите корректный мобильный номер Беларуси или России.',
            'customer.phone.*.distinct'        => 'Номера телефонов не должны дублироваться.',
        ];
    }
}
