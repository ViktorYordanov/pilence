import { Controller } from '@hotwired/stimulus';

/*
 * Client reviews carousel: one review per slide, long ones are cut off
 * behind a "read more" button.
 * Slides rotate on their own, but wait while the visitor is reading.
 * Wired up in templates/_partials/_reviews.html.twig via data-controller="reviews".
 * Without JavaScript all reviews are simply listed in full.
 */
export default class extends Controller {
    static targets = ['viewport', 'track', 'slide', 'text', 'more', 'dot'];
    static values = { more: String, less: String, interval: { type: Number, default: 5000 } };

    connect() {
        this.index = 0;
        this.hovering = false;
        this.touching = false;
        this.inView = false;

        // Only rotate while the card is on screen, starting the clock when it appears.
        this.observer = new IntersectionObserver(([entry]) => {
            this.inView = entry.isIntersecting;
            this.#restartTimer();
        }, { threshold: 0.4 });
        this.observer.observe(this.viewportTarget);
        this.element.classList.add('is-ready');
        this.refresh();
        // Line wrapping changes once the web fonts are in.
        document.fonts.ready.then(() => this.refresh());
    }

    disconnect() {
        clearTimeout(this.timer);
        this.observer.disconnect();
    }

    hoverStart(event) {
        // Touch screens fake a hover on tap, which would never end.
        this.hovering = event.pointerType === 'mouse';
    }

    hoverEnd() {
        this.hovering = false;
        this.#restartTimer();
    }

    previous() {
        this.#show(this.index - 1);
    }

    next() {
        this.#show(this.index + 1);
    }

    select({ params }) {
        this.#show(params.index);
    }

    toggle({ currentTarget }) {
        const open = currentTarget.getAttribute('aria-expanded') !== 'true';
        this.#setOpen(this.moreTargets.indexOf(currentTarget), open);
        this.#fitHeight();
        this.#restartTimer();

        // After closing a long review, don't leave the visitor below the card.
        if (!open) {
            this.viewportTarget.scrollIntoView({ block: 'nearest' });
        }
    }

    // Offer "read more" only where the text really is cut off.
    refresh() {
        this.textTargets.forEach((text, index) => {
            const button = this.moreTargets[index];
            if (button.getAttribute('aria-expanded') === 'true') {
                return;
            }
            text.classList.add('is-clipped');
            button.hidden = text.scrollHeight <= text.clientHeight + 2;
        });
        this.#show(this.index);
    }

    touchStart(event) {
        this.touching = true;
        this.touchX = event.touches[0].clientX;
    }

    touchCancel() {
        this.touching = false;
        this.#restartTimer();
    }

    touchEnd(event) {
        this.touching = false;
        this.#restartTimer();
        const distance = event.changedTouches[0].clientX - this.touchX;
        if (Math.abs(distance) > 50) {
            this.#show(this.index + (distance < 0 ? 1 : -1));
        }
    }

    #show(index) {
        const count = this.slideTargets.length;
        const next = (index + count) % count;
        const changed = next !== this.index;
        if (changed) {
            this.#setOpen(this.index, false);
        }
        this.index = next;
        if (changed) {
            this.#restartTimer();
        }

        this.trackTarget.style.transform = `translateX(${-next * 100}%)`;
        this.slideTargets.forEach((slide, i) => {
            slide.inert = i !== next;
        });
        this.dotTargets.forEach((dot, i) => dot.setAttribute('aria-current', i === next));
        this.#fitHeight();
    }

    #restartTimer() {
        clearTimeout(this.timer);
        // Visitors who ask their device for less motion move through the slides themselves.
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }
        this.timer = setTimeout(() => (this.#isPaused() ? this.#restartTimer() : this.next()), this.intervalValue);
    }

    #isPaused() {
        return this.hovering
            || this.touching
            || !this.inView
            || document.hidden
            || this.moreTargets.some((button) => button.getAttribute('aria-expanded') === 'true')
            || this.element.querySelector(':focus-visible') !== null; // keyboard users
    }

    #setOpen(index, open) {
        const button = this.moreTargets[index];
        button.setAttribute('aria-expanded', open);
        button.querySelector('.reviews__more-label').textContent = open ? this.lessValue : this.moreValue;
        button.querySelector('.reviews__more-arrow').textContent = open ? '\u2191' : '\u2192';
        this.textTargets[index].classList.toggle('is-clipped', !open);
    }

    // The card is as tall as the review on screen.
    #fitHeight() {
        this.viewportTarget.style.height = `${this.slideTargets[this.index].offsetHeight}px`;
    }
}
