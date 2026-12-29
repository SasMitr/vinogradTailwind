<article class="product-row product--plum">
    <div class="product-row__media">
        <span class="badge badge--gold">Хит сезона</span>
        <img src="{{asset($product->getImage('500x650'))}}" class="" alt="{{$product->name}}">
        <div class="product-row__tools">
            <button class="fav" type="button" data-fav aria-label="Добавить «Атос» в избранное" aria-pressed="false"><svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true"><use href="#icon-heart"/></svg></button>
            <button class="icon-toggle" type="button" data-compare-btn aria-label="Добавить «Атос» к сравнению" aria-pressed="false"><svg width="16" height="16" viewBox="0 0 20 20" aria-hidden="true"><use href="#icon-compare"/></svg></button>
        </div>
    </div>
    <div class="product-row__body">
        <span class="product__kicker">Столовый • очень ранний</span>
        <div class="product-row__title">
            <h3>
                <a href="{{route('shop.product', $product)}}">{{$product->name}}</a>
            </h3>
            <span class="rating"><b>★</b>4.9</span>
        </div>
        <div class="product-row__desc">
            {!! $product->description !!}
        </div>

        <div class="row-specs">
            <span class="spec-pill"><small>Созревание</small><b>100–105 дней</b></span>
            <span class="spec-pill"><small>Морозостойкость</small><b>−24 °C</b></span>
            <span class="spec-pill"><small>Ягода</small><b>18–20 г</b></span>
            <span class="spec-pill"><small>Формат</small><b>саженец / черенок</b></span>
        </div>
    </div>
    <div class="product-row__aside">

        @forelse($product->modifications as $modification)
            <div class="price">
                <div class="price__head">
                    <small>{{$modification->property->name}}</small>
                    <b>{{$modification->price}}</b>
                </div>
                <button class="price__cart" type="button" data-add-to-cart aria-label="Добавить «{{$product->name}} — {{$modification->property->name}}» в корзину">
                    <svg width="15" height="15" viewBox="0 0 24 24" aria-hidden="true"><use href="#icon-cart"/></svg>
                    Купить
                </button>
            </div>
        @empty
            <span class="text-red-400">Нет в наличии</span>
        @endforelse
    </div>
</article>
