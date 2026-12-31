<?php

namespace App\Http\Requests\Admin\Shop\Category;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    private const TABLES = [
        'category' => 'vinograd_categorys',
        'selection' => 'vinograd_selections',
        'country' => 'vinograd_countrys',
    ];

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $type = (string) $this->route('type', 'category');
        $table = self::TABLES[$type] ?? self::TABLES['category'];

        return [
            'name' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique($table, 'slug')->ignore($this->route('id')),
            ],
            'content' => ['nullable', 'string'],
            'meta_key' => ['nullable', 'string', 'max:255'],
            'meta_desc' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'Название',
            'title' => 'Заголовок',
            'slug' => 'URL (slug)',
            'content' => 'Текст',
            'meta_key' => 'Meta Keywords',
            'meta_desc' => 'Meta Description',
        ];
    }

    public function messages(): array
    {
        return [
            'slug.unique' => 'Такой URL (slug) уже используется.',
        ];
    }
}
