import * as toastr from "#/common/toastr.js";
import loadProductRow from "./row.js";

const MIN_QUERY_LENGTH = 3;
const DEBOUNCE_DELAY = 300;
const EMPTY_TEXT = 'Ничего не найдено';

export default function initProductSearch() {
    const root = document.querySelector('#product-search');

    if (!root) {
        return;
    }

    const input = root.querySelector('#product-search-input');
    const results = root.querySelector('#product-search-results');

    if (!input || !results) {
        return;
    }

    const searchUrl = input.dataset.searchUrl;
    const rowUrlTemplate = input.dataset.rowUrl;
    let debounceTimer = null;
    let activeController = null;

    function hideResults() {
        results.classList.add('hidden');
        results.replaceChildren();
    }

    function showMessage(message) {
        results.replaceChildren();

        const element = document.createElement('div');
        element.className = 'px-3 py-2 text-sm text-lightgray';
        element.textContent = message;
        results.append(element);
        results.classList.remove('hidden');
    }

    function renderResults(items) {
        results.replaceChildren();

        if (!items.length) {
            showMessage(EMPTY_TEXT);
            return;
        }

        items.forEach((item) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.dataset.productId = item.id;
            button.className = 'block w-full px-3 py-2 text-left text-sm text-dark transition-colors hover:bg-gray-100';
            button.innerHTML = item.name ?? '';
            results.append(button);
        });

        results.classList.remove('hidden');
    }

    async function fetchResults(query) {
        activeController?.abort();

        const controller = new AbortController();
        activeController = controller;

        const url = new URL(searchUrl, window.location.origin);
        url.searchParams.set('q', query);

        try {
            const response = await fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                signal: controller.signal,
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            const data = await response.json();

            if (input.value.trim() !== query) {
                return;
            }

            renderResults(Array.isArray(data.items) ? data.items : []);
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            showMessage('Ошибка поиска');
        } finally {
            if (activeController === controller) {
                activeController = null;
            }
        }
    }

    async function selectProduct(button) {
        const productId = button.dataset.productId;

        if (!productId) {
            return;
        }

        const rowUrl = rowUrlTemplate.replace('__ID__', encodeURIComponent(productId));
        hideResults();
        input.value = '';
        input.blur();

        try {
            await loadProductRow(rowUrl, productId);
        } catch (error) {
            console.error(error);
            toastr.errors('Не удалось загрузить товар');
        }
    }

    input.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        activeController?.abort();
        activeController = null;

        const query = input.value.trim();

        hideResults();

        if (query.length < MIN_QUERY_LENGTH) {
            return;
        }

        debounceTimer = setTimeout(() => fetchResults(query), DEBOUNCE_DELAY);
    });

    results.addEventListener('click', (event) => {
        const button = event.target.closest('[data-product-id]');

        if (!button || !results.contains(button)) {
            return;
        }

        event.preventDefault();
        selectProduct(button);
    });

    input.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            hideResults();
        }
    });

    document.addEventListener('click', (event) => {
        if (!root.contains(event.target)) {
            hideResults();
        }
    });
}
