@extends('layouts.site')

@section('title', $program->name.' · Cosmos Planetaarium')

@section('content')
    <section class="simple-page-heading"><h1>Detailleht</h1></section>
    @include('programs.detail-card', ['program' => $program, 'showProgramLink' => false])
    <div class="gold-divider" aria-hidden="true"></div>
@endsection
