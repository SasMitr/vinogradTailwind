import Post from "#/common/fetch/post.js";
import * as toastr from "#/common/toastr.js";

function commentDelete(modal) {
    try {
        const form = modal.form();

        form.addEventListener('submit', (e) => {
            e.preventDefault();

            const response = new Post(form.getAttribute('action'));

            response.body({
                form: form,
            });

            response.success = function () {
                modal.hide();
                toastr.success('Комментарий удалён');

                if (typeof response.data.success === 'string' && response.data.success) {
                    window.location.href = response.data.success;
                } else {
                    window.location.reload();
                }
            };

            response.send();
        });
    } catch (e) { }
}

export default commentDelete;
