@extends('web.layouts.base')

@section('title', env('APP_NAME') . ' — интернет-магазин саженцев винограда в Минске и Беларуси')
@section('description', 'Саженцы и черенки винограда в Минске и Беларуси: 120+ проверенных сортов из собственного маточника, подбор под регион, бережная упаковка и гарантия приживаемости.')
@section('robots', 'index, follow')

@php
    $organizationSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => 'Лоза',
        'url' => url('/'),
        'logo' => asset('images/brand/logo-vinograd-v-minske.png'),
        'telephone' => '+375 29 123-45-67',
        'areaServed' => 'BY',
    ];
    $websiteSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => 'Лоза',
        'url' => url('/'),
        'inLanguage' => 'ru-RU',
    ];
@endphp

@push('schema')
<script type="application/ld+json">
@json($organizationSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
</script>
<script type="application/ld+json">
@json($websiteSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
</script>
@endpush

@section('home-header')

{{--<!-- Start Hero -->--}}
{{--<section class="relative md:flex table w-full items-center md:h-screen py-36 bg-emerald-500/5 bg-[url('../../assets/images/hero/bg3.png')] md:bg-top bg-center bg-no-repeat bg-cover">--}}
{{--    <div class="container relative">--}}
{{--        <div class="grid grid-cols-1 justify-center">--}}
{{--            <div class="text-center">--}}
{{--                <span class="uppercase font-semibold text-lg">New Collection</span>--}}
{{--                <h4 class="md:text-6xl text-4xl md:leading-normal leading-normal font-bold my-3">The Gift Suite</h4>--}}
{{--                <p class="text-lg">Our latest collection of essential basics.</p>--}}

{{--                <div class="mt-6">--}}
{{--                    <a href="{{route('shop.home')}}" class="py-2 px-5 inline-block font-semibold tracking-wide align-middle text-center bg-slate-900 dark:bg-orange-500 text-white rounded-md">Shop Now <i class="mdi mdi-arrow-right"></i></a>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div><!--end grid-->--}}
{{--    </div><!--end container-->--}}
{{--</section><!--end section-->--}}
{{--<!-- End Hero -->--}}
@endsection

@section('content')
    <main>
        <!-- Hero -->
        <section class="hero">
            <div class="wrap hero__grid">
                <div class="py-[10px]">
                    <span class="eyebrow">Питомник винограда • собственный маточник</span>
                    <h1>Лоза,<br><em>которая</em><br>приживётся.</h1>
                    <p class="hero__lead">Саженцы и черенки винограда для вашего климата: понятные характеристики сортов, честная агротехника и поддержка агронома до первого урожая.</p>
                    <div class="flex flex-wrap gap-[12px] mt-[32px]">
                        <a class="btn btn--primary" href="index.html#podbor">Подобрать сорт <span class="btn__arrow">→</span></a>
                        <a class="btn btn--ghost" href="catalog-grid.html">Смотреть каталог</a>
                    </div>
                    <div class="hero__stats">
                        <div><b>120+</b><span>сортов в каталоге</span></div>
                        <div><b>96%</b><span>приживаемость по отзывам</span></div>
                        <div><b>18 лет</b><span>растим свой маточник</span></div>
                    </div>
                </div>

                <div class="hero__visual">
                    <svg class="absolute inset-0 w-full h-full" viewBox="0 0 600 600" role="img" aria-label="Гроздь винограда сорта Атос на фоне виноградных листьев">
                        <defs>
                            <radialGradient id="halo" cx="50%" cy="50%" r="50%">
                                <stop offset="0%" stop-color="#EBCF97" stop-opacity=".42"/>
                                <stop offset="55%" stop-color="#D8A84C" stop-opacity=".12"/>
                                <stop offset="100%" stop-color="#D8A84C" stop-opacity="0"/>
                            </radialGradient>
                            <radialGradient id="berryA" cx="32%" cy="27%" r="80%">
                                <stop offset="0%" stop-color="#D895B2"/>
                                <stop offset=".2" stop-color="#A9577C"/>
                                <stop offset=".58" stop-color="#6F2E50"/>
                                <stop offset="1" stop-color="#37152D"/>
                            </radialGradient>
                            <radialGradient id="berryB" cx="34%" cy="26%" r="82%">
                                <stop offset="0%" stop-color="#C9809F"/>
                                <stop offset=".22" stop-color="#95496F"/>
                                <stop offset=".6" stop-color="#5F2545"/>
                                <stop offset="1" stop-color="#2E1126"/>
                            </radialGradient>
                            <linearGradient id="stemG" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#B79A67"/>
                                <stop offset="100%" stop-color="#6F583A"/>
                            </linearGradient>
                        </defs>

                        <circle cx="305" cy="285" r="255" fill="url(#halo)"/>
                        <circle cx="305" cy="285" r="212" fill="none" stroke="#EBCF97" stroke-opacity=".28" stroke-width="1.5" stroke-dasharray="3 10"/>
                        <ellipse cx="302" cy="532" rx="158" ry="20" fill="#07130D" opacity=".32"/>

                        <!-- листья -->
                        <use href="#leaf-shape" transform="translate(428 318) rotate(33) scale(1.45)" color="#3F6A4F"/>
                        <use href="#leaf-shape" transform="translate(178 300) rotate(-34) scale(1.08)" color="#315743"/>
                        <use href="#leaf-shape" transform="translate(470 410) rotate(98) scale(.88)" color="#2C513E"/>
                        <use href="#leaf-shape" transform="translate(128 425) rotate(-108) scale(.8)" color="#284A39"/>

                        <!-- усики и гребень -->
                        <path d="M300 168 C 264 132 222 146 220 172 C 218 194 248 200 258 180 C 264 166 246 158 237 170" fill="none" stroke="#D9B978" stroke-width="3" stroke-linecap="round" opacity=".9"/>
                        <path d="M300 158 C 330 128 368 138 374 164 C 378 184 354 194 343 179 C 336 168 351 158 361 168" fill="none" stroke="#D9B978" stroke-width="2.5" stroke-linecap="round" opacity=".6"/>
                        <path d="M300 150 C 302 174 298 198 300 226" fill="none" stroke="url(#stemG)" stroke-width="9" stroke-linecap="round"/>

                        <!-- гроздь -->
                        <g class="drop-shadow-[0_26px_26px_rgba(5,14,9,.35)]">
                            <circle cx="236" cy="252" r="30" fill="url(#berryA)"/>
                            <circle cx="279" cy="257" r="32" fill="url(#berryB)"/>
                            <circle cx="323" cy="252" r="31" fill="url(#berryA)"/>
                            <circle cx="366" cy="246" r="29" fill="url(#berryB)"/>

                            <circle cx="206" cy="301" r="31" fill="url(#berryB)"/>
                            <circle cx="253" cy="305" r="33" fill="url(#berryA)"/>
                            <circle cx="300" cy="298" r="32" fill="url(#berryB)"/>
                            <circle cx="347" cy="303" r="33" fill="url(#berryA)"/>
                            <circle cx="394" cy="298" r="30" fill="url(#berryB)"/>

                            <circle cx="229" cy="355" r="31" fill="url(#berryA)"/>
                            <circle cx="275" cy="351" r="33" fill="url(#berryB)"/>
                            <circle cx="322" cy="356" r="32" fill="url(#berryA)"/>
                            <circle cx="367" cy="350" r="31" fill="url(#berryB)"/>

                            <circle cx="253" cy="403" r="31" fill="url(#berryB)"/>
                            <circle cx="300" cy="400" r="33" fill="url(#berryA)"/>
                            <circle cx="346" cy="404" r="31" fill="url(#berryB)"/>

                            <circle cx="277" cy="449" r="29" fill="url(#berryA)"/>
                            <circle cx="323" cy="447" r="30" fill="url(#berryB)"/>
                            <circle cx="300" cy="485" r="26" fill="url(#berryA)"/>

                            <!-- блики -->
                            <g fill="#fff" opacity=".2">
                                <ellipse cx="226" cy="241" rx="8" ry="4.5" transform="rotate(-30 226 241)"/>
                                <ellipse cx="313" cy="241" rx="8" ry="4.5" transform="rotate(-30 313 241)"/>
                                <ellipse cx="243" cy="294" rx="8" ry="4.5" transform="rotate(-30 243 294)"/>
                                <ellipse cx="337" cy="292" rx="8" ry="4.5" transform="rotate(-30 337 292)"/>
                                <ellipse cx="219" cy="344" rx="8" ry="4.5" transform="rotate(-30 219 344)"/>
                                <ellipse cx="312" cy="345" rx="8" ry="4.5" transform="rotate(-30 312 345)"/>
                                <ellipse cx="290" cy="389" rx="8" ry="4.5" transform="rotate(-30 290 389)"/>
                                <ellipse cx="267" cy="439" rx="7" ry="4" transform="rotate(-30 267 439)"/>
                            </g>
                        </g>
                    </svg>

                    <div class="hero__stamp">Сезон<b>2027</b>открыт</div>

                    <div class="hero__card">
                        <small>Сорт недели</small>
                        <div class="flex items-center justify-between gap-[12px] mt-[7px]">
                            <h3>Атос</h3>
                            <span class="w-[36px] h-[36px] flex-none rounded-full bg-green text-paper grid place-items-center text-[15px]">→</span>
                        </div>
                        <div class="hero__card-tags">
                            <span>столовый</span><span>100–105 дней</span><span>−24 °C</span>
                        </div>
                    </div>

                    <div class="hero__caption">Гроздь сорта «Атос»<br>ягода 18–20 г</div>
                </div>
            </div>
        </section>

        <!-- Два формата товара -->
        <section class="pt-[4px] pb-[78px]" aria-label="Форматы посадочного материала">
            <div class="wrap formats__grid">
                <a class="format" href="#catalog">
                    <div>
                        <span class="inline-block text-[10.5px] font-bold tracking-[.16em] uppercase text-wine bg-[rgba(107,34,55,.08)] py-[6px] px-[11px] rounded-full">Саженцы с ЗКС</span>
                        <h3>Готовые саженцы</h3>
                        <p>Окоренённая лоза с закрытой корневой системой. Высаживаете весной — и уже в первый сезон растёт сильный куст.</p>
                        <span class="format__link">Смотреть саженцы <i>→</i></span>
                    </div>
                    <svg class="format__art" viewBox="0 0 180 180" aria-hidden="true">
                        <circle cx="90" cy="90" r="86" fill="#E7E6D5"/>
                        <ellipse cx="90" cy="154" rx="50" ry="9" fill="#1F3D2C" opacity=".08"/>
                        <path d="M62 154 L71 113 H109 L118 154 Z" fill="#C1855A"/>
                        <rect x="68" y="104" width="44" height="12" rx="4" fill="#A96943"/>
                        <path d="M90 106 C 89 86 88 70 91 52" stroke="#4F7049" stroke-width="5" fill="none" stroke-linecap="round"/>
                        <path d="M91 70 C 70 74 50 62 42 40 C 64 36 84 48 91 70 Z" fill="#5F7F4E"/>
                        <path d="M91 62 C 112 66 132 54 140 32 C 118 28 98 40 91 62 Z" fill="#6E8F58"/>
                        <path d="M44 43 C 60 52 76 60 90 69 M138 35 C 122 44 106 52 92 61" stroke="#DCE7CE" stroke-width="1.6" fill="none" opacity=".55" stroke-linecap="round"/>
                        <circle cx="90" cy="128" r="11" fill="#F5EFE3" opacity=".92"/>
                        <path d="M85 128 l4 4 7-8" stroke="#1F3D2C" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>

                <a class="format format--cut" href="#catalog">
                    <div>
                        <span class="inline-block text-[10.5px] font-bold tracking-[.16em] uppercase text-wine bg-[rgba(107,34,55,.08)] py-[6px] px-[11px] rounded-full">Черенки • зимняя заготовка</span>
                        <h3>Черенки для прививки</h3>
                        <p>Свежая лоза из маточника: 2–3 почки, калибровка по толщине, влажная упаковка. Для тех, кто любит растить сам.</p>
                        <span class="format__link">Смотреть черенки <i>→</i></span>
                    </div>
                    <svg class="format__art" viewBox="0 0 180 180" aria-hidden="true">
                        <circle cx="90" cy="90" r="86" fill="#DCE3D3"/>
                        <g fill="none" stroke-linecap="round">
                            <path d="M44 143 L128 40" stroke="#7B5C3E" stroke-width="9"/>
                            <path d="M64 150 L144 54" stroke="#8E6B49" stroke-width="9"/>
                            <path d="M34 126 L106 34" stroke="#6B4E35" stroke-width="9"/>
                        </g>
                        <g fill="#6B2237">
                            <ellipse cx="66" cy="116" rx="6" ry="3.4" transform="rotate(38 66 116)"/>
                            <ellipse cx="108" cy="64" rx="6" ry="3.4" transform="rotate(38 108 64)"/>
                            <ellipse cx="88" cy="121" rx="6" ry="3.4" transform="rotate(38 88 121)"/>
                            <ellipse cx="128" cy="72" rx="6" ry="3.4" transform="rotate(38 128 72)"/>
                            <ellipse cx="56" cy="108" rx="6" ry="3.4" transform="rotate(38 56 108)"/>
                            <ellipse cx="98" cy="46" rx="6" ry="3.4" transform="rotate(38 98 46)"/>
                        </g>
                        <rect x="66" y="92" width="50" height="14" rx="7" transform="rotate(-49 91 99)" fill="#D8A84C"/>
                    </svg>
                </a>
            </div>
        </section>

        <!-- Подбор сорта -->
        <section class="pb-[86px]" id="podbor">
            <div class="wrap">
                <div class="podbor">
                    <svg class="podbor__deco" viewBox="-120 -180 240 200" aria-hidden="true"><use href="#leaf-shape"/></svg>
                    <div class="podbor__head">
                        <div>
                            <span class="eyebrow eyebrow--light">Навигатор по сортам</span>
                            <h2 class="title">Не знаете, с чего начать?<br><em>Соберите свой виноград</em></h2>
                        </div>
                        <p class="m-0 max-w-[350px] text-[rgba(245,239,227,.72)] text-[14px] leading-[1.6]">Отметьте цель, срок созревания и зимовку — покажем сорта, которые подойдут именно вашему участку.</p>
                    </div>

                    <div class="podbor__body">
                        <div class="flex flex-col gap-[22px] pt-[4px]">
                            <div class="filter-row">
                                <div class="filter-row__label"><b>01</b>Цель</div>
                                <div class="chips" data-group="goal">
                                    <button class="chip is-active" type="button">Столовый — для еды</button>
                                    <button class="chip" type="button">Технический — для вина</button>
                                    <button class="chip" type="button">Кишмиш — без косточек</button>
                                    <button class="chip" type="button">Универсальный</button>
                                </div>
                            </div>
                            <div class="filter-row">
                                <div class="filter-row__label"><b>02</b>Срок созревания</div>
                                <div class="chips" data-group="term">
                                    <button class="chip is-active" type="button">Очень ранний</button>
                                    <button class="chip" type="button">Ранний</button>
                                    <button class="chip" type="button">Средний</button>
                                    <button class="chip" type="button">Поздний</button>
                                </div>
                            </div>
                            <div class="filter-row">
                                <div class="filter-row__label"><b>03</b>Зимовка</div>
                                <div class="chips" data-group="frost">
                                    <button class="chip" type="button">до −20 °C</button>
                                    <button class="chip is-active" type="button">до −25 °C</button>
                                    <button class="chip" type="button">до −30 °C</button>
                                    <button class="chip" type="button">до −35 °C</button>
                                </div>
                            </div>
                        </div>

                        <aside class="podbor__result">
                            <span class="text-[10.5px] font-bold tracking-[.15em] uppercase text-[rgba(245,239,227,.62)]">Подходящих сортов</span>
                            <div class="font-display font-normal text-[86px] leading-[.95] text-gold-soft mt-[8px] mb-[4px] tracking-[-.02em]" id="result-count">24</div>
                            <p class="mb-[18px] text-[13px] leading-[1.45] text-[rgba(245,239,227,.76)]">с учётом выбранных параметров и вашего региона</p>
                            <a class="btn btn--gold" href="#catalog">Показать подборку <span class="btn__arrow">→</span></a>
                            <span class="mt-[12px] text-[11.5px] text-[rgba(245,239,227,.52)] leading-[1.45]">Подбор бесплатный. Не уверены в параметрах — агроном поможет выбрать 3–5 сортов.</span>
                        </aside>
                    </div>
                </div>
            </div>
        </section>

        <!-- Хиты каталога -->
        <section class="pb-[90px]" id="catalog">
            <div class="wrap">
                <div class="section-head">
                    <div>
                        <span class="eyebrow">Каталог</span>
                        <h2 class="title">Сорта, которые <em>чаще всего выбирают</em></h2>
                    </div>
                    <div class="catalog-tabs" role="tablist" aria-label="Формат посадочного материала">
                        <button class="is-active" type="button">Саженцы</button>
                        <button type="button">Черенки</button>
                        <button type="button">Все сорта</button>
                    </div>
                </div>

                <div class="products">
                    <article class="product product--plum">
                        <div class="product__media">
                            <span class="badge badge--gold">Хит сезона</span>
                            <button class="fav" type="button" aria-label="Добавить «Атос» в избранное"><svg width="17" height="17" viewBox="0 0 24 24"><use href="#icon-heart"/></svg></button>
                            <svg class="product__bunch" viewBox="0 0 200 230" aria-hidden="true"><use href="#bunch"/></svg>
                        </div>
                        <div class="product__body">
                            <span class="product__kicker">Столовый • очень ранний</span>
                            <div class="product__title-row"><h3><a href="product.html">Атос</a></h3><span class="rating"><b>★</b>4.9</span></div>
                            <p class="product__desc">Крупная тёмно-синяя ягода с мускатом. Дружно созревает и держит урожай на кусте.</p>
                            <ul class="specs">
                                <li><span>Созревание</span><b>100–105 дней</b></li>
                                <li><span>Морозостойкость</span><b>−24 °C</b></li>
                                <li><span>Ягода</span><b>18–20 г</b></li>
                            </ul>
                            <div class="product__foot">
                                <div class="price"><small>саженец с ЗКС</small><b>от 24 р.</b></div>
                                <button class="btn-cart" type="button">В корзину</button>
                            </div>
                        </div>
                    </article>

                    <article class="product product--green">
                        <div class="product__media">
                            <span class="badge">Выбор садоводов</span>
                            <button class="fav" type="button" aria-label="Добавить «Аркадию» в избранное"><svg width="17" height="17" viewBox="0 0 24 24"><use href="#icon-heart"/></svg></button>
                            <svg class="product__bunch" viewBox="0 0 200 230" aria-hidden="true"><use href="#bunch"/></svg>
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
                                <div class="price"><small>саженец с ЗКС</small><b>от 22 р.</b></div>
                                <button class="btn-cart" type="button">В корзину</button>
                            </div>
                        </div>
                    </article>

                    <article class="product product--blue">
                        <div class="product__media">
                            <span class="badge badge--wine">Для вина</span>
                            <button class="fav" type="button" aria-label="Добавить «Маршал Фош» в избранное"><svg width="17" height="17" viewBox="0 0 24 24"><use href="#icon-heart"/></svg></button>
                            <svg class="product__bunch" viewBox="0 0 200 230" aria-hidden="true"><use href="#bunch"/></svg>
                        </div>
                        <div class="product__body">
                            <span class="product__kicker">Технический • для вина</span>
                            <div class="product__title-row"><h3><a href="product.html">Маршал Фош</a></h3><span class="rating"><b>★</b>4.7</span></div>
                            <p class="product__desc">Высокая сахаристость и устойчивость к болезням. Хорош для домашнего виноделия.</p>
                            <ul class="specs">
                                <li><span>Созревание</span><b>115–125 дней</b></li>
                                <li><span>Морозостойкость</span><b>−30 °C</b></li>
                                <li><span>Ягода</span><b>4–6 г</b></li>
                            </ul>
                            <div class="product__foot">
                                <div class="price"><small>саженец с ЗКС</small><b>от 20 р.</b></div>
                                <button class="btn-cart" type="button">В корзину</button>
                            </div>
                        </div>
                    </article>

                    <article class="product product--rose">
                        <div class="product__media">
                            <span class="badge">Новинка</span>
                            <button class="fav" type="button" aria-label="Добавить «Кишмиш Лучистый» в избранное"><svg width="17" height="17" viewBox="0 0 24 24"><use href="#icon-heart"/></svg></button>
                            <svg class="product__bunch" viewBox="0 0 200 230" aria-hidden="true"><use href="#bunch"/></svg>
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
                                <div class="price"><small>саженец с ЗКС</small><b>от 28 р.</b></div>
                                <button class="btn-cart" type="button">В корзину</button>
                            </div>
                        </div>
                    </article>
                </div>

                <div class="flex items-center justify-between gap-[24px] mt-[28px]">
                    <p class="m-0 text-[12px] text-muted opacity-[.85]">* Характеристики, цены и рейтинги на макете — примерные.</p>
                    <a class="btn btn--outline" href="catalog-grid.html">Открыть весь каталог — 120 сортов <span>→</span></a>
                </div>
            </div>
        </section>

        <!-- Почему приживается -->
        <section class="trust" id="trust">
            <svg class="trust__leaf" viewBox="-120 -180 240 200" aria-hidden="true"><use href="#leaf-shape"/></svg>
            <div class="wrap trust__grid">
                <div>
                    <span class="eyebrow eyebrow--light">Почему у нас приживается</span>
                    <h2 class="title">Не просто продаём лозу — <em>отвечаем за результат</em></h2>
                    <p class="trust__intro">Виноград — товар доверия: сорт раскрывается только на второй-третий год. Поэтому мы отвечаем за то, что вырастет у вас, а не только за отправленную посылку.</p>
                    <figure class="quote">
                        <blockquote>«Заказывала черенки в феврале — принялись все десять. Агроном подсказал, как укрыть первую зиму, и летом лоза уже дала первые грозди».</blockquote>
                        <figcaption>Ирина • Гродненская область • сорта «Аркадия», «Атос»</figcaption>
                    </figure>
                </div>
                <div class="pillars">
                    <div class="pillar">
                        <span class="font-display italic text-[15px] text-gold-soft">01</span>
                        <h3>Свой маточник</h3>
                        <p>Не перекупаем черенки на стороне: режем лозу с собственных подписанных кустов и знаем историю каждого ряда.</p>
                    </div>
                    <div class="pillar">
                        <span class="font-display italic text-[15px] text-gold-soft">02</span>
                        <h3>Сорт под контролем</h3>
                        <p>Сверяем каждый ряд с описанием сорта. В посылке — вкладыш с агротехникой и памятка по посадке.</p>
                    </div>
                    <div class="pillar" id="delivery">
                        <span class="font-display italic text-[15px] text-gold-soft">03</span>
                        <h3>Бережная упаковка</h3>
                        <p>Черенки едут во влажной среде, саженцы — с закрытой корневой в жёсткой таре. В дороге лоза не пересыхает.</p>
                    </div>
                    <div class="pillar" id="guarantee">
                        <span class="font-display italic text-[15px] text-gold-soft">04</span>
                        <h3>Агроном рядом</h3>
                        <p>Поможем укоренить, привить и укрыть на зиму. Если саженец не прижился — заменим растение по условиям гарантии.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Школа виноградаря -->
        <section class="pt-[86px] pb-[88px]" id="school">
            <div class="wrap">
                <div class="section-head">
                    <div>
                        <span class="eyebrow">Школа виноградаря</span>
                        <h2 class="title">Что делать <em>в этом сезоне</em></h2>
                    </div>
                    <a class="school__link" href="blog.html">Все статьи и видео <i>→</i></a>
                </div>
                <div class="guides">
                    <article class="guide">
                        <div class="guide__top"><span class="guide__tag">Календарь • Декабрь</span><span class="guide__num">01</span></div>
                        <h3>Как заготовить и сохранить черенки до весны</h3>
                        <p>Выбираем лозу, режем на 2–3 почки и убираем на хранение — пошагово, с фото и чек-листом.</p>
                        <div class="guide__foot"><span class="guide__more">Читать статью →</span><span class="guide__time">6 мин</span></div>
                    </article>
                    <article class="guide">
                        <div class="guide__top"><span class="guide__tag">Весна • Практикум</span><span class="guide__num">02</span></div>
                        <h3>Посадка саженца с ЗКС: 5 шагов до первой лозы</h3>
                        <p>Подготовка ямы, заправка, полив и опора — что сделать в первые выходные на даче.</p>
                        <div class="guide__foot"><span class="guide__more">Читать статью →</span><span class="guide__time">8 мин</span></div>
                    </article>
                    <article class="guide">
                        <div class="guide__top"><span class="guide__tag">Уход • Гид</span><span class="guide__num">03</span></div>
                        <h3>Полив и подкормка: календарь с апреля по сентябрь</h3>
                        <p>Простая таблица, что и когда вносить, чтобы лоза хорошо вызрела и пережила зиму.</p>
                        <div class="guide__foot"><span class="guide__more">Читать статью →</span><span class="guide__time">10 мин</span></div>
                    </article>
                </div>
            </div>
        </section>
    </main>
@endsection
