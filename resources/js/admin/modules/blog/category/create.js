import Post from "#/common/fetch/post.js";
import * as handler from "#/common/handlerErrors.js";
import * as toastr from "#/common/toastr.js";

function create(modal) {
    try {
        const hasCkeditor = typeof CKEDITOR !== 'undefined';
        const editor = hasCkeditor ? CKEDITOR.replace('content') : null;
        if (editor) {
            editor.config.height = '400px';
        }

        const form = modal.form();

        form.addEventListener('submit', (e) => {
            e.preventDefault();

            const response = new Post(form.getAttribute('action'));

            response.body({
                form: form,
                data: {
                    content: editor ? editor.getData() : form.elements.content.value,
                },
            });

            response.success = function () {
                const tr = document.createElement('tr');
                tr.setAttribute('id', 'row_' + response.data.id);
                tr.innerHTML = response.data.success;

                const tbody = document.querySelector(form.dataset.tbody || 'tbody');
                if (tbody) {
                    tbody.prepend(tr);
                }

                modal.hide();
                toastr.success(form.dataset.successMessage || 'Категория успешно добавлена!');
            };

            response.error = function () {
                handler.errorsHandler(response.data.errors, form);
            };

            response.send();
        });
    } catch (e) { }
}

export default create;
