import { Controller } from "https://unpkg.com/@hotwired/stimulus?module";

export default class extends Controller {
    static targets = ["formInput", "outputName"];

    connect() {
        this.formInputTarget.addEventListener('input', () => {
            if (this.formInputTarget.value) {
                this.outputNameTarget.innerHTML = `Hallo ${this.formInputTarget.value}`;
            } else {
                this.outputNameTarget.innerHTML = '';
            }
        });
    }
}