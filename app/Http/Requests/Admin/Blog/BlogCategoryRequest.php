<?php

namespace App\Http\Requests\Admin\Blog;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BlogCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'      => ['required', 'string', 'max:255'],
            'title'     => ['required', 'string', 'max:255'],
            'slug'      => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('vinograd_blog_category', 'slug')->ignore($this->route('category')),
            ],
            'content'   => ['nullable', 'string'],
            'meta_key'  => ['nullable', 'string', 'max:255'],
            'meta_desc' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name'      => 'Название категории',
            'title'     => 'Заголовок',
            'slug'      => 'URL (slug)',
            'content'   => 'Текст категории',
            'meta_key'  => 'Meta Keywords',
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
