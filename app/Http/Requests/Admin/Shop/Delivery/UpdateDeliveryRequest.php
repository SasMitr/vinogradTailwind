<?php

namespace App\Http\Requests\Admin\Shop\Delivery;

use App\Models\Shop\DeliveryMethod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDeliveryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (!$this->exists('slug') || filled($this->input('slug'))) {
            return;
        }

        $delivery = $this->route('delivery');

        if (is_string($delivery) || is_int($delivery)) {
            $delivery = DeliveryMethod::query()->find($delivery);
        }

        if ($delivery instanceof DeliveryMethod) {
            $this->merge(['slug' => $delivery->slug]);
        }
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('vinograd_delivery_methods', 'slug')->ignore($this->route('delivery')),
            ],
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
