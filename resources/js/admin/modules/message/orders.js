import Post from "#/common/fetch/post.js";
import Modal from "#/common/modal.js";

export default function messageOrders(element) {
    try {
        const url = element.dataset.url;

        if (!url) {
            return;
        }

        const response = new Post(url);
        response.option.method = 'GET';

        response.success = function () {
            const modal = new Modal();

            modal.insert({
                body: response.data.success.body,
                header: response.data.success.header
            });
            modal.setWidth('1200px');

            modal.get().querySelector('#ok-btn').onclick = function () {
                modal.hide();
            };
        };

        response.send();
    } catch (e) {}
}
