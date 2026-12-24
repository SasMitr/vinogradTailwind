import * as toastr from "#/common/toastr.js";
import * as handler from "#/common/handlerErrors.js";
import Post from "#/common/fetch/post.js";

function customerUpdate(modal) {
    try {
        // modal.width = '800px';

        let form = modal.form();
        form.addEventListener('submit', (e) => {
            e.preventDefault();

            const url = form.getAttribute('action');

            const response = new Post (url);

            response.body ({
                form: form,
                data: {
                    _method: 'patch'
                }
            });
            response.success = function () {
                document.querySelector('.customer-contact').innerHTML = response.data.success;

                modal.hide();
                toastr.success('Контактные данные обновлены');
            }
            response.error = function () {
                handler.errorsHandler(response.data.errors, form);
            }
            response.send();
        });
    } catch (e) {}
}

export default customerUpdate;
