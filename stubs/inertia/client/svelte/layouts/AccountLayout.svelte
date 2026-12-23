<script lang="ts">
    import { Link, usePage } from '@inertiajs/svelte';
    import type { Snippet } from 'svelte';
    import Icon from '../components/Icon.svelte';
    import { initials, type SharedProps } from '../support';

    /** The buttons with a data attribute are handled by shell.js. */
    let { children }: { children: Snippet } = $props();

    const page = usePage<SharedProps>();
    const site = $derived(page.props.site);
    const user = $derived(page.props.auth.user);
    const navigation = $derived(page.props.navigation);
    const path = $derived(page.url.split('?')[0]);
</script>

<div class="fy-shell">
    <aside class="fy-sidebar" aria-label="Sidebar">
        <div class="fy-sidebar__header">
            <button type="button" class="fy-site" popovertarget="account-menu" aria-label="Account menu">
                <span class="fy-logo" aria-hidden="true">{site.name.charAt(0).toUpperCase()}</span>
                <span class="fy-site__name">{site.name}</span>
                <Icon name="caret-up-down" size={15} />
            </button>
        </div>
        <div class="fy-sidebar__search">
            <button type="button" class="fy-search" data-search-open aria-label="Quick search">
                <Icon name="magnifying-glass" />
                <span>Quick search…</span>
                <kbd>Ctrl <b>K</b></kbd>
            </button>
        </div>
        <nav class="fy-nav" aria-label="Main">
            {#each navigation as group, index (index)}
                <div>
                    {#if group.label}<p class="fy-nav__label">{group.label}</p>{/if}
                    <ul>
                        {#each group.items as item (item.href)}
                            <li>
                                <Link href={item.href} class="fy-nav__link" title={item.label} aria-current={item.href === path ? 'page' : undefined}>
                                    <Icon name={item.icon} />
                                    <span>{item.label}</span>
                                </Link>
                            </li>
                        {/each}
                    </ul>
                </div>
            {/each}
        </nav>
        <div class="fy-sidebar__footer">
            <button type="button" class="fy-icon-button" data-sidebar-toggle aria-label="Toggle sidebar">
                <Icon name="sidebar-simple" size={18} />
            </button>
        </div>
    </aside>
    <div class="fy-scrim" data-drawer-toggle></div>

    <div class="fy-page">
        <header class="fy-topbar">
            <button type="button" class="fy-icon-button fy-topbar__menu" data-drawer-toggle aria-label="Open the menu">
                <Icon name="sidebar-simple" size={18} />
            </button>
            <a href="/" target="_blank" rel="noopener"><Icon name="arrow-square-out" />View site</a>
            {#if user}
                <Link href="/profile" aria-label="Your profile">
                    <span class="fy-avatar" aria-hidden="true">{initials(user.name)}</span>
                    <span class="fy-topbar__name">{user.name}</span>
                </Link>
            {/if}
        </header>
        <main class="fy-main">{@render children()}</main>
        <footer class="fy-footer">
            <a href="/" target="_blank" rel="noopener">View site</a>
            <Link href="/security">Security</Link>
            <span>© {new Date().getFullYear()} {site.name}</span>
        </footer>
    </div>
</div>

<div id="account-menu" class="fy-menu" popover="auto">
    <Link href="/profile"><Icon name="user" /> Profile</Link>
    <Link href="/security"><Icon name="shield-check" /> Security</Link>
    <a href="/" target="_blank" rel="noopener"><Icon name="arrow-square-out" /> View site</a>
    <hr />
    <Link href="/logout" method="post" as="button" type="button"><Icon name="sign-out" /> Log out</Link>
</div>

<dialog id="quick-search" class="fy-palette" aria-label="Quick search">
    <div class="fy-palette__field">
        <Icon name="magnifying-glass" />
        <input type="text" placeholder="Search pages…" aria-label="Search pages" autocomplete="off" spellcheck="false" />
    </div>
    <div class="fy-palette__list">
        <p class="fy-palette__title">Pages</p>
        {#each navigation.flatMap((group) => group.items) as item (item.href)}
            <Link href={item.href}>{item.label}</Link>
        {/each}
        <p class="fy-palette__empty" hidden>Nothing found</p>
    </div>
</dialog>
