<?php

namespace App\Http\Requests\Admin\Shop\Delivery;

use Illuminate\Foundation\Http\FormRequest;

class CreateDeliveryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:vinograd_delivery_methods,slug'],
            'cost' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
            'status' => ['sometimes', 'boolean'],
            'min_weight' => ['nullable', 'integer', 'min:0'],
            'max_weight' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'Название',
            'content' => 'Описание',
            'slug' => 'Slug',
            'cost' => 'Стоимость',
            'price' => 'Цена',
            'status' => 'Статус',
            'min_weight' => 'Минимальный вес',
            'max_weight' => 'Максимальный вес',
        ];
    }
}
