import * as toastr from "#/common/toastr.js";
import Post from "#/common/fetch/post.js";

function toggleStatus(item) {
    try {
        const response = new Post (item.getAttribute('data-url'));
        response.option.method = 'GET';
        response.success = function () {
            // document.querySelector('#open-link-' + data.success.id).classList.toggle("hidden");
            item.checked = !item.checked;
            toastr.success('Статус успешно переключен');
        }
        response.error = function () {
            toastr.errors(data.errors);
        }
        response.send();
    }
    catch (e) {}
}

export default toggleStatus;
