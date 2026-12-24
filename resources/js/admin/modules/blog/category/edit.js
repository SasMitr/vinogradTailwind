import Post from "#/common/fetch/post.js";
import * as handler from "#/common/handlerErrors.js";
import * as toastr from "#/common/toastr.js";

function edit(modal) {
    try {
        const hasCkeditor = typeof CKEDITOR !== 'undefined';
        const editor = hasCkeditor ? CKEDITOR.replace('content') : null;
        if (editor) {
            editor.config.height = '400px';
        }

        const form = modal.form();
        const id = form.getAttribute('data-id');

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
                const row = document.querySelector('#row_' + id);

                modal.hide();
                toastr.success('Обновления успешно сохранены!');

                row
                    ? row.innerHTML = response.data.success
                    : setTimeout(() => {
                        window.location.reload();
                    }, 1500);
            };

            response.error = function () {
                handler.errorsHandler(response.data.errors, form);
            };

            response.send();
        });
    } catch (e) { }
}

export default edit;
