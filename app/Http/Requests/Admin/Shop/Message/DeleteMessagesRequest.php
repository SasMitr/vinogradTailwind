<?php

namespace App\Http\Requests\Admin\Shop\Message;

use Illuminate\Foundation\Http\FormRequest;

class DeleteMessagesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:vinograd_messages,id'],
        ];
    }

    public function attributes(): array
    {
        return [
            'ids' => 'Выбранные сообщения',
            'ids.*' => 'Сообщение',
        ];
    }

    public function messages(): array
    {
        return [
            'ids.required' => 'Выберите хотя бы одно сообщение для удаления.',
            'ids.min' => 'Выберите хотя бы одно сообщение для удаления.',
        ];
    }
}
