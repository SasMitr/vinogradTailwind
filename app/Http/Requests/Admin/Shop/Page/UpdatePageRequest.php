<?php

namespace App\Http\Requests\Admin\Shop\Page;

use App\Models\Shop\Page;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePageRequest extends FormRequest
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

        $page = $this->route('page');

        if (is_string($page) || is_int($page)) {
            $page = Page::query()->find($page);
        }

        if ($page instanceof Page) {
            $this->merge(['slug' => $page->slug]);
        }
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
                Rule::unique('vinograd_pages', 'slug')->ignore($this->route('page')),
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
