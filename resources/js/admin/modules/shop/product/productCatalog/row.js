export default async function loadProductRow(url, productId) {
    const response = await fetch(url, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
        },
    });

    if (!response.ok) {
        throw new Error(`HTTP ${response.status}`);
    }

    const data = await response.json();
    const html = data?.success?.html;

    if (!html) {
        throw new Error('Пустой ответ сервера');
    }

    const tbody = document.querySelector('#product-table-body');

    if (!tbody) {
        throw new Error('Таблица товаров не найдена');
    }

    tbody.querySelector(`#row_${productId}`)?.remove();
    tbody.insertAdjacentHTML('afterbegin', html);

    const row = document.getElementById(`row_${productId}`);

    if (row) {
        row.classList.add('product-row-appear');
        row.addEventListener('animationend', function handleAnimationEnd(event) {
            if (event.target !== row) {
                return;
            }

            row.classList.remove('product-row-appear');
            row.removeEventListener('animationend', handleAnimationEnd);
        });
        row.scrollIntoView({behavior: 'smooth', block: 'nearest'});
    }

    return row;
}
