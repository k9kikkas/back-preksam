@extends('layouts.site')

@section('title', 'Programmid')

@section('content')
    <div class="page-heading">
        <p class="eyebrow">Tule osalema</p>
        <h1>Programmid</h1>
    </div>

    @if ($programs->isEmpty())
        <div class="panel"><p>Programme pole veel lisatud.</p></div>
    @else
        <div class="program-grid">
            @foreach ($programs as $program)
                <article class="program-card">
                    @if ($program->images)
                        <img src="{{ Storage::disk('public')->url($program->images[0]) }}" alt="{{ $program->name }}" class="program-image">
                    @else
                        <div class="image-placeholder" aria-hidden="true">Programm</div>
                    @endif
                    <div class="program-body">
                        <h2>{{ $program->name }}</h2>
                        <p>{{ $program->description }}</p>
                        <dl class="program-details">
                            <div><dt>Kuupäev</dt><dd>{{ $program->date->format('d.m.Y') }}</dd></div>
                            <div><dt>Kestus</dt><dd>{{ $program->duration }}</dd></div>
                            <div><dt>Vanusepiirang</dt><dd>{{ $program->age_restriction }}</dd></div>
                            <div><dt>Hind</dt><dd>{{ number_format((float) $program->price, 2, ',', ' ') }} €</dd></div>
                        </dl>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="pagination">{{ $programs->links() }}</div>
    @endif
@endsection
