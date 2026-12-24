import Post from "#/common/fetch/post.js";
import Modal from '#/common/modal.js'

import redirect from "./shop/redirect.js";

import create from "./shop/product/create.js";
import edit from "./shop/product/edit.js";

import blogPostCreate from "./blog/post/create.js";
import blogPostEdit from "./blog/post/edit.js";
import blogCategoryCreate from "./blog/category/create.js";
import blogCategoryEdit from "./blog/category/edit.js";
import commentEdit from "./comment/edit.js";
import commentDelete from "./comment/delete.js";

import m_create from "./shop/modification/m_create.js";
import m_edit from "./shop/modification/m_edit.js";

import deliveryUpdate from "./shop/order/deliveryUpdate.js";
import customerUpdate from "./shop/order/customerUpdate.js";
import createOrder from "./shop/order/createOrder.js";
import addItemOrder from "./shop/order/addItemOrder.js";

import addModificationForProduct from "./shop/product-modification/addModificationForProduct.js";


export default function modalControl(element) {

    try {
        const modal = new Modal ();

        const response = new Post (element.getAttribute('href'));
        response.option.method = 'GET';
        response.success = function () {

            modal.insert({
                body: response.data.success.body,
                header: response.data.success.header
            });

            switch (modal.getModule()) {
                case 'redirect':
                    redirect(modal.setWidth('700px'));
                    break;
                case 'create':
                    create(modal.setWidth('1200px'));
                    break;
                case 'edit':
                    edit(modal.setWidth('1200px'));
                    break;
                case 'blogPostCreate':
                    blogPostCreate(modal.setWidth('1200px'));
                    break;
                case 'blogPostEdit':
                    blogPostEdit(modal.setWidth('1200px'));
                    break;
                case 'blogCategoryCreate':
                    blogCategoryCreate(modal.setWidth('800px'));
                    break;
                case 'blogCategoryEdit':
                    blogCategoryEdit(modal.setWidth('800px'));
                    break;
                case 'commentEdit':
                    commentEdit(modal.setWidth('700px'));
                    break;
                case 'commentDelete':
                    commentDelete(modal.setWidth('500px'));
                    break;
                case 'addModificationForProduct':
                    addModificationForProduct(modal.setWidth('700px'));
                    break;
                case 'm_create':
                    m_create(modal.setWidth('700px'));
                    break;
                case 'm_edit':
                    m_edit(modal.setWidth('700px'));
                    break;
                case 'deliveryUpdate':
                    deliveryUpdate(modal.setWidth('700px'));
                    break;
                case 'customerUpdate':
                    customerUpdate(modal.setWidth('700px'));
                    break;
                case 'createOrder':
                    createOrder(modal.setWidth('700px'));
                    break;
                case 'addItemOrder':
                    datatablesInit();

                    //    Навешиваем событие и отдаем в функцию обработчик что бы можно было отменить событие
                    //    (предотвращение клонирования событий)
                    modal.setWidth('1200px');
                    modal.form().addEventListener('click', addItemOrder);
                    // modal.get().addEventListener('click', addItemOrder);
                    break;
            }

            modal.get().querySelector('#ok-btn').onclick = function () {
                removeEventListener('click', addItemOrder); //   отменяем обработчик
                modal.hide();
            };
        }
        response.send();

        //  Закрытие окна по клику на подложку, если понадобится
        // window.onclick = function (e) {
        //     if (e.target == modal) {
        //         modal.style.display = 'none';
        //     }
        // }

    } catch (err) {
        console.error(err);
    }
}

function datatablesInit() {
    new simpleDatatables.DataTable('#myTable', {
        searchable: true,
        perPage: 20,
        perPageSelect: [20, 40, 60, ["Все", -1]],
        fixedColumns: false,
        columns: [
            {
                select: 0,
                sort: "asc"
            },
            {
                select: 1,
                sortable: false,
            }
        ],
        labels: {
            placeholder: "Поиск...",
            perPage: "",
            info: "",
            noResults: "Ничего не найдено",
        }
    });
}
