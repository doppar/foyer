import { Link, usePage } from '@inertiajs/react';
import type { ReactNode } from 'react';
import Icon from '../components/icon';
import { initials, type SharedProps } from '../support';

/** The buttons with a data attribute are handled by shell.js. */
export default function AccountLayout({ children }: { children: ReactNode }) {
    const { url, props } = usePage<SharedProps>();
    const { site, auth, navigation } = props;
    const path = url.split('?')[0];

    return (
        <>
            <div className="fy-shell">
                <aside className="fy-sidebar" aria-label="Sidebar">
                    <div className="fy-sidebar__header">
                        <button type="button" className="fy-site" popoverTarget="account-menu" aria-label="Account menu">
                            <span className="fy-logo" aria-hidden="true">
                                {site.name.charAt(0).toUpperCase()}
                            </span>
                            <span className="fy-site__name">{site.name}</span>
                            <Icon name="caret-up-down" size={15} />
                        </button>
                    </div>
                    <div className="fy-sidebar__search">
                        <button type="button" className="fy-search" data-search-open aria-label="Quick search">
                            <Icon name="magnifying-glass" />
                            <span>Quick search…</span>
                            <kbd>
                                Ctrl <b>K</b>
                            </kbd>
                        </button>
                    </div>
                    <nav className="fy-nav" aria-label="Main">
                        {navigation.map((group, index) => (
                            <div key={index}>
                                {group.label && <p className="fy-nav__label">{group.label}</p>}
                                <ul>
                                    {group.items.map((item) => (
                                        <li key={item.href}>
                                            <Link href={item.href} className="fy-nav__link" title={item.label} aria-current={item.href === path ? 'page' : undefined}>
                                                <Icon name={item.icon} />
                                                <span>{item.label}</span>
                                            </Link>
                                        </li>
                                    ))}
                                </ul>
                            </div>
                        ))}
                    </nav>
                    <div className="fy-sidebar__footer">
                        <button type="button" className="fy-icon-button" data-sidebar-toggle aria-label="Toggle sidebar">
                            <Icon name="sidebar-simple" size={18} />
                        </button>
                    </div>
                </aside>
                <div className="fy-scrim" data-drawer-toggle />

                <div className="fy-page">
                    <header className="fy-topbar">
                        <button type="button" className="fy-icon-button fy-topbar__menu" data-drawer-toggle aria-label="Open the menu">
                            <Icon name="sidebar-simple" size={18} />
                        </button>
                        <a href="/" target="_blank" rel="noopener">
                            <Icon name="arrow-square-out" />
                            View site
                        </a>
                        {auth.user && (
                            <Link href="/profile" aria-label="Your profile">
                                <span className="fy-avatar" aria-hidden="true">
                                    {initials(auth.user.name)}
                                </span>
                                <span className="fy-topbar__name">{auth.user.name}</span>
                            </Link>
                        )}
                    </header>
                    <main className="fy-main">{children}</main>
                    <footer className="fy-footer">
                        <a href="/" target="_blank" rel="noopener">
                            View site
                        </a>
                        <Link href="/security">Security</Link>
                        <span>
                            © {new Date().getFullYear()} {site.name}
                        </span>
                    </footer>
                </div>
            </div>

            <div id="account-menu" className="fy-menu" popover="auto">
                <Link href="/profile">
                    <Icon name="user" /> Profile
                </Link>
                <Link href="/security">
                    <Icon name="shield-check" /> Security
                </Link>
                <a href="/" target="_blank" rel="noopener">
                    <Icon name="arrow-square-out" /> View site
                </a>
                <hr />
                <Link href="/logout" method="post" as="button" type="button">
                    <Icon name="sign-out" /> Log out
                </Link>
            </div>

            <dialog id="quick-search" className="fy-palette" aria-label="Quick search">
                <div className="fy-palette__field">
                    <Icon name="magnifying-glass" />
                    <input type="text" placeholder="Search pages…" aria-label="Search pages" autoComplete="off" spellCheck={false} />
                </div>
                <div className="fy-palette__list">
                    <p className="fy-palette__title">Pages</p>
                    {navigation
                        .flatMap((group) => group.items)
                        .map((item) => (
                            <Link key={item.href} href={item.href}>
                                {item.label}
                            </Link>
                        ))}
                    <p className="fy-palette__empty" hidden>
                        Nothing found
                    </p>
                </div>
            </dialog>
        </>
    );
}
