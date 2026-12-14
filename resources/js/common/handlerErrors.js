export function errorFormField (selector, items, form)
{
    try {
        let input = form.querySelector('[name="' + selector + '"]');

        selector = selector.split('[').join('_').split(']').join('');

        if(items){
            let errorsBlock = getErrorsList(selector + '-block', items);
            form.querySelector('#' + selector + '-block').append(errorsBlock);
            input.classList.add('border-red-400');
        }
    } catch (e) {}
}

export function errorsHandler(errors, form)
{
    if (!errors) return;
    const fieldList = Object.keys(errors);

    document.querySelectorAll('.errors-item').forEach((errorList) => {
        // Находим инпут внутри общего родителя (<div id="...-block">)
        const input = errorList.parentElement?.querySelector('input');

        if (input) {
            input.classList.remove('border-red-400');
        }

        // Удаляем сам <ul> с ошибками
        errorList.remove();
    });

    for (let item in fieldList) {

        const field = fieldList[item];

        const selector = (field) => field.replace(/\.([^\.]+)/g, '[$1]');

        errorFormField (selector(field), errors[field], form);
    }
}

function getErrorsList(className, items)
{
    const ul = document.createElement('ul');
    ul.classList.add(className, 'errors-item', 'text-sm', 'text-red-600', 'space-y-1', 'mt-2');
    let li = null;
    items.forEach(function(item) {
        li = document.createElement('li');
        li.textContent = item;
        ul.appendChild(li);
    });
    return ul;
}
