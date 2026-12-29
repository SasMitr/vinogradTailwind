/* ЛОЗА — интерактив шаблонов (демо, без бэкенда) */
(function () {
  'use strict';

  const $ = (sel, root = document) => root.querySelector(sel);
  const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));
  const money = (n) => Math.round(n).toLocaleString('ru-RU') + ' р.';

  /* ---------- Счётчик корзины в шапке ---------- */
  function getCartCount() {
    const el = $('.js-cart-count');
    return el ? parseInt(el.textContent, 10) || 0 : 0;
  }
  function setCartCount(n) {
    $$('.js-cart-count').forEach((el) => { el.textContent = Math.max(0, n); });
  }

  document.addEventListener('click', (e) => {
    // Добавить в корзину
    const addBtn = e.target.closest('[data-add-to-cart]');
    if (addBtn) {
      e.preventDefault();
      setCartCount(getCartCount() + 1);
      // Иконки-кнопки (таблица, сравнение) не меняют содержимое — только коротко подсвечиваются
      const iconOnly = addBtn.classList.contains('table-cart') || addBtn.classList.contains('js-add-icon');
      if (iconOnly) {
        addBtn.classList.add('is-added');
        clearTimeout(addBtn._addedTimer);
        addBtn._addedTimer = setTimeout(() => addBtn.classList.remove('is-added'), 1200);
        return;
      }
      if (!addBtn.dataset.busy) {
        addBtn.dataset.busy = '1';
        const original = addBtn.innerHTML;
        addBtn.innerHTML = 'Добавлено ✓';
        setTimeout(() => { addBtn.innerHTML = original; delete addBtn.dataset.busy; }, 1300);
      }
    }

    // Избранное
    const fav = e.target.closest('[data-fav]');
    if (fav) {
      e.preventDefault();
      const grid = fav.closest('[data-wishlist-grid]');
      if (grid) {
        const card = fav.closest('[data-product]');
        if (card) {
          card.remove();
          const left = $$('[data-product]', grid).length;
          $$('[data-wishlist-count]').forEach((el) => { el.textContent = left; });
          if (left === 0) {
            grid.classList.add('is-filtered-out');
            const empty = $('[data-wishlist-empty]');
            if (empty) empty.classList.add('is-visible');
          }
        }
      } else {
        fav.classList.toggle('is-active');
        fav.setAttribute('aria-pressed', fav.classList.contains('is-active') ? 'true' : 'false');
      }
      return;
    }

    // Сравнение (кнопка на карточке)
    const cmp = e.target.closest('[data-compare-btn]');
    if (cmp) {
      e.preventDefault();
      cmp.classList.toggle('is-active');
      cmp.setAttribute('aria-pressed', cmp.classList.contains('is-active') ? 'true' : 'false');
    }
  });

  /* ---------- Количество: общий степпер ---------- */
  document.addEventListener('click', (e) => {
    const stepBtn = e.target.closest('[data-qty-step]');
    if (!stepBtn) return;
    const box = stepBtn.closest('[data-qty]');
    const input = box ? $('input', box) : null;
    if (!input) return;
    const min = parseInt(input.min || '1', 10);
    const max = parseInt(input.max || '99', 10);
    const next = Math.min(max, Math.max(min, (parseInt(input.value, 10) || 1) + parseInt(stepBtn.dataset.qtyStep, 10)));
    input.value = next;
    input.dispatchEvent(new Event('input', { bubbles: true }));
  });

  /* ---------- Каталог: фильтры, сортировка, формат ---------- */
  function initCatalog() {
    const form = $('[data-filters]');
    const list = $('[data-product-list]');
    if (!form || !list) return;

    const items = () => $$('[data-product]', list);
    const state = { sort: 'popular', format: 'seedling' };

    const priceInput = $('[data-filter="price"]', form);
    const priceOutput = $('[data-price-output]', form);

    function activeFrost() {
      const btn = $('[data-filter="frost"].is-active', form);
      return btn ? Number(btn.dataset.value) : null;
    }

    function applyFilters() {
      const types = $$('input[data-filter="type"]:checked', form).map((i) => i.value);
      const ripening = $$('input[data-filter="ripening"]:checked', form).map((i) => i.value);
      const frost = activeFrost();
      const maxPrice = priceInput ? Number(priceInput.value) : 999;
      let visible = 0;

      items().forEach((item) => {
        const okType = !types.length || types.includes(item.dataset.types);
        const okRipening = !ripening.length || ripening.includes(item.dataset.ripening);
        // Чипы заданы в градусах со знаком (−24 °C), а data-frost у товара — по модулю (24):
        // выбираем сорта, которые выдерживают морозы не слабее выбранного порога.
        const okFrost = frost === null || Number(item.dataset.frost) >= Math.abs(frost);
        const okPrice = Number(item.dataset.price) <= maxPrice;
        const show = okType && okRipening && okFrost && okPrice;
        item.classList.toggle('is-filtered-out', !show);
        if (show) visible++;
      });

      $$('[data-visible-count]').forEach((el) => { el.textContent = visible; });
      $$('[data-filter-count]').forEach((el) => { el.textContent = visible; });
      const empty = $('[data-empty-state]');
      if (empty) empty.classList.toggle('is-visible', visible === 0);
    }

    function sortItems() {
      const sorted = items().slice().sort((a, b) => {
        switch (state.sort) {
          case 'price_asc': return Number(a.dataset.price) - Number(b.dataset.price);
          case 'price_desc': return Number(b.dataset.price) - Number(a.dataset.price);
          case 'rating': return Number(b.dataset.rating) - Number(a.dataset.rating);
          case 'name': return a.dataset.name.localeCompare(b.dataset.name, 'ru');
          default: return Number(b.dataset.popularity) - Number(a.dataset.popularity);
        }
      });
      sorted.forEach((item) => list.appendChild(item));
    }

    function applyFormat(format) {
      state.format = format;
      items().forEach((item) => {
        const price = Number(format === 'cutting' ? item.dataset.priceCutting : item.dataset.price);
        item.dataset.activePrice = price;
        $$('.js-price', item).forEach((el) => { el.textContent = price + ' р.'; });
        $$('.js-price-label', item).forEach((el) => { el.textContent = format === 'cutting' ? 'черенок' : 'саженец с ЗКС'; });
        const thumbPrice = $('.js-unit-price', item);
        if (thumbPrice) thumbPrice.textContent = money(price) + ' / шт.';
      });
      sortItems();
    }

    // Фильтры
    form.addEventListener('change', (e) => {
      if (e.target.matches('input[data-filter="type"], input[data-filter="ripening"]')) applyFilters();
    });

    $$('[data-filter="frost"]', form).forEach((btn) => {
      btn.addEventListener('click', () => {
        const was = btn.classList.contains('is-active');
        $$('[data-filter="frost"]', form).forEach((b) => b.classList.remove('is-active'));
        if (!was) btn.classList.add('is-active');
        applyFilters();
      });
    });

    if (priceInput) {
      priceInput.addEventListener('input', () => {
        if (priceOutput) priceOutput.textContent = priceInput.value + ' р.';
        applyFilters();
      });
    }

    function resetFilters() {
      $$('input[type="checkbox"]', form).forEach((i) => { i.checked = false; });
      $$('[data-filter="frost"]', form).forEach((b) => b.classList.remove('is-active'));
      if (priceInput) priceInput.value = priceInput.max;
      if (priceOutput) priceOutput.textContent = priceInput ? priceInput.max + ' р.' : '';
      applyFilters();
    }

    // Сброс из сайдбара и из пустого состояния
    document.addEventListener('click', (e) => {
      if (!e.target.closest('[data-filter-reset], [data-empty-reset]')) return;
      e.preventDefault();
      resetFilters();
    });

    // Сортировка
    $$('[data-sort]').forEach((select) => {
      select.addEventListener('change', () => {
        state.sort = select.value;
        sortItems();
      });
    });

    // Формат: саженцы / черенки
    $$('[data-format-switch] button').forEach((btn) => {
      btn.addEventListener('click', () => {
        $$('[data-format-switch] button').forEach((b) => b.classList.remove('is-active'));
        btn.classList.add('is-active');
        applyFormat(btn.dataset.format);
      });
    });

    // «Показать результаты» прокручивает к началу списка (важно на мобильных, где сайдбар ниже)
    const applyBtn = $('[data-filter-apply]', form);
    if (applyBtn) {
      applyBtn.addEventListener('click', () => {
        const head = $('.inner-head');
        if (head) head.scrollIntoView({ behavior: 'smooth', block: 'start' });
      });
    }

    // Стартовое состояние
    items().forEach((item) => { item.dataset.activePrice = item.dataset.price; });
    sortItems();
    applyFilters();
  }

  /* ---------- Страница товара ---------- */
  function initProduct() {
    const buy = $('[data-product-buy]');
    if (buy) {
      const priceEl = $('[data-product-price]', buy);
      $$('input[name="product-format"]', buy).forEach((radio) => {
        radio.addEventListener('change', () => {
          if (!radio.checked) return;
          const price = Number(radio.value === 'cutting' ? buy.dataset.priceCutting : buy.dataset.priceSeedling);
          if (priceEl) priceEl.textContent = money(price);
        });
      });
    }

    const tabs = $('[data-tabs]');
    if (tabs) {
      const buttons = $$('[data-tab]', tabs);
      const panels = $$('[data-tab-panel]', tabs);
      buttons.forEach((btn) => {
        btn.addEventListener('click', () => {
          buttons.forEach((b) => { b.classList.remove('is-active'); b.setAttribute('aria-selected', 'false'); });
          panels.forEach((p) => p.classList.remove('is-active'));
          btn.classList.add('is-active');
          btn.setAttribute('aria-selected', 'true');
          const panel = $(`[data-tab-panel="${btn.dataset.tab}"]`, tabs);
          if (panel) panel.classList.add('is-active');
        });
      });
    }

    $$('.thumb').forEach((thumb) => {
      thumb.addEventListener('click', () => {
        const gallery = thumb.closest('.product-gallery');
        if (!gallery) return;
        $$('.thumb', gallery).forEach((t) => t.classList.remove('is-active'));
        thumb.classList.add('is-active');
      });
    });
  }

  /* ---------- Корзина ---------- */
  function initCart() {
    const root = $('[data-cart]');
    if (!root) return;

    let discount = 0;

    function recalc() {
      const rows = $$('[data-cart-item]', root);
      let subtotal = 0;
      let qtyTotal = 0;
      rows.forEach((row) => {
        const price = Number(row.dataset.price);
        const qtyInput = $('[data-cart-qty]', row);
        const qty = Math.max(1, parseInt(qtyInput ? qtyInput.value : '1', 10) || 1);
        const sum = price * qty;
        subtotal += sum;
        qtyTotal += qty;
        const line = $('[data-line-total]', row);
        if (line) line.textContent = money(sum);
        const count = $('[data-items-qty]', root);
        if (count) count.textContent = qtyTotal;
      });

      const discountValue = Math.round(subtotal * discount);
      $$('[data-subtotal]').forEach((el) => { el.textContent = money(subtotal); });
      $$('[data-total]').forEach((el) => { el.textContent = money(subtotal - discountValue); });
      const discountRow = $('[data-discount-row]');
      if (discountRow) {
        discountRow.style.display = discount > 0 ? 'flex' : 'none';
        const dv = $('[data-discount]', discountRow);
        if (dv) dv.textContent = '−' + money(discountValue);
      }
      $$('[data-items-qty]').forEach((el) => { el.textContent = qtyTotal; });
      setCartCount(rows.length);
    }

    root.addEventListener('input', (e) => {
      if (e.target.matches('[data-cart-qty]')) recalc();
    });

    root.addEventListener('click', (e) => {
      const remove = e.target.closest('[data-cart-remove]');
      if (remove) {
        const row = remove.closest('[data-cart-item]');
        if (row) row.remove();
        recalc();
        if (!$$('[data-cart-item]', root).length) {
          const layout = $('[data-cart-layout]');
          if (layout) layout.classList.add('is-filtered-out');
          const empty = $('[data-cart-empty]');
          if (empty) empty.classList.add('is-visible');
        }
        return;
      }

      const promoBtn = e.target.closest('[data-promo-apply]');
      if (promoBtn) {
        e.preventDefault();
        const input = $('[data-promo-input]');
        const msg = $('[data-promo-msg]');
        const code = (input ? input.value : '').trim().toUpperCase();
        if (code === 'ЛОЗА10') {
          discount = 0.1;
          if (msg) { msg.textContent = 'Промокод применён: скидка 10%'; msg.style.color = 'var(--moss)'; }
        } else {
          discount = 0;
          if (msg) { msg.textContent = code ? 'Промокод не найден. Попробуйте ЛОЗА10' : 'Введите промокод'; msg.style.color = 'var(--wine)'; }
        }
        recalc();
      }
    });

    recalc();
  }

  /* ---------- Оформление заказа ---------- */
  function initCheckout() {
    const form = $('[data-checkout-form]');
    if (!form) return;
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const content = $('[data-checkout-content]');
      const success = $('[data-checkout-success]');
      if (content) content.classList.add('is-filtered-out');
      if (success) success.classList.add('is-visible');
      window.scrollTo({ top: 180, behavior: 'smooth' });
    });
  }

  /* ---------- Блог: фильтр по темам и сортировка ---------- */
  function initBlog() {
    const filters = $('[data-blog-filters]');
    const list = $('[data-blog-list]');
    if (!filters || !list) return;

    const cards = () => $$('.post-card', list);
    const empty = $('[data-blog-empty]');

    function apply() {
      const selected = $$('input[data-topic]:checked', filters).map((i) => i.value);
      let visible = 0;
      cards().forEach((card) => {
        const show = !selected.length || selected.includes(card.dataset.topic);
        card.classList.toggle('is-filtered-out', !show);
        if (show) visible++;
      });
      $$('[data-blog-count]').forEach((el) => { el.textContent = visible; });
      if (empty) empty.classList.toggle('is-visible', visible === 0);
    }

    filters.addEventListener('change', apply);

    // Сброс тем из сайдбара и из пустого состояния
    document.addEventListener('click', (e) => {
      if (!e.target.closest('[data-blog-reset]')) return;
      e.preventDefault();
      $$('input[data-topic]', filters).forEach((i) => { i.checked = false; });
      apply();
    });

    $$('[data-blog-sort]').forEach((select) => {
      select.addEventListener('change', () => {
        const mode = select.value;
        const sorted = cards().slice().sort((a, b) => {
          if (mode === 'popular') return Number(b.dataset.popularity) - Number(a.dataset.popularity);
          if (mode === 'name') return $('h3', a).textContent.localeCompare($('h3', b).textContent, 'ru');
          return Number(b.dataset.date) - Number(a.dataset.date);
        });
        sorted.forEach((card) => list.appendChild(card));
      });
    });

    apply();
  }

  /* ---------- Сравнение ---------- */
  function initCompare() {
    const table = $('[data-compare-table]');
    if (!table) return;

    const empty = $('[data-compare-empty]');
    const wrap = $('[data-compare-wrap]');

    function recount() {
      const count = $$('thead th', table).length - 1;
      $$('[data-compare-count]').forEach((el) => { el.textContent = count; });
      if (count === 0) {
        if (wrap) wrap.classList.add('is-filtered-out');
        if (empty) empty.classList.add('is-visible');
      }
    }

    function markDiff() {
      $$('tbody tr', table).forEach((row) => {
        const cells = $$('td', row);
        const values = cells.map((c) => c.textContent.trim());
        row.classList.toggle('is-diff', new Set(values).size > 1);
      });
    }

    table.addEventListener('click', (e) => {
      const remove = e.target.closest('[data-compare-remove]');
      if (!remove) return;
      const th = remove.closest('th');
      if (!th) return;
      const index = Array.from(th.parentElement.children).indexOf(th);
      Array.from(table.rows).forEach((row) => {
        if (row.cells[index]) row.deleteCell(index);
      });
      markDiff();
      recount();
    });

    const diffToggle = $('[data-compare-diff]');
    if (diffToggle) {
      diffToggle.addEventListener('change', () => {
        table.classList.toggle('show-diff', diffToggle.checked);
      });
    }

    markDiff();
    recount();
  }

  /* ---------- Избранное: сортировка ---------- */
  function initWishlist() {
    const grid = $('[data-wishlist-grid]');
    if (!grid) return;
    $$('[data-wishlist-sort]').forEach((select) => {
      select.addEventListener('change', () => {
        const cards = $$('[data-product]', grid).slice().sort((a, b) => {
          switch (select.value) {
            case 'price_asc': return Number(a.dataset.price) - Number(b.dataset.price);
            case 'price_desc': return Number(b.dataset.price) - Number(a.dataset.price);
            case 'rating': return Number(b.dataset.rating) - Number(a.dataset.rating);
            case 'name': return a.dataset.name.localeCompare(b.dataset.name, 'ru');
            default: return Number(b.dataset.popularity) - Number(a.dataset.popularity);
          }
        });
        cards.forEach((card) => grid.appendChild(card));
      });
    });
  }

  /* ---------- Личный кабинет: вертикальные табы, заказы, профиль ---------- */
  function initAccount() {
    const layout = $('.account-layout');
    if (!layout) return;

    // Вертикальные табы: личные данные / заказы
    const tabs = $$('[data-account-tab]', layout);
    const panels = $$('[data-account-panel]', layout);
    function activateTab(name, focus = false) {
      tabs.forEach((tab) => {
        const on = tab.dataset.accountTab === name;
        tab.classList.toggle('is-active', on);
        tab.setAttribute('aria-selected', on ? 'true' : 'false');
        tab.tabIndex = on ? 0 : -1;
        if (on && focus) tab.focus();
      });
      panels.forEach((panel) => {
        const on = panel.dataset.accountPanel === name;
        panel.classList.toggle('is-active', on);
        panel.hidden = !on;
      });
    }
    tabs.forEach((tab, index) => {
      tab.addEventListener('click', () => activateTab(tab.dataset.accountTab));
      tab.addEventListener('keydown', (e) => {
        let next = null;
        if (e.key === 'ArrowDown' || e.key === 'ArrowRight') next = (index + 1) % tabs.length;
        if (e.key === 'ArrowUp' || e.key === 'ArrowLeft') next = (index - 1 + tabs.length) % tabs.length;
        if (e.key === 'Home') next = 0;
        if (e.key === 'End') next = tabs.length - 1;
        if (next === null) return;
        e.preventDefault();
        activateTab(tabs[next].dataset.accountTab, true);
      });
    });
    if (location.hash === '#orders' && tabs.length > 1) activateTab('orders');

    // Заказы: фильтр по статусу
    const ordersList = $('[data-orders-list]', layout);
    if (ordersList) {
      const filters = $$('[data-order-filter]', layout);
      const empty = $('[data-orders-empty]', layout);
      const applyOrderFilter = (value) => {
        let visible = 0;
        $$('[data-order]', ordersList).forEach((order) => {
          const show = value === 'all' || order.dataset.group === value;
          order.classList.toggle('is-filtered-out', !show);
          if (show) visible++;
        });
        filters.forEach((f) => {
          const on = f.dataset.orderFilter === value;
          f.classList.toggle('is-active', on);
          f.setAttribute('aria-pressed', on ? 'true' : 'false');
        });
        if (empty) empty.classList.toggle('is-visible', visible === 0);
      };
      filters.forEach((f) => f.addEventListener('click', () => applyOrderFilter(f.dataset.orderFilter)));
      const reset = $('[data-orders-reset]', layout);
      if (reset) reset.addEventListener('click', () => applyOrderFilter('all'));
    }

    // Карточка заказа: «Подробнее» и «Повторить заказ»
    layout.addEventListener('click', (e) => {
      const toggle = e.target.closest('[data-order-toggle]');
      if (toggle) {
        const card = toggle.closest('[data-order]');
        const details = card ? $('[data-order-details]', card) : null;
        if (!details) return;
        const open = toggle.getAttribute('aria-expanded') === 'true';
        toggle.setAttribute('aria-expanded', open ? 'false' : 'true');
        details.hidden = open;
        card.classList.toggle('is-open', !open);
        const label = $('[data-order-toggle-label]', toggle);
        if (label) label.textContent = open ? 'Подробнее' : 'Свернуть';
        return;
      }

      const repeat = e.target.closest('[data-repeat-order]');
      if (repeat) {
        e.preventDefault();
        setCartCount(getCartCount() + (Number(repeat.dataset.repeatCount) || 1));
        if (!repeat.dataset.busy) {
          repeat.dataset.busy = '1';
          const original = repeat.innerHTML;
          repeat.innerHTML = 'Добавлено ✓';
          setTimeout(() => { repeat.innerHTML = original; delete repeat.dataset.busy; }, 1300);
        }
      }
    });

    // Профиль: сохранение данных (демо)
    const form = $('[data-account-form]', layout);
    if (form) {
      const saved = $('[data-account-saved]', layout);
      let savedTimer;
      form.addEventListener('submit', (e) => {
        e.preventDefault();
        const first = $('[data-account-first]', form);
        const last = $('[data-account-last]', form);
        const empty = $$('[required]', form).find((input) => !input.value.trim());
        if (empty) {
          if (saved) {
            saved.textContent = 'Заполните обязательные поля';
            saved.classList.add('is-visible', 'is-error');
            clearTimeout(savedTimer);
            savedTimer = setTimeout(() => saved.classList.remove('is-visible'), 3200);
          }
          empty.focus();
          return;
        }
        const firstName = first.value.trim();
        const lastName = last.value.trim();
        $$('[data-account-greeting]').forEach((el) => { el.textContent = firstName; });
        $$('[data-account-display-name]').forEach((el) => { el.textContent = firstName + ' ' + lastName; });
        $$('[data-account-avatar]').forEach((el) => { el.textContent = (firstName[0] || '') + (lastName[0] || ''); });
        if (saved) {
          saved.textContent = 'Изменения сохранены';
          saved.classList.remove('is-error');
          saved.classList.add('is-visible');
          clearTimeout(savedTimer);
          savedTimer = setTimeout(() => saved.classList.remove('is-visible'), 3500);
        }
      });
    }
  }

  /* ---------- Общий демо-интерактив ---------- */
  function initUi() {
    // Один активный чип в каждой группе.
    // Фильтры каталога обрабатывает initCatalog, поэтому их группы пропускаем.
    $$('.chips').forEach((group) => {
      if (group.closest('[data-filters]')) return;
      group.addEventListener('click', (e) => {
        const chip = e.target.closest('.chip');
        if (!chip || !group.contains(chip)) return;
        $$('.chip', group).forEach((c) => c.classList.remove('is-active'));
        chip.classList.add('is-active');
      });
    });

    // Табы форматов в секции каталога на главной
    $$('.catalog-tabs').forEach((tabs) => {
      tabs.addEventListener('click', (e) => {
        const btn = e.target.closest('button');
        if (!btn) return;
        $$('button', tabs).forEach((b) => b.classList.remove('is-active'));
        btn.classList.add('is-active');
      });
    });
  }

  // Служебное: высота страницы для полноэкранного превью
  function reportHeight() {
    document.documentElement.setAttribute('data-page-height', document.documentElement.scrollHeight);
  }
  reportHeight();
  window.addEventListener('load', reportHeight);

  document.addEventListener('DOMContentLoaded', () => {
    initUi();
    initCatalog();
    initProduct();
    initCart();
    initCheckout();
    initBlog();
    initCompare();
    initWishlist();
    initAccount();
  });
})();
