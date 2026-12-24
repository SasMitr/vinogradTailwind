<?php

namespace App\Http\Requests\Admin\Shop\Product;

use Illuminate\Foundation\Http\FormRequest;

class ProductExelImportRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'file' => ['required', 'file', 'mimes:xlsx,csv', 'max:10240'],
        ];
    }

    public function messages(): array
    {
        return [
            'file.required' => 'Выберите файл для импорта.',
            'file.mimes' => 'Поддерживаются только файлы формата .xlsx или .csv.',
            'file.max' => 'Размер файла не должен превышать 10 МБ.',
        ];
    }
}
