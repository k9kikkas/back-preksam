@extends('layouts.site')

@section('title', 'Logi sisse')

@section('content')
    <div class="page-heading"><p class="eyebrow">Tere tulemast tagasi</p><h1>Logi sisse</h1></div>
    <form method="POST" action="{{ route('login.store') }}" class="form-card">
        @csrf
        <div class="field"><label for="email">E-post</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="@error('email') is-invalid @enderror" aria-invalid="@error('email') true @else false @enderror">@error('email')<p class="error-text">{{ $message }}</p>@enderror</div>
        <div class="field"><label for="password">Parool</label><input id="password" name="password" type="password" required autocomplete="current-password" class="@error('password') is-invalid @enderror" aria-invalid="@error('password') true @else false @enderror">@error('password')<p class="error-text">{{ $message }}</p>@enderror</div>
        <label class="checkbox-label"><input type="checkbox" name="remember" value="1"> Jäta mind meelde</label>
        <button class="button" type="submit">Logi sisse</button>
    </form>
@endsection
