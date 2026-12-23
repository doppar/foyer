import icons from './icons.json';

export type User = { name: string; email: string };

export type Device = {
    browser: string;
    platform: string;
    mobile: boolean;
    ip: string;
    current: boolean;
    seen: string;
};

export type Devices = { items: Device[]; total: number };

export type TwoFactor = { enabled: boolean; recoveryCodesLeft: number };

export type NavigationGroup = {
    label: string | null;
    items: { label: string; href: string; icon: string }[];
};

/** What the server shares with every page, see HandleFoyerRequests. */
export type SharedProps = {
    site: { name: string; logo: string; registration: boolean };
    auth: { user: User | null };
    navigation: NavigationGroup[];
};

type Events = {
    on(type: 'flash', callback: (event: CustomEvent<{ flash: Record<string, unknown> }>) => void): unknown;
    on(type: 'httpException', callback: (event: CustomEvent<{ response: { status: number } }>) => void): unknown;
};

export const iconPath = (name: string) => (icons as Record<string, string>)[name] ?? '';

export function initials(name: string) {
    const letters = name.split(/\s+/).filter(Boolean).map((word) => [...word][0]);

    return (letters.length > 2 ? [letters[0], letters.at(-1)] : letters).join('').toUpperCase();
}

export const siteName = () => document.documentElement.dataset.site ?? '';

/** Inertia puts the title into the page as HTML. */
export const pageTitle = (title: string) =>
    [title, siteName()].filter(Boolean).join(' - ').replace(/&/g, '&amp;').replace(/</g, '&lt;');

export function listen(router: unknown) {
    const events = router as Events;

    events.on('flash', (event) => {
        const { toast } = event.detail.flash;

        if (toast) window.dispatchEvent(new CustomEvent('toast', { detail: toast }));
    });

    // After a long pause the session has ended, and the page is too old to continue with.
    events.on('httpException', (event) => {
        if ([401, 419].includes(event.detail.response.status)) {
            event.preventDefault();
            window.location.reload();
        }
    });
}
