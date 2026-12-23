<!DOCTYPE html>
<html lang="en" data-appearance="[[ config('foyer.appearance') ]]" data-site="[[ config('app.name') ]]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="[[ csrf_token() ]]">
    <title>[[ config('app.name') ]]</title>
    <script>
        try {
            document.documentElement.dataset.sidebar = localStorage.getItem('sidebar') ?? 'expanded';
        } catch {}
    </script>
    #vite('{{ entry }}')
    #inertiaHead
</head>
<body class="fy">
    #inertia
</body>
</html>
