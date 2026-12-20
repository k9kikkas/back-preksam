@extends('layouts.site')

@section('title', 'Piletid · Cosmos Planetaarium')

@section('content')
    <section class="simple-page-heading"><h1>Piletid</h1></section>
    <section class="ticket-section">
        <div class="ticket-table">
            <h2>Piletid</h2>
            <div class="ticket-content">
                @foreach ([
                    ['Täispilet', 16],
                    ['Sooduspilet', 13],
                    ['Koolieeliku pilet', 6],
                    ['Saatja pilet', 25],
                    ['Perepilet', 40],
                    ['Pensionär', 10],
                    ['Muuseumikaardiga pilet', 0],
                ] as [$name, $price])
                    <div class="ticket-row">
                        <span>{{ $name }}</span>
                        <span>{{ $price }}€</span>
                        <a href="mailto:info@cosmos.ee?subject={{ rawurlencode('E-pileti ost: '.$name) }}">Osta e-pilet</a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <div class="ticket-footer-gap"></div>
@endsection
