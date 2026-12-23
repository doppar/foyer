/*
 * What Ripple pages need on top of shell.js: windows that the server puts on
 * the page are opened, and messages the server left behind are shown.
 */

const openers = new WeakMap();

function openModals() {
    document.querySelectorAll('dialog[data-modal]:not([open])').forEach((modal) => {
        openers.set(modal, document.activeElement);
        modal.showModal();
    });
}

function showMessages() {
    document.querySelectorAll('[data-toast]').forEach((element) => {
        element.remove();
        window.dispatchEvent(new CustomEvent('toast', { detail: JSON.parse(element.dataset.toast) }));
    });
}

/* Fields that only matter once another field has changed */

function showChanged() {
    document.querySelectorAll('[data-shown-on-change]').forEach((field) => {
        const source = document.getElementById(field.dataset.shownOnChange);
        field.hidden = !source || source.value.trim().toLowerCase() === field.dataset.original.toLowerCase();
    });
}

document.addEventListener('input', showChanged);

/* Escape asks the server to close the window, so both keep agreeing on what is open */

document.addEventListener(
    'cancel',
    (event) => {
        if (event.target.matches?.('dialog[data-modal]')) {
            event.preventDefault();
            event.target.querySelector('[data-modal-close]')?.click();
        }
    },
    true,
);

/* Ripple leaves the focused field alone, so it is let go while a form is sent */

let submitted = null;

document.addEventListener(
    'submit',
    (event) => {
        const field = document.activeElement;

        if (event.target.closest('[data-ripple]') && field?.matches('input') && event.target.contains(field)) {
            submitted = field;
            field.blur();
        }
    },
    true,
);

function focusAgain(root) {
    const field = root.querySelector('.fy-input[aria-invalid="true"]') ?? submitted;
    submitted = null;

    if (field?.isConnected && (document.activeElement === document.body || document.activeElement === null)) {
        field.focus();
    }
}

new MutationObserver((changes) => {
    openModals();
    showMessages();

    for (const change of changes) {
        for (const node of change.removedNodes) {
            const opener = openers.get(node);

            if (opener?.isConnected && document.activeElement === document.body) opener.focus();
        }

        if (change.type === 'attributes' && !change.target.hasAttribute('data-ripple-pending')) {
            focusAgain(change.target);
        }
    }
}).observe(document.documentElement, { childList: true, subtree: true, attributes: true, attributeFilter: ['data-ripple-pending'] });

/* After a long pause the session has ended, and the page is too old to continue with */

const request = window.fetch;

window.fetch = async (...input) => {
    const response = await request(...input);
    const endpoint = document.querySelector('meta[name="ripple-update"]')?.content;

    if (endpoint && [401, 419].includes(response.status) && new URL(response.url).pathname === new URL(endpoint, location.href).pathname) {
        window.location.reload();

        return new Promise(() => {});
    }

    return response;
};

openModals();
showMessages();
