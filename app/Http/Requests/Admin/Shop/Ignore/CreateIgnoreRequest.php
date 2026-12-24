<?php

namespace App\Http\Requests\Admin\Shop\Ignore;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateIgnoreRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $phone = $this->input('phone');
        if (isset($phone) && is_array($phone)) {
            $phone = array_filter(
                array_map(
                    fn ($item) => is_string($item) ? substr(preg_replace('/[^\d]/', '', $item), -9) : '',
                    $phone
                ),
                fn ($phone) => filled($phone)
            );

            $this->merge(['phone' => $phone]);
        }
    }

    public function rules()
    {
        return [
            'phone'       => ['nullable', 'required_without:email', 'array'],
            'phone.*'     => ['string', 'max:15', 'min:9', 'distinct'],
            'email'       => ['nullable', 'required_without:phone', 'email:dns'],
            'note'        => ['nullable', 'string']
        ];
    }

    public function messages()
    {
        return [
            'phone.min'           => 'Формат номера телефона неверный, должен включать как минимум код оператора!',
        ];
    }

//    public function  attributes()
//    {
//        return [
//            'name' => '<b>[Название]</b>',
//            'weight' => '<b>[Вес]</b>'
//        ];
//    }
}
