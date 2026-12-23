#php
    $user = \Phaseolies\Support\Facades\Auth::user();
    $site = (string) config('app.name');
    $path = '/' . trim(request()->getPath(), '/');
    $toast = session()->pull('toast');
#endphp
<!DOCTYPE html>
<html lang="en" data-appearance="[[ config('foyer.appearance') ]]">
<head>
    <title>#yield('title') - [[ $site ]]</title>
    #include('foyer.partials.head')
</head>
<body class="fy">
    <div class="fy-shell">
        <aside class="fy-sidebar" aria-label="Sidebar">
            <div class="fy-sidebar__header">
                <button type="button" class="fy-site" popovertarget="account-menu" aria-label="Account menu">
                    <span class="fy-logo" aria-hidden="true">[[ mb_strtoupper(mb_substr($site, 0, 1)) ]]</span>
                    <span class="fy-site__name">[[ $site ]]</span>
                    [[! \App\Support\Icon::svg('caret-up-down', 15) !]]
                </button>
            </div>
            <div class="fy-sidebar__search">
                <button type="button" class="fy-search" data-search-open aria-label="Quick search">
                    [[! \App\Support\Icon::svg('magnifying-glass') !]]
                    <span>Quick search…</span>
                    <kbd>Ctrl <b>K</b></kbd>
                </button>
            </div>
            <nav class="fy-nav" aria-label="Main">
                #foreach (config('foyer.navigation') as $group)
                    #if ($group['label'] !== null)
                        <p class="fy-nav__label">[[ $group['label'] ]]</p>
                    #endif
                    <ul>
                        #foreach ($group['items'] as $item)
                            <li>
                                <a href="[[ $item['href'] ]]" class="fy-nav__link" title="[[ $item['label'] ]]" [[! $item['href'] === $path ? 'aria-current="page"' : '' !]] ripple:navigate>
                                    [[! \App\Support\Icon::svg($item['icon']) !]]
                                    <span>[[ $item['label'] ]]</span>
                                </a>
                            </li>
                        #endforeach
                    </ul>
                #endforeach
            </nav>
            <div class="fy-sidebar__footer">
                <button type="button" class="fy-icon-button" data-sidebar-toggle aria-label="Toggle sidebar">
                    [[! \App\Support\Icon::svg('sidebar-simple', 18) !]]
                </button>
            </div>
        </aside>
        <div class="fy-scrim" data-drawer-toggle></div>

        <div class="fy-page">
            <header class="fy-topbar">
                <button type="button" class="fy-icon-button fy-topbar__menu" data-drawer-toggle aria-label="Open the menu">
                    [[! \App\Support\Icon::svg('sidebar-simple', 18) !]]
                </button>
                <a href="/" target="_blank" rel="noopener">
                    [[! \App\Support\Icon::svg('arrow-square-out') !]]
                    View site
                </a>
                <a href="/profile" ripple:navigate aria-label="Your profile">
                    <span class="fy-avatar" aria-hidden="true">[[ \App\Support\Icon::initials($user->name) ]]</span>
                    <span class="fy-topbar__name">[[ $user->name ]]</span>
                </a>
            </header>
            <main class="fy-main">
                #yield('content')
            </main>
            <footer class="fy-footer">
                <a href="/" target="_blank" rel="noopener">View site</a>
                <a href="/security" ripple:navigate>Security</a>
                <span>© [[ date('Y') ]] [[ $site ]]</span>
            </footer>
        </div>
    </div>

    <div id="account-menu" class="fy-menu" popover>
        <a href="/profile" ripple:navigate>[[! \App\Support\Icon::svg('user') !]] Profile</a>
        <a href="/security" ripple:navigate>[[! \App\Support\Icon::svg('shield-check') !]] Security</a>
        <a href="/" target="_blank" rel="noopener">[[! \App\Support\Icon::svg('arrow-square-out') !]] View site</a>
        <hr>
        <form method="POST" action="/logout">
            #csrf
            <button type="submit">[[! \App\Support\Icon::svg('sign-out') !]] Log out</button>
        </form>
    </div>

    <dialog id="quick-search" class="fy-palette" aria-label="Quick search">
        <div class="fy-palette__field">
            [[! \App\Support\Icon::svg('magnifying-glass') !]]
            <input type="text" placeholder="Search pages…" aria-label="Search pages" autocomplete="off" spellcheck="false">
        </div>
        <div class="fy-palette__list">
            <p class="fy-palette__title">Pages</p>
            #foreach (config('foyer.navigation') as $group)
                #foreach ($group['items'] as $item)
                    <a href="[[ $item['href'] ]]" ripple:navigate>[[ $item['label'] ]]</a>
                #endforeach
            #endforeach
            <p class="fy-palette__empty" hidden>Nothing found</p>
        </div>
    </dialog>

    #if ($toast)
        <template data-toast="[[ json_encode($toast) ]]"></template>
    #endif
</body>
</html>
