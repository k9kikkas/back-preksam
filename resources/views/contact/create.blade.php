@extends('layouts.site')

@section('title', 'Kontakt')

@section('content')
    <div class="page-heading"><p class="eyebrow">Oleme siin, et aidata</p><h1>Kontakt</h1></div>
    <form method="POST" action="{{ route('contact.store') }}" class="form-card" data-validate-form novalidate>
        @csrf
        <div class="field">
            <label for="name">Nimi</label>
            <input id="name" name="name" value="{{ old('name', auth()->user()?->username) }}" required maxlength="120" autocomplete="name" class="@error('name') is-invalid @enderror" aria-invalid="@error('name') true @else false @enderror">
            @error('name')<p class="error-text">{{ $message }}</p>@enderror
        </div>
        <div class="field">
            <label for="email">E-post</label>
            <input id="email" name="email" type="email" value="{{ old('email', auth()->user()?->email) }}" required maxlength="255" autocomplete="email" class="@error('email') is-invalid @enderror" aria-invalid="@error('email') true @else false @enderror">
            @error('email')<p class="error-text">{{ $message }}</p>@enderror
        </div>
        <div class="field">
            <label for="subject">Teema</label>
            <input id="subject" name="subject" value="{{ old('subject') }}" required maxlength="160" class="@error('subject') is-invalid @enderror" aria-invalid="@error('subject') true @else false @enderror">
            @error('subject')<p class="error-text">{{ $message }}</p>@enderror
        </div>
        <div class="field">
            <label for="message">Sõnum</label>
            <textarea id="message" name="message" rows="7" required maxlength="5000" class="@error('message') is-invalid @enderror" aria-invalid="@error('message') true @else false @enderror">{{ old('message') }}</textarea>
            @error('message')<p class="error-text">{{ $message }}</p>@enderror
        </div>
        <button class="button" type="submit">Saada sõnum</button>
    </form>
@endsection
