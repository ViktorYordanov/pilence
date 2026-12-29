import { Controller } from '@hotwired/stimulus';

/*
 * "Constellation" process steps: lights up each star as you scroll past it
 * and draws the line that connects them.
 * Wired up in templates/home/index.html.twig via data-controller="process-steps".
 */
export default class extends Controller {
    static targets = ['list', 'step', 'star', 'base', 'fill'];

    connect() {
        this.update();
        // Star positions move once the web fonts change the card heights.
        document.fonts.ready.then(() => this.update());
    }

    update() {
        // The trigger line sits just below mid-screen and slides down near the
        // end of the page, so the last step can always light up.
        const viewport = window.innerHeight;
        const scrollLeft = document.documentElement.scrollHeight - viewport - window.scrollY;
        const line = viewport * 0.6 + Math.max(0, viewport * 0.4 - scrollLeft);

        let current = -1;
        this.stepTargets.forEach((step, index) => {
            if (step.getBoundingClientRect().top + 40 < line) {
                current = index;
            }
        });

        this.stepTargets.forEach((step, index) => {
            step.classList.toggle('is-lit', index <= current);
            step.classList.toggle('is-current', index === current);
        });

        this.#drawPath(line - this.listTarget.getBoundingClientRect().top);
    }

    #drawPath(lineY) {
        const points = this.starTargets.map((star) => [
            star.offsetLeft + star.offsetParent.offsetLeft,
            star.offsetTop + star.offsetParent.offsetTop + star.offsetHeight / 2,
        ]);
        const value = points.map((point) => point.join(',')).join(' ');
        this.baseTarget.setAttribute('points', value);
        this.fillTarget.setAttribute('points', value);

        let length = 0;
        for (let i = 1; i < points.length; i++) {
            const [from, to] = [points[i - 1], points[i]];
            const progress = Math.min(1, Math.max(0, (lineY - from[1]) / (to[1] - from[1])));
            length += progress * Math.hypot(to[0] - from[0], to[1] - from[1]);
        }
        this.fillTarget.style.strokeDasharray = `${length} 99999`;
        this.fillTarget.style.opacity = length ? 1 : 0;
    }
}
