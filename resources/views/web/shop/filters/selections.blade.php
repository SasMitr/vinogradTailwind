<div class="filter-group">
    <span class="filter-group__title">{{ $filter->title() }}</span>
    <div class="check-list">
        @foreach($filter->values() as $item)
            <label>
                <input type="checkbox"
                       name="{{ $filter->name((string) $item['id']) }}"
                       value="{{ $item['id'] }}"
                       @checked($filter->requestValue((string) $item['id']))>
                <i></i>
                <a href="{{ route('shop.category.selection', ['slug' => $item['slug']]) }}">{{ $item['name'] }}</a>
                <span class="count">{{ $item['count'] }}</span>
            </label>
        @endforeach
    </div>
</div>
