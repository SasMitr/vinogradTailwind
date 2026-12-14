import * as UI from "./UI.js";

export default class Modal
{
    width = '1200px';

    constructor() {
        this.modal = UI.modal();
        this.show();
    }

    get () {
        return this.modal;
    }

    form () {
        this.modal.querySelector('.modal-card').style.maxWidth = this.width;
        return this.modal.querySelector('form');
    }

    show() {
        document.body.appendChild(this.modal);
        document.body.style.overflow = 'hidden';
    }

    hide(){
        this.modal.remove();
        document.body.style.overflow = '';
    }

    insert(option){
        this.modal.querySelector('#modal-body').innerHTML = option.body;
        this.modal.querySelector('#modal-header').innerHTML = option.header;
    }

    getModule() {
        return this.modal.querySelector('form').getAttribute('data-modules');
    }
}
