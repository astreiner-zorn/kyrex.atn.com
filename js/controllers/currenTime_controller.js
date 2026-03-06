import { Controller } from "https://unpkg.com/@hotwired/stimulus?module";

export default class extends Controller {
    static targets = ["time"];
    connect() {
        this.startClock();
    }

    startClock() {
        const tick = () => {
            this.timeTarget.textContent = new Date().toLocaleTimeString("de-DE");
        };
        const now = new Date();
        const msUntilNextSecond = 1000 - now.getMilliseconds();
        setTimeout(() => {
            tick(); // exakt bei voller Sekunde starten
            setInterval(tick, 1000);
        }, msUntilNextSecond);
    }
}
