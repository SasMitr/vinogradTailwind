<?php

namespace App\Services\Page;

use App\Models\Shop\Page;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PageSortService
{
    public function moveUp(Page $page): void
    {
        $this->move($page, -1);
    }

    public function moveDown(Page $page): void
    {
        $this->move($page, 1);
    }

    public function append(Page $page): void
    {
        DB::transaction(function () use ($page) {
            $page->sort = (int) Page::query()->max('sort') + 1;
            $page->save();

            $this->setSortValues($this->orderedPages());
        });

        $page->refresh();
    }

    public function reindex(): void
    {
        DB::transaction(function () {
            $this->setSortValues($this->orderedPages());
        });
    }

    private function move(Page $page, int $direction): void
    {
        DB::transaction(function () use ($page, $direction) {
            $pages = $this->orderedPages();

            $index = $pages->search(fn (Page $item) => (int) $item->id === (int) $page->id);

            if ($index === false) {
                throw new \DomainException('Такая страница не найдена.');
            }

            $targetIndex = $index + $direction;

            if (!$pages->has($targetIndex)) {
                return;
            }

            $items = $pages->all();
            [$items[$index], $items[$targetIndex]] = [$items[$targetIndex], $items[$index]];

            $this->setSortValues(collect($items));
        });
    }

    private function orderedPages(): Collection
    {
        return Page::query()->orderedPages();
    }

    private function setSortValues(Collection $pages): void
    {
        $i = 1;
        foreach ($pages as $page) {
            if ((int) $page->sort !== $i) {
                $page->sort = $i;
                $page->save();
            }
            $i++;
        }
    }
}
