import Post from "#/common/fetch/post.js";

export default function printOrder (item) {
    try {
        const response = new Post(item.getAttribute('data-url'));

        response.option.method = 'GET';

        response.success = function () {

            const iframe = document.createElement('iframe');
            iframe.style.cssText = 'position:fixed;width:0;height:0;border:0;visibility:hidden';

            iframe.addEventListener('load', () => {
                const win = iframe.contentWindow;
                win.addEventListener('afterprint', () => iframe.remove(), { once: true });
                win.focus();
                win.print();
                setTimeout(() => iframe.remove(), 60_000);
            }, { once: true });

            iframe.srcdoc = response.data.success;
            document.body.appendChild(iframe);
        };
        response.send();

    } catch (e) {}
}
