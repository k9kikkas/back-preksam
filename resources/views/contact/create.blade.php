@extends('layouts.site')

@section('title', 'Kontaktivorm · Cosmos Planetaarium')

@section('content')
    <section class="simple-page-heading"><h1>Kontaktivorm</h1></section>
    <section class="contact-section">
        @if ($errors->any())
            <div class="notice notice-error" role="alert"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <form method="POST" action="{{ route('contact.store') }}" class="contact-form" data-validate-form novalidate>
            @csrf
            <div class="field">
                <label class="visually-hidden" for="name">Nimi</label>
                <input id="name" name="name" placeholder="Nimi" value="{{ old('name', auth()->user()?->username) }}" required maxlength="120" autocomplete="name" class="@error('name') is-invalid @enderror" aria-invalid="@error('name') true @else false @enderror">
                @error('name')<p class="error-text">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label class="visually-hidden" for="email">Email</label>
                <input id="email" name="email" type="email" placeholder="Email" value="{{ old('email', auth()->user()?->email) }}" required maxlength="255" autocomplete="email" class="@error('email') is-invalid @enderror" aria-invalid="@error('email') true @else false @enderror">
                @error('email')<p class="error-text">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label class="visually-hidden" for="message">Sõnum</label>
                <textarea id="message" name="message" placeholder="Sõnum" rows="7" required maxlength="5000" class="@error('message') is-invalid @enderror" aria-invalid="@error('message') true @else false @enderror">{{ old('message') }}</textarea>
                @error('message')<p class="error-text">{{ $message }}</p>@enderror
            </div>
            <button class="contact-submit" type="submit">Saada</button>
        </form>
    </section>
    <div class="footer-spacer"></div>
@endsection
