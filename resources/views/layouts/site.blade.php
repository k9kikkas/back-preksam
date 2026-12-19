<!doctype html>
<html lang="et">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Programmid') · Programmid</title>
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    <link rel="stylesheet" href="{{ asset('css/forms.css') }}">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="{{ route('home') }}">Programmid</a>
        <nav aria-label="Põhinavigatsioon">
            <a href="{{ route('programs.index') }}">Programmid</a>
            <a href="{{ route('contact.create') }}">Kontakt</a>
            @auth
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('admin.programs.index') }}">Admin</a>
                @endif
                <span class="nav-user">{{ auth()->user()->username }}</span>
                <form method="POST" action="{{ route('logout') }}" class="nav-form">
                    @csrf
                    <button class="link-button" type="submit">Logi välja</button>
                </form>
            @else
                <a href="{{ route('login') }}">Logi sisse</a>
                <a href="{{ route('register') }}">Loo konto</a>
            @endauth
        </nav>
    </header>

    <main class="container">
        @if (session('status'))
            <div class="notice" role="status">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>

    <footer class="site-footer">&copy; {{ date('Y') }} Programmid</footer>
    <script src="{{ asset('js/contact-validation.js') }}" defer></script>
</body>
</html>
