@extends('layouts.site')

@section('title', 'Programmid · Cosmos Planetaarium')

@section('content')
    <section class="simple-page-heading"><h1>Programmid</h1></section>
    <section class="program-list-section">
        <nav class="program-filters" aria-label="Filtreeri programme">
            <a class="{{ $filter === 'adult' ? 'active' : '' }}" href="{{ route('programs.index', ['filter' => 'adult']) }}">18+</a>
            <a class="{{ $filter === 'family' ? 'active' : '' }}" href="{{ route('programs.index', ['filter' => 'family']) }}">Kogu pere</a>
            <a class="{{ $filter === 'free' ? 'active' : '' }}" href="{{ route('programs.index', ['filter' => 'free']) }}">Tasuta</a>
            <a class="{{ $filter === 'paid' ? 'active' : '' }}" href="{{ route('programs.index', ['filter' => 'paid']) }}">Tasulised</a>
            <a class="{{ $filter === 'all' ? 'active' : '' }}" href="{{ route('programs.index') }}">Kõik</a>
        </nav>
        @if ($programs->isEmpty())
            <div class="empty-programs"><p>Valitud filtriga programme ei leitud.</p><a href="{{ route('programs.index') }}">Näita kõiki programme</a></div>
        @else
            <div class="program-grid listing-grid">
                @foreach ($programs as $program)
                    @include('programs.card', ['program' => $program])
                @endforeach
            </div>
            <div class="pagination">{{ $programs->links() }}</div>
        @endif
    </section>
@endsection
