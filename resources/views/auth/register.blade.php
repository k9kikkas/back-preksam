@extends('layouts.site')

@section('title', 'Loo konto')

@section('content')
    <div class="page-heading"><p class="eyebrow">Liitu meiega</p><h1>Loo konto</h1></div>
    <form method="POST" action="{{ route('register.store') }}" class="form-card">
        @csrf
        <div class="field"><label for="username">Kasutajanimi</label><input id="username" name="username" value="{{ old('username') }}" required minlength="3" maxlength="30" autocomplete="username" class="@error('username') is-invalid @enderror" aria-invalid="@error('username') true @else false @enderror">@error('username')<p class="error-text">{{ $message }}</p>@enderror</div>
        <div class="field"><label for="email">E-post</label><input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email" class="@error('email') is-invalid @enderror" aria-invalid="@error('email') true @else false @enderror">@error('email')<p class="error-text">{{ $message }}</p>@enderror</div>
        <div class="field"><label for="password">Parool</label><input id="password" name="password" type="password" required minlength="8" autocomplete="new-password" class="@error('password') is-invalid @enderror" aria-invalid="@error('password') true @else false @enderror">@error('password')<p class="error-text">{{ $message }}</p>@enderror</div>
        <div class="field"><label for="password_confirmation">Korda parooli</label><input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password"></div>
        <button class="button" type="submit">Loo konto</button>
    </form>
@endsection
