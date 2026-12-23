<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <script>
        try {
            document.documentElement.dataset.sidebar = localStorage.getItem('sidebar') ?? 'expanded';
        } catch {}
    </script>
    [[! ripple_scripts() !]]
    <link rel="stylesheet" href="/foyer/foyer.css?v=[[ filemtime(public_path('foyer/foyer.css')) ]]">
    <script type="module" src="/foyer/shell.js?v=[[ filemtime(public_path('foyer/shell.js')) ]]"></script>
    <script type="module" src="/foyer/ripple.js?v=[[ filemtime(public_path('foyer/ripple.js')) ]]"></script>
