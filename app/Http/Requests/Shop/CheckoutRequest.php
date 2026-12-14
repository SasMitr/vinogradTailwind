<?php

namespace App\Http\Requests\Shop;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $customer = $this->input('customer', []);


        if (isset($customer['phone']) && is_array($customer['phone'])) {
            $customer['phone'] = array_values(
                array_filter(
                    array_map(
                        fn ($phone) => is_string($phone) ? preg_replace('/[^\d]/', '', $phone) : '',
                        $customer['phone']
                    ),
                    fn ($phone) => filled($phone)
                )
            );
            $this->merge(['customer' => $customer]);
        }


//        $this->merge([
//            'customer' => array_merge(
//                $this->customer,
//                [
//                    'phone' => preg_replace("/[^\d]/", '', $this->input('customer.phone')),
//                    'other_phone' => preg_replace("/[^\d]/", '', $this->input('customer.other_phone')),
//                ]
//            ),
//        ]);
    }

    public function rules()
    {
        return [
            'delivery.address' => 'sometimes|string',
            'delivery.index' => 'sometimes|regex:/^[0-9a-zA-Z]{6}$/',
            'delivery.slug' => 'exists:vinograd_delivery_methods,slug',
            'customer.name' => 'required|min:3|max:50|string',
            'note' => 'nullable|string',

            'customer.email'   => [
                'nullable',
                'required_without:customer.phone',
                'email',
                'max:255',
            ],

            // Обязателен (минимум 1 номер), если не указан email
            'customer.phone'   => [
                'nullable',
                'required_without:customer.email',
                'array',
                'min:1',
            ],

            // Правила для каждого отдельного номера в массиве
            'customer.phone.*' => [
                'nullable',
                'string',
                'min:9',
                'max:15',
                'distinct',
            ],

//            'customer.phone' => 'required_if:delivery.slug,yandex|nullable|required_without:customer.email|min:9|max:15',
//            'customer.other_phone' => 'nullable|min:9|max:15',
//            'customer.email' => 'nullable|required_without:customer.phone|email',

        ];
    }

    public function attributes(): array
    {
        return [
            'customer.email'   => 'email',
            'customer.phone'   => 'телефоны',
            'customer.phone.*' => 'номер телефона',
        ];
    }

    public function messages()
    {
        return [
            'customer.name.required'           => 'Представьтесь, пожалуйста.',
            'customer.email.required_without'  => 'Оставьте для обратной связи либо Email либо номер телефона.',
            'customer.email.email'             => 'Введите корректный адрес электронной почты.',
            'customer.phone.required_without'  => 'Укажите хотя бы один номер телефона или email.',
            'customer.phone.required_if'       => 'Оставьте номер своего мобильного телефона. На него придет сообщение о доставке посылки.',
            'customer.phone.min'               => 'Необходимо указать минимум один номер телефона.',
            'customer.phone.max'               => 'Оставьте корректный номер телефона.',
            'customer.phone.*.max'             => 'Номер телефона не должен превышать :max символов.',
            'customer.phone.*.distinct'        => 'Номера телефонов не должны дублироваться.',
            'customer.other_phone.min'         => 'Оставьте корректный номер телефона.',
            'customer.other_phone.max'         => 'Оставьте корректный номер телефона.',
            'delivery.index.regex'             => 'Введите индекс почты правильного формата.',
            'delivery.address.string'          => 'Укажите действительный адрес отправки заказа.',
            'delivery.slug.exists'             => 'Что-то пошло не так, попробуйте снова.'
        ];
    }
}
