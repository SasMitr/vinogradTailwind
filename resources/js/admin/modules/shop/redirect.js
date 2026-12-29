import Post from "#/common/fetch/post.js";
import * as handler from "#/common/handlerErrors.js";
import * as toastr from "@/common/toastr.js";

export default function redirect (modal) {
    try {
        let form = modal.form();

        form.addEventListener('submit', (e) => {
            e.preventDefault();

            const response = new Post (form.getAttribute('action'));

            response.body ({
                form: form,
                data: {
                    _method: 'patch'
                }
            });
            response.success = function () {
                toastr.success('Успешное удаление. Сейчас произойдет перенаправление на страницу ' + response.data.success);
                setTimeout(() => {
                    window.location.href = response.data.success;
                }, 2000);
            }
            response.error = function () {
                handler.errorsHandler(response.data.errors, form);
            }
            response.send();

        });
    } catch (e) {}
}
