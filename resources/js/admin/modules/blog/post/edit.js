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

        const editor2 = hasCkeditor ? CKEDITOR.replace('description') : null;

        const form = modal.form();
        const id = form.getAttribute('data-id');

        console.log(id);

        form.addEventListener('submit', (e) => {
            e.preventDefault();

            const response = new Post(form.getAttribute('action'));

            response.body({
                form: form,
                data: {
                    _method: 'patch',
                    content: editor ? editor.getData() : form.elements.content.value,
                    description: editor2 ? editor2.getData() : form.elements.description.value,
                },
            });

            response.success = function () {
                const row = document.querySelector('#row_' + id);
                console.log(row);
                if (row) {
                    row.innerHTML = response.data.success;
                    modal.hide();
                    toastr.success('Обновления успешно сохранены!');
                } else {
                    modal.hide();
                    toastr.success('Обновления успешно сохранены!');
                    window.location.reload();
                }
            };

            response.error = function () {
                handler.errorsHandler(response.data.errors, form);
            };

            response.send();
        });
    } catch (e) { }
}

export default edit;
