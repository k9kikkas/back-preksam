@extends('layouts.site')

@section('title', 'Detailleht · Cosmos Planetaarium')

@section('content')
    <section class="simple-page-heading"><h1>Detailleht</h1></section>
    @forelse ($programs as $program)
        @include('programs.detail-card', ['program' => $program, 'showProgramLink' => true])
    @empty
        <section class="empty-programs"><p>Programme pole veel lisatud.</p><a href="{{ route('programs.index') }}">Vaata programme</a></section>
    @endforelse
@endsection
