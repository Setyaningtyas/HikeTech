
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="theme-color" content="#173d32">
    <meta name="description" content="HikeTech — perlengkapan yang siap menemani perjalananmu.">
    <title>@yield('title', 'HikeTech')</title>

    <link rel="stylesheet"
          href="{{ asset('assets/css/style.css') }}">
</head>
<body>

    @include('components.navbar')

    <main>
        @yield('content')
    </main>

    @include('components.footer')

    <script src="{{ asset('assets/js/script.js') }}"></script>
</body>
</html>
