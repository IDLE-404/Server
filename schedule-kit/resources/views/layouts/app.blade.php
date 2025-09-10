
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'ScheduleKit')</title>
    <link rel="stylesheet" href="css/style.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('layouts.header')

    <main>
        @yield('content')
    </main>

    <footer>
        <p>&copy; {{ date('Y') }} TDK production</p>
    </footer>
</body>
</html>
