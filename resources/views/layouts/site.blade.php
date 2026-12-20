<!doctype html>
<html lang="et">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Cosmos Planetaarium')</title>
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/forms.css') }}?v={{ filemtime(public_path('css/forms.css')) }}">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="{{ route('home') }}" aria-label="Cosmos Planetaarium – avaleht">
            <img src="{{ asset('images/cosmos-logo.svg') }}" alt="Cosmos Planetaarium">
        </a>
        <nav class="primary-nav" aria-label="Põhinavigatsioon">
            <a href="{{ route('home') }}">Avaleht</a>
            <a href="{{ route('programs.index') }}">Programmid</a>
            <a href="{{ route('programs.details') }}">Detailleht</a>
            <a href="{{ route('contact.create') }}">Kontakt</a>
            <a href="{{ route('tickets.index') }}">Piletid</a>
        </nav>
        <div class="account-nav">
            @auth
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('admin.programs.index') }}">Admin</a>
                @endif
                <span>{{ auth()->user()->username }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="nav-button" type="submit">Logi välja</button>
                </form>
            @else
                <a href="{{ route('login') }}">Logi sisse</a>
                <a href="{{ route('register') }}">Loo konto</a>
            @endauth
        </div>
    </header>

    @if (session('status'))
        <div class="global-status" role="status">{{ session('status') }}</div>
    @endif
    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="footer-main">
            <section>
                <h2>Kontakt</h2>
                <p class="footer-line"><img class="footer-icon" src="{{ asset('images/location-pin.svg') }}" alt="" aria-hidden="true"><span>Põhja pst 29,<br>10415 Tallinn</span></p>
                <p class="footer-line"><img class="footer-icon" src="{{ asset('images/envelope.svg') }}" alt="" aria-hidden="true"><a href="mailto:info@cosmos.ee">info@cosmos.ee</a></p>
                <p class="footer-line"><img class="footer-icon" src="{{ asset('images/telephone.svg') }}" alt="" aria-hidden="true"><a href="tel:+3726196078">619 6078</a></p>
                <p class="footer-line"><img class="footer-icon" src="{{ asset('images/instagram.svg') }}" alt="" aria-hidden="true"><a href="https://www.instagram.com/cosmos_planetarium/">@cosmos_planetarium</a></p>
            </section>
            <section>
                <h2>Avatud</h2>
                <p>E–R&nbsp; 10:00–19:00<br>L–P&nbsp; 10:00–17:00</p>
                <p>24.12 suletud<br>1.01 suletud</p>
            </section>
        </div>
        <div class="footer-bottom">
            <span>Cosmos Planetaarium OÜ kõik õigused kaitstud</span>
            <nav aria-label="Jaluse navigatsioon">
                <a href="{{ route('home') }}">Avaleht</a>
                <a href="{{ route('programs.index') }}">Programmid</a>
                <a href="{{ route('programs.details') }}">Detailleht</a>
                <a href="{{ route('contact.create') }}">Kontakt</a>
                <a href="{{ route('tickets.index') }}">Piletid</a>
            </nav>
        </div>
    </footer>
    <script src="{{ asset('js/contact-validation.js') }}" defer></script>
</body>
</html>
