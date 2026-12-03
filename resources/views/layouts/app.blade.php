<html lang="en" data-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Library System')</title>
    <link rel="stylesheet" href="{{ asset('css/pico.min.css') }}">
</head>

<body>
    <nav class="container">
        <ul>
            <li><strong>Library System</strong></li>
        </ul>
        <ul>
            <li><a href="{{ route('books.index') }}">Books</a></li>
        </ul>
    </nav>
    <main class="container">
        @if (session('success'))
            <article role="alert" class="alert-success">{{ session('success') }}</article>
        @endif
        @yield('content')
    </main>

</body>

</html>
