@php
    $activeCategory = $currentCategory ?? null;
    $activeCategoryId = $activeCategory && $activeCategory->category_field === 'category'
        ? (int) $activeCategory->id
        : null;
@endphp

<div class="side-card side-categories">
    <div class="side-filters__head">
        <h3>{{ $filter->title() }}</h3>
    </div>
    <ul class="side-categories__list">
        <li>
            <a href="{{ route('shop.category') }}"
               @class(['is-active' => request()->routeIs('shop.category', 'shop.category.page')])>Все сорта</a>
            <span class="count">{{ $filter->total() }}</span>
        </li>
        @foreach($filter->values() as $item)
            <li>
                <a href="{{ route('shop.category.category', ['slug' => $item['slug']]) }}"
                   @class(['is-active' => $activeCategoryId !== null && $activeCategoryId === (int) $item['id']])>{{ $item['name'] }}</a>
                <span class="count">{{ $item['count'] }}</span>
            </li>
        @endforeach
    </ul>
</div>
