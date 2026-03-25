<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Marketplace Katering')</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 text-gray-900">

    @include('components.navbar')

    <main class="container mx-auto px-4 py-6">
        @yield('content')
    </main>

    @include('components.footer')

</body>

</html>
