<!DOCTYPE html>
<html lang="en" data-appearance="[[ config('foyer.appearance') ]]">
<head>
    <title>#yield('title') - [[ config('app.name') ]]</title>
    #include('foyer.partials.head')
</head>
<body class="fy">
    <main class="fy-auth">
        #yield('content')
    </main>
</body>
</html>
