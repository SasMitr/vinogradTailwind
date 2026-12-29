@extends('web.layouts.left_sidebar')

@php
    $brandName = 'Лоза';
    $currentName = $product->name;
    $activeModifications = $product->modifications;
    $pricedModifications = $activeModifications->isNotEmpty() ? $activeModifications : $product->adminModifications;
    $priceModification = $pricedModifications->sortBy(fn ($m) => (float) $m->price->raw())->first();
    $priceValue = $priceModification ? (float) $priceModification->price->raw() : 0.0;
    $priceFormatted = number_format($priceValue, 2, '.', '');
    $productTitle = "{$product->name} — купить по цене {$priceFormatted} BYN в Минске | {$brandName}";

    $plainText = static function ($html): string {
        $text = html_entity_decode(strip_tags((string) $html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return trim(preg_replace('/\s+/u', ' ', $text));
    };
    $metaDescriptionSource = $plainText($product->meta['description'] ?? '');
    $bodyDescriptionSource = $plainText($product->description ?: $product->content);
    $descriptionSource = mb_strlen($metaDescriptionSource) >= 100 ? $metaDescriptionSource : $bodyDescriptionSource;
    $productDescription = "{$product->name} — саженец винограда из питомника «Лоза» по цене {$priceFormatted} BYN. {$descriptionSource}";
    if (mb_strlen($productDescription) > 170) {
        $productDescription = mb_substr($productDescription, 0, 170);
        $productDescription = preg_replace('/\s+\S*$/u', '', $productDescription);
        $productDescription = rtrim($productDescription, " \t\n\r\0\x0B.,;:—-");
        $productDescription .= '.';
    }
    if (mb_strlen($productDescription) < 150) {
        $productDescription = "{$product->name} — саженец винограда из питомника «Лоза» по цене {$priceFormatted} BYN. Доставка по Минску и всей Беларуси, бережная упаковка и гарантия приживаемости.";
    }
    $productImage = $product->getImage('500x650') ?: asset('images/brand/logo-vinograd-v-minske.png');
    $productSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $product->name,
        'description' => $productDescription,
        'sku' => (string) $product->id,
        'url' => url()->current(),
        'image' => [$productImage],
        'brand' => [
            '@type' => 'Brand',
            'name' => $brandName,
        ],
        'offers' => [
            '@type' => 'Offer',
            'url' => url()->current(),
            'priceCurrency' => 'BYN',
            'price' => $priceFormatted,
            'availability' => $activeModifications->isNotEmpty() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
            'itemCondition' => 'https://schema.org/NewCondition',
        ],
    ];
@endphp

@section('title', $productTitle)
@section('description', $productDescription)
@section('robots', 'index, follow')
@section('og_type', 'product')
@section('og_image', $productImage)

@push('schema')
<script type="application/ld+json">
@json($productSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
</script>
@endpush

@section('breadcrumbs')
    <a href="{{ route('shop.category') }}">Каталог</a>
    <i>/</i>
    <a href="{{route('shop.category.category', ['slug' => $product->category->slug])}}">{{$product->category->name}}</a>
    <i>/</i>
    <span class="current">{{ $product->name }}</span>
@endsection

@section('sortbar')
    <span class="sortbar__count">Артикул: <b>LZ-{{ str_pad((string) $product->id, 3, '0', STR_PAD_LEFT) }}</b></span>
    <a class="sortbar__link" href="{{ route('shop.category') }}">Все сорта каталога →</a>
@endsection

@section('main-content')

    <main class="inner-main">
        <div class="product-layout">
            @php
                $galleryPreviews = $product->getGallery('630x700');
                $galleryOriginals = collect($product->getGallery())->keyBy(fn ($path) => basename($path));
                $galleryItems = [
                    [
                        'preview' => asset($product->getImage('630x700')),
                        'full' => asset($product->getImage()),
                        'alt' => $product->name . ' — саженец винограда, фото 1',
                    ],
                ];
                foreach ($galleryPreviews as $index => $image) {
                    $galleryItems[] = [
                        'preview' => asset(Storage::url($image)),
                        'full' => asset(Storage::url($galleryOriginals->get(basename($image), $image))),
                        'alt' => $product->name . ' виноград, купить черенки и саженцы сорта ' . $product->name . ' в Минске — фото ' . ($index + 2),
                    ];
                }
                $galleryCount = count($galleryItems);
            @endphp

            <div class="product-gallery product--plum" data-product-gallery>
                <div class="product-gallery__main" data-gallery-stage tabindex="0" role="group" aria-roledescription="карусель" aria-label="Фотографии сорта {{ $product->name }}">
                    <div class="product-gallery__slides" data-gallery-track>
                        @foreach($galleryItems as $index => $item)
                            <figure class="product-gallery__slide{{ $index === 0 ? ' is-active' : '' }}" data-gallery-slide data-index="{{ $index }}" aria-hidden="{{ $index === 0 ? 'false' : 'true' }}">
                                <img class="product-gallery__image"
                                     src="{{ $item['preview'] }}"
                                     data-full="{{ $item['full'] }}"
                                     alt="{{ $item['alt'] }}"
                                     width="630" height="700"
                                     loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                                     decoding="async"
                                     draggable="false">
                            </figure>
                        @endforeach
                    </div>

                    @if($galleryCount > 1)
                        <button class="product-gallery__nav product-gallery__nav--prev" type="button" data-gallery-prev aria-label="Предыдущее фото">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14.5 5 7.5 12l7 7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                        <button class="product-gallery__nav product-gallery__nav--next" type="button" data-gallery-next aria-label="Следующее фото">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9.5 5l7 7-7 7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                        <span class="product-gallery__counter" data-gallery-counter aria-live="polite" aria-atomic="true">1 / {{ $galleryCount }}</span>
                    @endif

                    <button class="product-gallery__zoom" type="button" data-gallery-zoom aria-label="Открыть фото на весь экран">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M15.5 15.5 20 20M11 8.5v5M8.5 11h5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                    </button>
                </div>

                @if($galleryCount > 1)
                    <div class="product-gallery__thumbs" role="group" aria-label="Изображения сорта" data-gallery-thumbs>
                        @foreach($galleryItems as $index => $item)
                            <button class="thumb{{ $index === 0 ? ' is-active' : '' }}"
                                    type="button"
                                    data-gallery-thumb
                                    data-index="{{ $index }}"
                                    aria-label="Показать фото {{ $index + 1 }} из {{ $galleryCount }}"
                                    aria-current="{{ $index === 0 ? 'true' : 'false' }}">
                                <img src="{{ $item['preview'] }}" alt="" loading="lazy" decoding="async" draggable="false">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="product-info">
                <span class="product-info__kicker">Столовый сорт • очень ранний • селекция ВНИИВиВ</span>
                <h1 class="product-info__title">Атос</h1>
                <div class="product-info__meta">
                    <span class="rating"><b>★</b>4.9</span>
                    <span>18 отзывов</span>
                    <span>Артикул: LZ-024</span>
                    <span class="in-stock">В наличии: 14 саженцев, 40 черенков</span>
                </div>
                <p class="product-info__desc">Очень ранний столовый сорт с крупной тёмно-синей ягодой и выраженным мускатным вкусом. Созревает дружно, хорошо держит урожай на кусте и подходит для выращивания в средней полосе и севернее — при условии укрытия на зиму.</p>
                <div class="feature-chips">
                    <div class="feature"><small>Созревание</small><b>100–105 дней</b></div>
                    <div class="feature"><small>Сумма активных температур</small><b>2100–2200 °C</b></div>
                    <div class="feature"><small>Морозостойкость</small><b>−24 °C</b></div>
                    <div class="feature"><small>Масса ягоды</small><b>18–20 г</b></div>
                    <div class="feature"><small>Вкус</small><b>мускатный</b></div>
                    <div class="feature"><small>Сила роста</small><b>сильнорослый</b></div>
                </div>

                <div class="buy-box" data-product-buy="" data-price-seedling="24" data-price-cutting="6">
                    <div class="format-options" role="radiogroup" aria-label="Формат посадочного материала">
                        <label class="format-option">
                            <input type="radio" name="product-format" value="seedling" checked="">
                            <span class="format-tile"><small>Саженец с ЗКС, 2–3 почки</small><b>от 24 р.</b></span>
                        </label>
                        <label class="format-option">
                            <input type="radio" name="product-format" value="cutting">
                            <span class="format-tile"><small>Черенок, 2–3 почки</small><b>от 6 р.</b></span>
                        </label>
                    </div>
                    <div class="buy-row">
                        <div class="qty" data-qty="">
                            <button type="button" data-qty-step="-1" aria-label="Уменьшить количество">−</button>
                            <input type="text" inputmode="numeric" value="1" min="1" max="99" data-cart-qty="" aria-label="Количество">
                            <button type="button" data-qty-step="1" aria-label="Увеличить количество">+</button>
                        </div>
                        <button class="btn btn--primary btn--buy" type="button" data-add-to-cart="">В корзину — <span data-product-price="">6 р.</span></button>
                        <button class="icon-toggle" type="button" data-fav="" aria-label="Добавить «Атос» в избранное" aria-pressed="false"><svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><use href="#icon-heart"></use></svg></button>
                        <button class="icon-toggle" type="button" data-compare-btn="" aria-label="Добавить «Атос» к сравнению" aria-pressed="false"><svg width="18" height="18" viewBox="0 0 20 20" aria-hidden="true"><use href="#icon-compare"></use></svg></button>
                    </div>
                    <p class="buy-note"><span>Отправка в течение 2 рабочих дней</span><span>Гарантия приживаемости 1 год</span><span>Памятка по посадке в посылке</span></p>
                </div>
            </div>
        </div>

        <div class="tabs-card" id="tabs" data-tabs="">
            <div class="tabs-nav" role="tablist" aria-label="Информация о сорте">
                <button class="is-active" type="button" data-tab="desc" role="tab" aria-selected="true">Описание</button>
                <button type="button" data-tab="specs" role="tab" aria-selected="false" class="">Характеристики</button>
                <button type="button" data-tab="care" role="tab" aria-selected="false" class="">Посадка и уход</button>
                <button type="button" data-tab="delivery" role="tab" aria-selected="false" class="">Доставка и гарантия</button>
            </div>
            <div class="tab-panel is-active" data-tab-panel="desc">
                <h3>Ранняя ягода с мускатом — для стола и первых продаж</h3>
                <p>«Атос» ценят за дружное созревание и крупную тёмно-синюю ягоду с плотной кожицей. Грозди средней плотности, 500–800 г, хорошо держатся на кусте и не осыпаются даже при задержке со сбором.</p>
                <p>Сорт подходит для свежего потребления и короткого хранения. В средней полосе требует укрытия на зиму — рекомендуем сухое воздушное укрытие или короб с нетканым материалом.</p>
                <ul>
                    <li>Срок созревания — 100–105 дней, сбор в конце июля — начале августа.</li>
                    <li>Морозостойкость лозы — до −24 °C, корневая система зимует под укрытием.</li>
                    <li>Хорошо отзывается на нормировку урожая: 1–2 грозди на побег.</li>
                </ul>
            </div>
            <div class="tab-panel" data-tab-panel="specs">
                <h3>Характеристики сорта</h3>
                <table class="spec-table">
                    <tbody>
                    <tr><td>Тип сорта</td><td>Столовый</td></tr>
                    <tr><td>Срок созревания</td><td>Очень ранний, 100–105 дней</td></tr>
                    <tr><td>Сумма активных температур</td><td>2100–2200 °C</td></tr>
                    <tr><td>Морозостойкость лозы</td><td>−24 °C</td></tr>
                    <tr><td>Масса ягоды</td><td>18–20 г</td></tr>
                    <tr><td>Масса грозди</td><td>500–800 г</td></tr>
                    <tr><td>Вкус</td><td>Мускатный, гармоничный</td></tr>
                    <tr><td>Сахаристость</td><td>19–21%</td></tr>
                    <tr><td>Устойчивость к милдью</td><td>3 балла</td></tr>
                    <tr><td>Сила роста</td><td>Сильнорослый</td></tr>
                    </tbody>
                </table>
            </div>
            <div class="tab-panel" data-tab-panel="care">
                <h3>Посадка и уход</h3>
                <p>Саженец с закрытой корневой системой можно высаживать с апреля по октябрь. Выберите солнечное место без застоя воды, подготовьте яму 60×60 см и заправьте её перегноем и калийно-фосфорными удобрениями.</p>
                <ol class="steps-list">
                    <li><b>Полейте саженец</b> за день до посадки и аккуратно достаньте ком из контейнера, не разрушая земляной ком.</li>
                    <li><b>Установите опору</b> и разместите саженец так, чтобы корневая шейка была на уровне земли.</li>
                    <li><b>Заполните яму</b> плодородной смесью, уплотните и полейте 10–15 л воды.</li>
                    <li><b>Замульчируйте</b> приствольный круг соломой или скошенной травой и укоротите побег на 2–3 почки.</li>
                </ol>
                <p>В первый год достаточно регулярного полива и рыхления. На зиму укройте саженец землёй или коробом — молодые кусты менее морозостойки, чем взрослая лоза.</p>
            </div>
            <div class="tab-panel" data-tab-panel="delivery">
                <h3>Доставка и гарантия</h3>
                <p>Саженцы с ЗКС отправляем в жёсткой таре с вентиляцией, черенки — во влажной среде. Каждая посылка комплектуется вкладышем с агротехникой сорта и памяткой по посадке.</p>
                <ul>
                    <li>Отправка — в течение 2 рабочих дней после подтверждения заказа.</li>
                    <li>Доставка по Беларуси: СДЭК до пункта выдачи — от 7 р., курьером — от 12 р.</li>
                    <li>Самовывоз из питомника — бесплатно, по предварительной договорённости.</li>
                    <li>Гарантия приживаемости — 1 год. Если саженец не прижился, заменим растение по условиям гарантии.</li>
                </ul>
                <p>Оплата — после подтверждения наличия: картой онлайн, переводом или при получении.</p>
            </div>
        </div>

        <section class="related" aria-label="Похожие сорта">
            <div class="related__head">
                <h2>С этим сортом часто выбирают</h2>
                <a href="catalog-grid.html">Весь каталог →</a>
            </div>
            <div class="related__grid">
                <article class="product product--green" data-product="" data-name="Аркадия" data-types="table" data-ripening="early" data-frost="21" data-price="22" data-price-cutting="5" data-rating="4.8" data-popularity="96">
                    <div class="product__media">
                        <span class="badge ">Выбор садоводов</span>
                        <a class="product__media-link" href="product.html" aria-label="Аркадия — подробнее о сорте"></a>
                        <div class="product__tools">
                            <button class="fav" type="button" data-fav="" aria-label="Добавить «Аркадия» в избранное" aria-pressed="false"><svg width="17" height="17" viewBox="0 0 24 24" aria-hidden="true"><use href="#icon-heart"></use></svg></button>
                            <button class="icon-toggle" type="button" data-compare-btn="" aria-label="Добавить «Аркадия» к сравнению" aria-pressed="false"><svg width="17" height="17" viewBox="0 0 20 20" aria-hidden="true"><use href="#icon-compare"></use></svg></button>
                        </div>
                        <svg class="product__bunch" viewBox="0 0 200 230" aria-hidden="true"><use href="#bunch"></use></svg>
                    </div>
                    <div class="product__body">
                        <span class="product__kicker">Столовый • ранний</span>
                        <div class="product__title-row"><h3><a href="product.html">Аркадия</a></h3><span class="rating"><b>★</b>4.8</span></div>
                        <p class="product__desc">Крупные янтарные ягоды приятного вкуса. Проверенный сорт, с которого легко начать.</p>
                        <ul class="specs">
                            <li><span>Созревание</span><b>110–120 дней</b></li>
                            <li><span>Морозостойкость</span><b>−21 °C</b></li>
                            <li><span>Ягода</span><b>12–15 г</b></li>
                        </ul>
                        <div class="product__foot">
                            <div class="price"><small class="js-price-label">саженец с ЗКС</small><b class="js-price">22 р.</b></div>
                            <button class="btn-cart" type="button" data-add-to-cart="">В корзину</button>
                        </div>
                    </div>
                </article>
                <article class="product product--rose" data-product="" data-name="Кишмиш Лучистый" data-types="kishmish" data-ripening="early" data-frost="21" data-price="28" data-price-cutting="7" data-rating="4.9" data-popularity="92">
                    <div class="product__media">
                        <span class="badge ">Новинка</span>
                        <a class="product__media-link" href="product.html" aria-label="Кишмиш Лучистый — подробнее о сорте"></a>
                        <div class="product__tools">
                            <button class="fav" type="button" data-fav="" aria-label="Добавить «Кишмиш Лучистый» в избранное" aria-pressed="false"><svg width="17" height="17" viewBox="0 0 24 24" aria-hidden="true"><use href="#icon-heart"></use></svg></button>
                            <button class="icon-toggle" type="button" data-compare-btn="" aria-label="Добавить «Кишмиш Лучистый» к сравнению" aria-pressed="false"><svg width="17" height="17" viewBox="0 0 20 20" aria-hidden="true"><use href="#icon-compare"></use></svg></button>
                        </div>
                        <svg class="product__bunch" viewBox="0 0 200 230" aria-hidden="true"><use href="#bunch"></use></svg>
                    </div>
                    <div class="product__body">
                        <span class="product__kicker">Столовый • кишмиш</span>
                        <div class="product__title-row"><h3><a href="product.html">Кишмиш Лучистый</a></h3><span class="rating"><b>★</b>4.9</span></div>
                        <p class="product__desc">Розовые ягоды без косточек с тонкой кожицей. Любимец детей и дачников.</p>
                        <ul class="specs">
                            <li><span>Созревание</span><b>105–115 дней</b></li>
                            <li><span>Морозостойкость</span><b>−21 °C</b></li>
                            <li><span>Ягода</span><b>5–7 г</b></li>
                        </ul>
                        <div class="product__foot">
                            <div class="price"><small class="js-price-label">саженец с ЗКС</small><b class="js-price">28 р.</b></div>
                            <button class="btn-cart" type="button" data-add-to-cart="">В корзину</button>
                        </div>
                    </div>
                </article>
                <article class="product product--rose" data-product="" data-name="Преображение" data-types="table" data-ripening="early" data-frost="23" data-price="26" data-price-cutting="6" data-rating="4.8" data-popularity="88">
                    <div class="product__media">

                        <a class="product__media-link" href="product.html" aria-label="Преображение — подробнее о сорте"></a>
                        <div class="product__tools">
                            <button class="fav" type="button" data-fav="" aria-label="Добавить «Преображение» в избранное" aria-pressed="false"><svg width="17" height="17" viewBox="0 0 24 24" aria-hidden="true"><use href="#icon-heart"></use></svg></button>
                            <button class="icon-toggle" type="button" data-compare-btn="" aria-label="Добавить «Преображение» к сравнению" aria-pressed="false"><svg width="17" height="17" viewBox="0 0 20 20" aria-hidden="true"><use href="#icon-compare"></use></svg></button>
                        </div>
                        <svg class="product__bunch" viewBox="0 0 200 230" aria-hidden="true"><use href="#bunch"></use></svg>
                    </div>
                    <div class="product__body">
                        <span class="product__kicker">Столовый • ранний</span>
                        <div class="product__title-row"><h3><a href="product.html">Преображение</a></h3><span class="rating"><b>★</b>4.8</span></div>
                        <p class="product__desc">Малиново-розовые ягоды с сочной мякотью и лёгким мускатом. Универсальный столовый сорт.</p>
                        <ul class="specs">
                            <li><span>Созревание</span><b>105–115 дней</b></li>
                            <li><span>Морозостойкость</span><b>−23 °C</b></li>
                            <li><span>Ягода</span><b>12–18 г</b></li>
                        </ul>
                        <div class="product__foot">
                            <div class="price"><small class="js-price-label">саженец с ЗКС</small><b class="js-price">26 р.</b></div>
                            <button class="btn-cart" type="button" data-add-to-cart="">В корзину</button>
                        </div>
                    </div>
                </article>
            </div>
        </section>
    </main>

@endsection

@section('scripts')
    <script>
        (() => {
            'use strict';

            const galleries = document.querySelectorAll('[data-product-gallery]');
            if (!galleries.length) return;

            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
            const EASE_OUT = 'cubic-bezier(.22,.61,.36,1)';

            const cancelAnimations = (element) => {
                if (element && typeof element.getAnimations === 'function') {
                    element.getAnimations().forEach((animation) => animation.cancel());
                }
            };

            const scrollThumbIntoView = (container, thumb) => {
                if (!container || !thumb) return;
                const containerRect = container.getBoundingClientRect();
                const thumbRect = thumb.getBoundingClientRect();
                const maxScroll = Math.max(0, container.scrollWidth - container.clientWidth);
                const target = container.scrollLeft
                    + (thumbRect.left + thumbRect.width / 2)
                    - (containerRect.left + containerRect.width / 2);
                const next = Math.max(0, Math.min(maxScroll, target));
                if (Math.abs(container.scrollLeft - next) < 1) return;
                container.scrollTo({ left: next, behavior: reduceMotion.matches ? 'auto' : 'smooth' });
            };

            const loadImage = (full, fallback) => new Promise((resolve) => {
                const probe = new Image();
                probe.onload = () => resolve(full);
                probe.onerror = () => {
                    if (!fallback || fallback === full) {
                        resolve(full);
                        return;
                    }
                    const fallbackProbe = new Image();
                    fallbackProbe.onload = () => resolve(fallback);
                    fallbackProbe.onerror = () => resolve(full);
                    fallbackProbe.src = fallback;
                };
                probe.src = full;
            });

            galleries.forEach((gallery) => {
                const stage = gallery.querySelector('[data-gallery-stage]');
                const track = gallery.querySelector('[data-gallery-track]');
                const slides = Array.from(gallery.querySelectorAll('[data-gallery-slide]'));
                if (!stage || !track || !slides.length) return;

                const thumbButtons = Array.from(gallery.querySelectorAll('[data-gallery-thumb]'));
                const thumbsWrap = gallery.querySelector('[data-gallery-thumbs]');
                const prevButton = gallery.querySelector('[data-gallery-prev]');
                const nextButton = gallery.querySelector('[data-gallery-next]');
                const counter = gallery.querySelector('[data-gallery-counter]');
                const zoomButton = gallery.querySelector('[data-gallery-zoom]');

                const items = slides.map((slide) => {
                    const image = slide.querySelector('img');
                    return {
                        preview: image ? image.getAttribute('src') || '' : '',
                        full: image ? image.dataset.full || image.getAttribute('src') || '' : '',
                        alt: image ? image.getAttribute('alt') || '' : '',
                    };
                });
                const total = slides.length;

                let current = slides.findIndex((slide) => slide.classList.contains('is-active'));
                if (current < 0) current = 0;

                const syncUi = (scrollThumbs = true) => {
                    slides.forEach((slide, index) => {
                        const active = index === current;
                        slide.classList.toggle('is-active', active);
                        slide.setAttribute('aria-hidden', active ? 'false' : 'true');
                    });
                    thumbButtons.forEach((thumb, index) => {
                        const active = index === current;
                        thumb.classList.toggle('is-active', active);
                        thumb.setAttribute('aria-current', active ? 'true' : 'false');
                    });
                    if (counter) counter.textContent = `${current + 1} / ${total}`;
                    if (scrollThumbs && thumbsWrap && thumbButtons[current]) {
                        scrollThumbIntoView(thumbsWrap, thumbButtons[current]);
                    }
                };

                const goTo = (index, direction = 0) => {
                    const target = ((index % total) + total) % total;
                    if (target === current) return;

                    let dir = direction;
                    if (!dir) {
                        dir = target > current ? 1 : -1;
                        if (current === total - 1 && target === 0) dir = 1;
                        if (current === 0 && target === total - 1) dir = -1;
                    }

                    const outgoing = slides[current];
                    const incoming = slides[target];

                    cancelAnimations(track);
                    track.style.transform = '';
                    slides.forEach((slide) => {
                        cancelAnimations(slide);
                        slide.classList.remove('is-leaving');
                    });

                    const animate = !reduceMotion.matches;
                    outgoing.classList.remove('is-active');
                    incoming.classList.add('is-active');
                    if (animate) outgoing.classList.add('is-leaving');

                    current = target;
                    syncUi();

                    if (!animate) return;

                    const offset = dir >= 0 ? 1 : -1;
                    const outAnimation = outgoing.animate(
                        [
                            { opacity: 1, transform: 'translate3d(0, 0, 0) scale(1)' },
                            { opacity: 0, transform: `translate3d(${-offset * 32}px, 0, 0) scale(.985)` },
                        ],
                        { duration: 260, easing: EASE_OUT, fill: 'both' }
                    );
                    outAnimation.finished
                        .then(() => {
                            outgoing.classList.remove('is-leaving');
                            outAnimation.cancel();
                        })
                        .catch(() => {});

                    const inAnimation = incoming.animate(
                        [
                            { opacity: 0, transform: `translate3d(${offset * 44}px, 0, 0) scale(1.015)` },
                            { opacity: 1, transform: 'translate3d(0, 0, 0) scale(1)' },
                        ],
                        { duration: 420, easing: EASE_OUT }
                    );
                    inAnimation.finished.then(() => inAnimation.cancel()).catch(() => {});
                };

                /* ---------- Лайтбокс ---------- */
                let lightbox = null;
                let lightboxControls = null;
                let lightboxOpen = false;
                let lightboxClosing = false;
                let lightboxIndex = 0;
                let lightboxToken = 0;
                let lightboxReturnFocus = null;
                let bodyOverflowBefore = '';
                let bodyPaddingBefore = '';

                const lockScroll = () => {
                    const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;
                    bodyOverflowBefore = document.body.style.overflow;
                    bodyPaddingBefore = document.body.style.paddingRight;
                    if (scrollbarWidth > 0) {
                        const padding = parseFloat(window.getComputedStyle(document.body).paddingRight) || 0;
                        document.body.style.paddingRight = `${padding + scrollbarWidth}px`;
                    }
                    document.body.style.overflow = 'hidden';
                };

                const unlockScroll = () => {
                    document.body.style.overflow = bodyOverflowBefore;
                    document.body.style.paddingRight = bodyPaddingBefore;
                };

                function applyLightboxImage(source, alt, direction, animate) {
                    if (!lightboxControls) return;
                    const { imageEl } = lightboxControls;
                    const hadSource = Boolean(imageEl.getAttribute('src'));

                    cancelAnimations(imageEl);
                    imageEl.src = source;
                    imageEl.alt = alt;

                    if (!animate || reduceMotion.matches) return;

                    const offset = direction >= 0 ? 1 : -1;
                    const from = hadSource
                        ? { opacity: 0, transform: `translate3d(${offset * 48}px, 0, 0) scale(.97)` }
                        : { opacity: 0, transform: 'scale(.96)' };
                    const animation = imageEl.animate(
                        [from, { opacity: 1, transform: 'translate3d(0, 0, 0) scale(1)' }],
                        { duration: hadSource ? 340 : 420, easing: EASE_OUT }
                    );
                    animation.finished.then(() => animation.cancel()).catch(() => {});
                }

                function showLightboxSlide(index, direction = 1, animate = true) {
                    if (!lightboxControls) return;
                    const target = ((index % total) + total) % total;
                    lightboxIndex = target;

                    const { root, counterEl, thumbsEl, thumbs, imageEl } = lightboxControls;
                    const item = items[target];

                    cancelAnimations(imageEl);
                    imageEl.style.transform = '';

                    counterEl.textContent = `${target + 1} / ${total}`;
                    thumbs.forEach((thumb, i) => {
                        const active = i === target;
                        thumb.classList.toggle('is-active', active);
                        thumb.setAttribute('aria-current', active ? 'true' : 'false');
                    });
                    scrollThumbIntoView(thumbsEl, thumbs[target]);

                    const token = ++lightboxToken;
                    root.classList.add('is-loading');

                    loadImage(item.full, item.preview).then((source) => {
                        if (token !== lightboxToken || !lightboxOpen) return;
                        root.classList.remove('is-loading');
                        applyLightboxImage(source, item.alt, direction, animate);
                    });
                }

                function stepLightbox(direction) {
                    if (total < 2) return;
                    const next = ((lightboxIndex + direction) % total + total) % total;
                    showLightboxSlide(next, direction, true);
                }

                function closeLightbox() {
                    if (!lightboxOpen || lightboxClosing || !lightboxControls) return;
                    lightboxClosing = true;
                    lightboxToken += 1;

                    const { root, dialog, imageEl } = lightboxControls;
                    root.classList.remove('is-loading');
                    imageEl.style.transform = '';
                    cancelAnimations(imageEl);
                    cancelAnimations(root);
                    cancelAnimations(dialog);

                    const finish = () => {
                        root.hidden = true;
                        lightboxOpen = false;
                        lightboxClosing = false;
                        unlockScroll();
                        if (lightboxReturnFocus && typeof lightboxReturnFocus.focus === 'function') {
                            lightboxReturnFocus.focus({ preventScroll: true });
                        }
                    };

                    if (reduceMotion.matches) {
                        finish();
                        return;
                    }

                    const animation = root.animate(
                        [{ opacity: 1 }, { opacity: 0 }],
                        { duration: 180, easing: 'ease-in', fill: 'forwards' }
                    );
                    animation.finished
                        .then(() => {
                            animation.cancel();
                            finish();
                        })
                        .catch(() => {
                            animation.cancel();
                            finish();
                        });
                }

                function openLightbox(index) {
                    if (lightboxOpen) return;
                    if (!lightbox) createLightbox();

                    const { root, dialog, closeButton, imageEl } = lightboxControls;
                    lightboxOpen = true;
                    lightboxClosing = false;
                    lightboxReturnFocus = document.activeElement instanceof HTMLElement ? document.activeElement : stage;
                    lightboxIndex = -1;

                    root.hidden = false;
                    root.classList.remove('is-loading');
                    imageEl.style.transform = '';
                    cancelAnimations(root);
                    cancelAnimations(dialog);
                    lockScroll();
                    showLightboxSlide(index, 1, true);

                    window.requestAnimationFrame(() => {
                        if (lightboxOpen) closeButton.focus({ preventScroll: true });
                    });

                    if (!reduceMotion.matches) {
                        root.animate([{ opacity: 0 }, { opacity: 1 }], { duration: 220, easing: 'ease-out' });
                        const animation = dialog.animate(
                            [
                                { opacity: 0, transform: 'translate3d(0, 16px, 0) scale(.98)' },
                                { opacity: 1, transform: 'translate3d(0, 0, 0) scale(1)' },
                            ],
                            { duration: 360, easing: EASE_OUT }
                        );
                        animation.finished.then(() => animation.cancel()).catch(() => {});
                    }
                }

                function createLightbox() {
                    if (lightbox) return;

                    const root = document.createElement('div');
                    root.className = 'gallery-lightbox';
                    root.hidden = true;
                    root.setAttribute('role', 'dialog');
                    root.setAttribute('aria-modal', 'true');
                    root.setAttribute('aria-label', 'Просмотр фотографий');
                    root.innerHTML = `
                        <div class="gallery-lightbox__backdrop" data-lightbox-close></div>
                        <div class="gallery-lightbox__dialog">
                            <button class="gallery-lightbox__close" type="button" data-lightbox-close aria-label="Закрыть просмотр">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                            </button>
                            <span class="gallery-lightbox__counter" data-lightbox-counter aria-live="polite"></span>
                            <button class="gallery-lightbox__nav gallery-lightbox__nav--prev" type="button" data-lightbox-prev aria-label="Предыдущее фото">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14.5 5 7.5 12l7 7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </button>
                            <button class="gallery-lightbox__nav gallery-lightbox__nav--next" type="button" data-lightbox-next aria-label="Следующее фото">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9.5 5l7 7-7 7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </button>
                            <div class="gallery-lightbox__stage" data-lightbox-stage>
                                <span class="gallery-lightbox__spinner" aria-hidden="true"></span>
                                <img class="gallery-lightbox__image" data-lightbox-image alt="" draggable="false">
                            </div>
                            <div class="gallery-lightbox__thumbs" data-lightbox-thumbs role="group" aria-label="Все фотографии"></div>
                        </div>
                    `;
                    document.body.appendChild(root);

                    const dialog = root.querySelector('.gallery-lightbox__dialog');
                    const closeButton = root.querySelector('.gallery-lightbox__close');
                    const counterEl = root.querySelector('[data-lightbox-counter]');
                    const prevEl = root.querySelector('[data-lightbox-prev]');
                    const nextEl = root.querySelector('[data-lightbox-next]');
                    const stageEl = root.querySelector('[data-lightbox-stage]');
                    const imageEl = root.querySelector('[data-lightbox-image]');
                    const thumbsEl = root.querySelector('[data-lightbox-thumbs]');

                    const thumbs = items.map((item, index) => {
                        const button = document.createElement('button');
                        button.type = 'button';
                        button.className = 'gallery-lightbox__thumb';
                        button.setAttribute('aria-label', `Показать фото ${index + 1} из ${total}`);
                        button.setAttribute('aria-current', index === 0 ? 'true' : 'false');

                        const image = document.createElement('img');
                        image.src = item.preview;
                        image.alt = '';
                        image.loading = 'lazy';
                        image.draggable = false;
                        button.appendChild(image);

                        button.addEventListener('click', () => {
                            if (index === lightboxIndex) return;
                            showLightboxSlide(index, index > lightboxIndex ? 1 : -1, true);
                        });

                        thumbsEl.appendChild(button);
                        return button;
                    });

                    if (total < 2) {
                        prevEl.hidden = true;
                        nextEl.hidden = true;
                        counterEl.hidden = true;
                        thumbsEl.hidden = true;
                    }

                    lightbox = root;
                    lightboxControls = {
                        root, dialog, closeButton, counterEl, prevEl, nextEl,
                        stageEl, imageEl, thumbsEl, thumbs,
                    };

                    root.addEventListener('click', (event) => {
                        if (event.target.closest('[data-lightbox-close]')) {
                            closeLightbox();
                        } else if (event.target.closest('[data-lightbox-prev]')) {
                            stepLightbox(-1);
                        } else if (event.target.closest('[data-lightbox-next]')) {
                            stepLightbox(1);
                        } else if (event.target === root) {
                            closeLightbox();
                        }
                    });

                    document.addEventListener('keydown', (event) => {
                        if (!lightboxOpen) return;

                        if (event.key === 'Escape') {
                            event.preventDefault();
                            closeLightbox();
                            return;
                        }
                        if (event.key === 'ArrowLeft') {
                            event.preventDefault();
                            stepLightbox(-1);
                            return;
                        }
                        if (event.key === 'ArrowRight') {
                            event.preventDefault();
                            stepLightbox(1);
                            return;
                        }
                        if (event.key !== 'Tab') return;

                        const focusable = Array.from(root.querySelectorAll('button'))
                            .filter((element) => !element.hidden && !element.closest('[hidden]'));
                        if (!focusable.length) return;

                        const first = focusable[0];
                        const last = focusable[focusable.length - 1];
                        if (event.shiftKey && (document.activeElement === first || !root.contains(document.activeElement))) {
                            event.preventDefault();
                            last.focus();
                        } else if (!event.shiftKey && (document.activeElement === last || !root.contains(document.activeElement))) {
                            event.preventDefault();
                            first.focus();
                        }
                    });

                    /* Свайп в лайтбоксе */
                    let swipe = null;
                    stageEl.addEventListener('pointerdown', (event) => {
                        if (total < 2) return;
                        if (event.pointerType === 'mouse' && event.button !== 0) return;
                        swipe = { id: event.pointerId, x: event.clientX, y: event.clientY, dx: 0, active: false };
                    });
                    stageEl.addEventListener('pointermove', (event) => {
                        if (!swipe || event.pointerId !== swipe.id) return;
                        const dx = event.clientX - swipe.x;
                        const dy = event.clientY - swipe.y;

                        if (!swipe.active) {
                            if (Math.abs(dy) > Math.abs(dx) && Math.abs(dy) > 10) {
                                swipe = null;
                                return;
                            }
                            if (Math.abs(dx) < 10) return;
                            swipe.active = true;
                            cancelAnimations(imageEl);
                            if (typeof stageEl.setPointerCapture === 'function') {
                                try { stageEl.setPointerCapture(swipe.id); } catch (error) {}
                            }
                        }

                        swipe.dx = dx;
                        imageEl.style.transform = `translate3d(${dx * 0.55}px, 0, 0)`;
                    });
                    const finishSwipe = (event) => {
                        if (!swipe || event.pointerId !== swipe.id) return;
                        const state = swipe;
                        swipe = null;
                        if (!state.active) return;

                        imageEl.style.transform = '';
                        const threshold = Math.max(50, Math.min(120, (stageEl.clientWidth || 1) * 0.12));
                        if (event.type === 'pointerup' && Math.abs(state.dx) >= threshold) {
                            stepLightbox(state.dx < 0 ? 1 : -1);
                        } else if (!reduceMotion.matches && state.dx !== 0) {
                            const animation = imageEl.animate(
                                [
                                    { transform: `translate3d(${state.dx * 0.55}px, 0, 0)` },
                                    { transform: 'translate3d(0, 0, 0)' },
                                ],
                                { duration: 240, easing: EASE_OUT }
                            );
                            animation.finished.then(() => animation.cancel()).catch(() => {});
                        }
                    };
                    stageEl.addEventListener('pointerup', finishSwipe);
                    stageEl.addEventListener('pointercancel', finishSwipe);
                    stageEl.addEventListener('dragstart', (event) => event.preventDefault());
                }

                /* ---------- Основная галерея ---------- */
                let stageDrag = null;
                let suppressStageClick = false;

                const springBack = (element, from) => {
                    if (!from || reduceMotion.matches) return;
                    cancelAnimations(element);
                    const animation = element.animate(
                        [{ transform: from }, { transform: 'translate3d(0, 0, 0)' }],
                        { duration: 280, easing: EASE_OUT }
                    );
                    animation.finished.then(() => animation.cancel()).catch(() => {});
                };

                stage.addEventListener('pointerdown', (event) => {
                    if (total < 2) return;
                    if (event.pointerType === 'mouse' && event.button !== 0) return;
                    if (event.target.closest('button')) return;
                    stageDrag = {
                        id: event.pointerId,
                        x: event.clientX,
                        y: event.clientY,
                        dx: 0,
                        active: false,
                    };
                });

                stage.addEventListener('pointermove', (event) => {
                    if (!stageDrag || event.pointerId !== stageDrag.id) return;
                    const dx = event.clientX - stageDrag.x;
                    const dy = event.clientY - stageDrag.y;

                    if (!stageDrag.active) {
                        if (Math.abs(dy) > Math.abs(dx) && Math.abs(dy) > 8) {
                            stageDrag = null;
                            return;
                        }
                        if (Math.abs(dx) < 8) return;
                        stageDrag.active = true;
                        cancelAnimations(track);
                        stage.classList.add('is-dragging');
                        if (typeof stage.setPointerCapture === 'function') {
                            try { stage.setPointerCapture(stageDrag.id); } catch (error) {}
                        }
                    }

                    stageDrag.dx = dx;
                    track.style.transform = `translate3d(${dx}px, 0, 0)`;
                });

                const finishStageDrag = (event) => {
                    if (!stageDrag || event.pointerId !== stageDrag.id) return;
                    const drag = stageDrag;
                    stageDrag = null;
                    stage.classList.remove('is-dragging');
                    if (!drag.active) return;

                    const from = `translate3d(${drag.dx}px, 0, 0)`;
                    track.style.transform = '';
                    suppressStageClick = true;
                    window.setTimeout(() => { suppressStageClick = false; }, 80);

                    const threshold = Math.max(44, Math.min(110, (stage.clientWidth || 1) * 0.14));
                    if (event.type === 'pointerup' && Math.abs(drag.dx) >= threshold) {
                        goTo(current + (drag.dx < 0 ? 1 : -1), drag.dx < 0 ? 1 : -1);
                    } else {
                        springBack(track, from);
                    }
                };

                stage.addEventListener('pointerup', finishStageDrag);
                stage.addEventListener('pointercancel', finishStageDrag);
                stage.addEventListener('dragstart', (event) => event.preventDefault());

                stage.addEventListener('click', (event) => {
                    if (suppressStageClick) {
                        suppressStageClick = false;
                        return;
                    }
                    if (event.target.closest('button')) return;
                    openLightbox(current);
                });

                stage.addEventListener('keydown', (event) => {
                    if (event.key === 'ArrowLeft' && total > 1) {
                        event.preventDefault();
                        goTo(current - 1, -1);
                    } else if (event.key === 'ArrowRight' && total > 1) {
                        event.preventDefault();
                        goTo(current + 1, 1);
                    } else if ((event.key === 'Enter' || event.key === ' ') && event.target === stage) {
                        event.preventDefault();
                        openLightbox(current);
                    }
                });

                if (prevButton) prevButton.addEventListener('click', () => goTo(current - 1, -1));
                if (nextButton) nextButton.addEventListener('click', () => goTo(current + 1, 1));
                if (zoomButton) zoomButton.addEventListener('click', () => openLightbox(current));
                thumbButtons.forEach((thumb, index) => {
                    thumb.addEventListener('click', () => goTo(index));
                });

                syncUi(false);
            });
        })();
    </script>
@endsection
