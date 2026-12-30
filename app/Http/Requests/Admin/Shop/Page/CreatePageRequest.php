<?php

namespace App\Http\Requests\Admin\Shop\Page;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreatePageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('vinograd_pages', 'slug'),
            ],
            'meta_desc' => ['nullable', 'string', 'max:255'],
            'meta_key' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'Название',
            'title' => 'Заголовок',
            'content' => 'Текст страницы',
            'slug' => 'Slug',
            'meta_desc' => 'Meta Description',
            'meta_key' => 'Meta Keywords',
        ];
    }
}
