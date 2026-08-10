/**
 * Custom cursor - desktop-only enhancement.
 *
 * Uses event delegation and requestAnimationFrame.
 */
(function () {
    const cursor = document.querySelector('.custom-cursor');
    const canUseCursor = window.matchMedia('(pointer: fine) and (hover: hover)').matches;
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (!cursor || !canUseCursor || reduceMotion) {
        return;
    }

    const root = document.documentElement;
    const label = cursor.querySelector('.custom-cursor__label');

    const selectors = {
        view: '.project-wall__link',
        interactive: 'a, button, .services-list__item',
        form: 'input, textarea, select, label, [contenteditable="true"]'
    };

    let mouseX = -100;
    let mouseY = -100;
    let cursorX = mouseX;
    let cursorY = mouseY;
    let rafId = null;
    let isRunning = false;

    const setLabel = (text) => {
        if (label) {
            label.textContent = text || '';
        }
    };

    const render = () => {
        cursorX += (mouseX - cursorX) * 0.18;
        cursorY += (mouseY - cursorY) * 0.18;

        cursor.style.transform = `translate3d(${cursorX}px, ${cursorY}px, 0) translate(-50%, -50%)`;

        if (isRunning) {
            rafId = window.requestAnimationFrame(render);
        }
    };

    const start = () => {
        if (isRunning) {
            return;
        }

        isRunning = true;
        rafId = window.requestAnimationFrame(render);
    };

    const stop = () => {
        isRunning = false;

        if (rafId) {
            window.cancelAnimationFrame(rafId);
            rafId = null;
        }
    };

    const resetStates = () => {
        cursor.classList.remove('is-interactive', 'is-view', 'is-form');
        setLabel('');
    };

    const updateStateFromTarget = (target) => {
        resetStates();

        if (!(target instanceof Element)) {
            return;
        }

        if (target.closest(selectors.form)) {
            cursor.classList.add('is-form');
            return;
        }

        if (target.closest(selectors.view)) {
            cursor.classList.add('is-view');
            setLabel('Vedi');
            return;
        }

        if (target.closest(selectors.interactive)) {
            cursor.classList.add('is-interactive');
        }
    };

    root.classList.add('has-custom-cursor');

    window.addEventListener('pointermove', (event) => {
        mouseX = event.clientX;
        mouseY = event.clientY;

        cursor.classList.add('is-visible');
        start();
    }, { passive: true });

    document.addEventListener('pointerover', (event) => {
        updateStateFromTarget(event.target);
    }, { passive: true });

    document.addEventListener('pointerout', (event) => {
        const nextTarget = event.relatedTarget;

        if (nextTarget instanceof Element) {
            updateStateFromTarget(nextTarget);
            return;
        }

        resetStates();
    }, { passive: true });

    document.addEventListener('mouseleave', () => {
        cursor.classList.remove('is-visible');
        resetStates();
        stop();
    });

    document.addEventListener('mouseenter', () => {
        cursor.classList.add('is-visible');
        start();
    });

    window.addEventListener('blur', () => {
        cursor.classList.remove('is-visible');
        resetStates();
        stop();
    });

    window.addEventListener('beforeunload', () => {
        stop();
    });
}());