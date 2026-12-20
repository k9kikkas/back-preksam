@extends('layouts.site')

@section('title', 'Avaleht · Cosmos Planetaarium')

@section('content')
    <section class="home-hero" style="--hero-image: url('{{ asset('images/planetarium.jpg') }}')">
        <div class="home-hero-content"><h1><span>Cosmos:</span><br>Linna planetaarium</h1></div>
    </section>
    <div class="gold-divider" aria-hidden="true"></div>

    <section class="home-about section-muted">
        <div class="content-width">
            <h2>Cosmos Planetaarium</h2>
            <p>Astuge sisse ja avastage universumi imesid. Cosmos Planetaariumis ootavad teid kaasahaaravad programmid, tähistaevas ja elamused kogu perele.</p>
            <p>Valige sobiv programm, tutvuge piletiinfoga või kirjutage meile, kui soovite külastuse kohta rohkem teada.</p>
        </div>
    </section>

    <section class="mascot-section content-width">
        <div class="mascot-copy">
            <p class="eyebrow">Meie sõber galaktikas</p>
            <h2>Kohtu meie maskotiga!</h2>
            <h3>Veenus: kosmonaut-rebane</h3>
            <p>Meie rebane Veenus kutsub sind kaasa avastusretkele tähtede sekka.</p>
        </div>
        <img class="mascot-image" src="{{ asset('images/fox-cosmonaut.png') }}" alt="Veenus, Cosmosi kosmonaut-rebane">
    </section>

    <section class="home-programs section-muted">
        <div class="content-width">
            <div class="section-title-row"><h2>Uusimad programmid</h2><a href="{{ route('programs.index') }}">Kõik programmid →</a></div>
            @if ($programs->isEmpty())
                <p>Uued programmid lisame peagi.</p>
            @else
                <div class="program-grid home-program-grid">
                    @foreach ($programs as $program)
                        @include('programs.card', ['program' => $program])
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="faq-section content-width">
        <h2>Uudised</h2>
        <details><summary>Kuidas pileteid osta?</summary><p>Vaata piletite hindu ja võta pileti ostmiseks meiega ühendust e-posti teel.</p></details>
        <details><summary>Kus Cosmos Planetaarium asub?</summary><p>Asume aadressil Põhja pst 29, Tallinn.</p></details>
        <details><summary>Kuidas programmile registreerida?</summary><p>Vaata programmide lehelt sobivat kuupäeva ja kirjuta meile kontaktivormi kaudu.</p></details>
        <details><summary>Kas planetaarium sobib kogu perele?</summary><p>Programmi vanusepiirangu leiad iga programmi juurest.</p></details>
    </section>

    <a class="map-banner" href="https://maps.google.com/?q=P%C3%B5hja+puiestee+29%2C+Tallinn" target="_blank" rel="noopener noreferrer" aria-label="Ava asukoht Google Mapsis">
        <img src="{{ asset('images/map.png') }}" alt="Cosmos Planetaariumi asukoha kaart Tallinnas">
        <span class="map-callout"><strong>Astu läbi!</strong><span>Ava Google Maps →</span></span>
        <span class="map-pin"><span>Cosmos</span><i class="map-pin-mark" aria-hidden="true"></i></span>
    </a>
    <div class="gold-divider" aria-hidden="true"></div>
@endsection
