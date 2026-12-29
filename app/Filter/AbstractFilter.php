<?php

namespace App\Filter;

use Illuminate\Contracts\Database\Eloquent\Builder;
use Stringable;

abstract class AbstractFilter implements Stringable
{
    public function __invoke(Builder $query, $next)
    {
        return $next($this->apply($query));
    }

    abstract public function title(): string;

    abstract public function key(): string;

    abstract public function apply(Builder $query): Builder;

    abstract public function values(): array;

    abstract public function view(): string;

    public function requestValue(?string $index = null, mixed $default = null): mixed
    {
        $path = 'filters.' . $this->key();

        if ($index !== null && $index !== '') {
            $path .= '.' . $index;
        }

        return request($path, $default);
    }

    public function requestValues(): array
    {
        $values = $this->requestValue();

        if (!is_array($values)) {
            $values = $values === null ? [] : [$values];
        }

        return array_values(array_filter(
            array_map('intval', $values),
            fn (int $id) => $id > 0
        ));
    }

    public function name(?string $index = null): string
    {
        return str($this->key())
            ->wrap('[', ']')
            ->prepend('filters')
            ->when($index !== null && $index !== '', fn ($str) => $str->append("[$index]"))
            ->value();
    }

    public function id(?string $index = null): string
    {
        return str($this->name($index))
            ->slug('_')
            ->value();
    }

    public function __toString(): string
    {
        return view($this->view(), [
            'filter' => $this,
        ])->render();
    }
}
