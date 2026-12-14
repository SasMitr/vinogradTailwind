<?php

namespace App\Http\Requests\Admin\Shop\Order;

use Illuminate\Foundation\Http\FormRequest;

class OrderDeliveryUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'delivery'             => ['required', 'array'],
            'delivery.address'     => ['nullable', 'string', 'max:255'],
            'delivery.postal_code' => ['sometimes', 'required', 'string', 'regex:/^\d{6}$/'],
            'delivery.method_id'   => ['required', 'integer', 'exists:vinograd_delivery_methods,id'],

            'customer'             => ['required', 'array'],
            'customer.name'        => ['required', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return [
            'delivery.address'     => 'адрес доставки',
            'delivery.postal_code' => 'почтовый индекс',
            'delivery.method_id'   => 'способ доставки',
            'customer.name'        => 'имя получателя',
        ];
    }

    public function messages(): array
    {
        return [
            'delivery.method_id.required' => 'Выберите способ доставки.',
            'delivery.method_id.integer'  => 'Некорректный идентификатор способа доставки.',
            'delivery.method_id.exists'   => 'Выбранный способ доставки не существует.',
            'delivery.postal_code.regex'  => 'Почтовый индекс должен состоять ровно из 6 цифр.',
            'delivery.address.max'        => 'Адрес доставки не должен превышать :max символов.',
            'customer.name.required'      => 'Укажите имя получателя.',
        ];
    }
}
