<?php

namespace App\Http\Requests\Admin\Blog;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BlogPostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'             => ['required', 'string', 'max:255'],
            'category_id'      => ['required', 'integer', 'exists:vinograd_blog_category,id'],
            'description'      => ['nullable', 'string', 'max:1000'],
            'content'          => ['required', 'string'],
            'image'            => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                Rule::dimensions()->maxWidth(900)->maxHeight(600),
                'max:500',
            ],
            'slug'             => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('vinograd_posts', 'slug')->ignore($this->route('post')),
            ],
            'meta'             => ['nullable', 'array'],
            'meta.title'       => ['nullable', 'string', 'max:255'],
            'meta.keywords'    => ['nullable', 'string', 'max:255'],
            'meta.description' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name'        => 'Название статьи',
            'category_id' => 'Категория',
            'description' => 'Краткое описание',
            'content'     => 'Текст статьи',
            'image'       => 'Заглавное изображение',
            'slug'        => 'URL (slug)',
            'meta.title'  => 'Meta Title',
        ];
    }

    public function messages(): array
    {
        return [
            'image.mimes'      => 'Фото должно быть форматов: jpg, jpeg, png.',
            'image.dimensions' => 'Размер фото должен быть не более 900 × 600 px.',
            'image.max'        => 'Максимальный вес фото должен быть не более 500 КБ.',
        ];
    }
}
