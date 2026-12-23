/*
 * What the dashboard does in the browser, whichever frontend draws it:
 * the sidebar, quick search, messages in the corner and copy buttons.
 */

const root = document.documentElement;
const palette = () => document.getElementById('quick-search');

/* Sidebar */

function toggleSidebar() {
    const collapsed = root.dataset.sidebar !== 'collapsed';
    root.dataset.sidebar = collapsed ? 'collapsed' : 'expanded';

    try {
        localStorage.setItem('sidebar', root.dataset.sidebar);
    } catch {
        // Private windows may refuse storage. The sidebar then opens again on the next visit.
    }
}

function closeOverlays() {
    delete root.dataset.drawer;
    palette()?.close();
    document.querySelector('.fy-menu:popover-open')?.hidePopover();
}

/* Quick search */

const results = () => [...palette().querySelectorAll('a')].filter((link) => !link.hidden);

function select(link) {
    palette().querySelectorAll('a').forEach((other) => other.setAttribute('aria-selected', String(other === link)));
    link?.scrollIntoView({ block: 'nearest' });
}

function search() {
    const term = palette().querySelector('input').value.trim().toLowerCase();

    palette().querySelectorAll('a').forEach((link) => {
        link.hidden = !link.textContent.toLowerCase().includes(term);
    });

    const found = results();
    palette().querySelector('.fy-palette__title').hidden = found.length === 0;
    palette().querySelector('.fy-palette__empty').hidden = found.length > 0;
    select(found[0]);
}

function toggleSearch() {
    const dialog = palette();

    if (!dialog) return;
    if (dialog.open) return dialog.close();

    delete root.dataset.drawer;
    dialog.querySelector('input').value = '';
    dialog.showModal();
    search();
}

/* Messages */

const ICONS = {
    success: 'M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm45.66,85.66-56,56a8,8,0,0,1-11.32,0l-24-24a8,8,0,0,1,11.32-11.32L112,148.69l50.34-50.35a8,8,0,0,1,11.32,11.32Z',
    error: 'M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm-8,56a8,8,0,0,1,16,0v56a8,8,0,0,1-16,0Zm8,104a12,12,0,1,1,12-12A12,12,0,0,1,128,184Z',
};

/**
 * @param {{ title: string, description?: string, variant?: 'success' | 'error' }} message
 */
function toast({ title, description, variant = 'success' }) {
    let list = document.querySelector('.fy-toasts');

    if (!list) {
        list = document.createElement('div');
        list.className = 'fy-toasts';
        list.setAttribute('role', 'status');
        list.popover = 'manual';
        document.body.append(list);
    }

    // Opening it again puts it above a modal that was opened later.
    if (list.matches(':popover-open')) list.hidePopover();
    list.showPopover();

    const item = document.createElement('div');
    item.className = `fy-toast fy-toast--${variant}`;
    item.innerHTML = `<svg width="16" height="16" viewBox="0 0 256 256" aria-hidden="true"><path d="${ICONS[variant] ?? ICONS.success}"/></svg><div><strong></strong><p></p></div><button type="button" aria-label="Close">×</button>`;
    item.querySelector('strong').textContent = title;
    item.querySelector('p').textContent = description ?? '';

    const leave = () => {
        item.dataset.leaving = '';
        setTimeout(() => item.remove(), 300);
    };

    item.querySelector('button').addEventListener('click', leave);
    list.append(item);
    setTimeout(leave, 5000);
}

async function copy(text) {
    try {
        await navigator.clipboard.writeText(text);
        toast({ title: 'Copied' });
    } catch {
        toast({ title: 'Could not copy', description: 'Select the text and copy it by hand.', variant: 'error' });
    }
}

/* Events, on the document so they keep working when a page is replaced */

document.addEventListener('click', (event) => {
    const target = event.target instanceof Element ? event.target : null;

    if (!target) return;
    if (target.closest('[data-sidebar-toggle]')) return toggleSidebar();
    if (target.closest('[data-drawer-toggle]')) return void (root.dataset.drawer === 'open' ? delete root.dataset.drawer : (root.dataset.drawer = 'open'));
    if (target.closest('[data-search-open]')) return toggleSearch();
    if (target === palette()) return palette().close();

    const button = target.closest('[data-copy]');
    if (button) return void copy(button.dataset.copy);

    if (target.closest('.fy-sidebar a, .fy-menu a, .fy-palette a')) closeOverlays();
});

document.addEventListener('input', (event) => {
    if (palette()?.contains(event.target)) search();
});

document.addEventListener('keydown', (event) => {
    if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
        event.preventDefault();
        return toggleSearch();
    }

    if (event.key === 'Escape') delete root.dataset.drawer;
    if (!palette()?.open) return;

    const found = results();
    const current = found.findIndex((link) => link.getAttribute('aria-selected') === 'true');

    if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
        event.preventDefault();
        select(found[(current + (event.key === 'ArrowDown' ? 1 : -1) + found.length) % found.length]);
    } else if (event.key === 'Enter' && found[current]) {
        event.preventDefault();
        found[current].click();
    }
});

window.addEventListener('toast', (event) => toast(event.detail));
window.addEventListener('copy-text', (event) => copy(event.detail));
