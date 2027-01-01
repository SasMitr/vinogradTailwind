import Post from "#/common/fetch/post.js";
import * as handler from "#/common/handlerErrors.js";
import * as toastr from "#/common/toastr.js";

function m_create(modal) {
    try {
        // редактор подключается не на всех формах которые обслуживает модуль
        let editor = null;
        const contentTextarea = modal.get().querySelector('textarea[name="content"]');

        if (typeof CKEDITOR !== 'undefined' && contentTextarea) {
            if (CKEDITOR.instances[contentTextarea.id]) {
                CKEDITOR.instances[contentTextarea.id].destroy(true);
            }

            editor = CKEDITOR.replace(contentTextarea);
            editor.config.height = '300px';
        }

        let form = modal.form();
        form.addEventListener('submit', (e) => {
            e.preventDefault();

            const response = new Post (form.getAttribute('action'));
            response.body ({
                form: form,
                data: editor ? { content: editor.getData() } : {}
            });
            response.success = function () {
                let tr = document.createElement('tr');
                tr.setAttribute('id', 'row_' + response.data.id);
                tr.innerHTML = response.data.success;
                const tbody = document.querySelector(form.dataset.tbody || 'tbody');
                tbody.prepend(tr);

                modal.hide();
                toastr.success('Успешное добавление!');
            }
            response.error = function () {
                handler.errorsHandler(response.data.errors, form);
            }
            response.send();

        });

    } catch (e) {}
}

export default m_create;
