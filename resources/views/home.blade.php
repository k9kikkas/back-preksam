@extends('layouts.site')

@section('title', 'Avaleht')

@section('content')
    <section class="hero">
        <p class="eyebrow">Avasta ja osale</p>
        <h1>Leia endale sobiv programm</h1>
        <p>Vaata meie tulevasi programme ja vali endale meelepärane tegevus.</p>
        <a class="button" href="{{ route('programs.index') }}">Vaata programme</a>
    </section>
    <section class="intro-grid">
        <article class="panel"><h2>Programmid</h2><p>Kuupäevad, kestused, vanusepiirangud ja hinnad leiad programmide lehelt.</p></article>
        <article class="panel"><h2>Küsimused?</h2><p>Kirjuta meile kontaktivormi kaudu. Vastame esimesel võimalusel.</p><a href="{{ route('contact.create') }}">Võta ühendust →</a></article>
    </section>
@endsection
