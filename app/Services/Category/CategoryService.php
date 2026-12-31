<?php

namespace App\Services\Category;

use App\Models\Shop\Category;
use App\Models\Shop\Country;
use App\Models\Shop\Selection;
use InvalidArgumentException;
use RuntimeException;

class CategoryService
{
    private const MODELS = [
        'category' => Category::class,
        'selection' => Selection::class,
        'country' => Country::class,
    ];

    private const LABELS = [
        'category' => 'Категория по назначению',
        'selection' => 'Селекционер',
        'country' => 'Страна происхождения',
    ];

    public function modelClass(string $type): string
    {
        if (!isset(self::MODELS[$type])) {
            throw new InvalidArgumentException("Неизвестный тип категории: {$type}");
        }

        return self::MODELS[$type];
    }

    public function label(string $type): string
    {
        if (!isset(self::LABELS[$type])) {
            throw new InvalidArgumentException("Неизвестный тип категории: {$type}");
        }

        return self::LABELS[$type];
    }

    public function countryOptions(): array
    {
        return Country::query()
            ->orderBy('name')
            ->pluck('name', 'id')
            ->all();
    }

    public function find(string $type, int $id): Category
    {
        $modelClass = $this->modelClass($type);

        return $modelClass::query()->findOrFail($id);
    }

    public function create(string $type, array $data): Category
    {
        $modelClass = $this->modelClass($type);

        return $modelClass::add($data);
    }

    public function update(Category $category, array $data): Category
    {
        return $category->edit($data);
    }

    public function delete(Category $category): void
    {
        if ($category->productsQuery()->exists()) {
            throw new RuntimeException('Нельзя удалить: у категории есть продукты.');
        }

        $category->delete();
    }

    public function toggleStatus(Category $category): void
    {
        $category->toggleStatus();
    }
}
