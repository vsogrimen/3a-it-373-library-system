<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Library System')</title>
    <link rel="stylesheet" href="{{ asset('css/pico.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/library.css') }}">
</head>
<body>
    <nav class="container library-nav" aria-label="Main navigation">
        <ul>
            <li><strong>Library System</strong></li>
        </ul>
        <ul>
            @auth
                <li><a href="{{ route('dashboard') }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif>Dashboard</a></li>
            @endauth
            <li><a href="{{ route('books.index') }}" @if(request()->routeIs('books.*')) aria-current="page" @endif>Books</a></li>
            @auth
                <li><a href="{{ route('loans.index') }}" @if(request()->routeIs('loans.*')) aria-current="page" @endif>Borrowing History</a></li>
            @endauth
        </ul>
        @auth
            <ul>
                <li class="library-user">Signed in as {{ auth()->user()->name }}</li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="outline" type="submit">Sign out</button>
                    </form>
                </li>
            </ul>
        @else
            <ul>
                <li><a href="{{ route('login') }}">Sign in</a></li>
                <li><a href="{{ route('register') }}">Register</a></li>
            </ul>
        @endauth
    </nav>
    <main class="container">
        @if (session('success'))
            <article role="status" class="alert-success">{{ session('success') }}</article>
        @endif
        @if ($errors->any())
            <article role="alert" class="alert-error">
                <strong>Please review the following:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </article>
        @endif
        @yield('content')
    </main>
</body>
</html>
