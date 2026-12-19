@extends('layouts.site')

@php($isEditing = $program->exists)

@section('title', $isEditing ? 'Muuda programmi' : 'Tee uus programm')

@section('content')
    <div class="page-heading"><p class="eyebrow">Admin · Programmid</p><h1>{{ $isEditing ? 'Muuda programmi' : 'Tee uus programm' }}</h1></div>
    @if ($errors->any())
        <div class="notice notice-error" role="alert"><strong>Kontrolli vormi välju:</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <form method="POST" action="{{ $isEditing ? route('admin.programs.update', $program) : route('admin.programs.store') }}" enctype="multipart/form-data" class="form-card">
        @csrf
        @if ($isEditing) @method('PUT') @endif
        <div class="field"><label for="name">Nimi</label><input id="name" name="name" value="{{ old('name', $program->name) }}" required maxlength="180" class="@error('name') is-invalid @enderror" aria-invalid="@error('name') true @else false @enderror">@error('name')<p class="error-text">{{ $message }}</p>@enderror</div>
        <div class="field"><label for="description">Kirjeldus</label><textarea id="description" name="description" rows="6" required maxlength="10000" class="@error('description') is-invalid @enderror" aria-invalid="@error('description') true @else false @enderror">{{ old('description', $program->description) }}</textarea>@error('description')<p class="error-text">{{ $message }}</p>@enderror</div>
        @if ($program->images)
            <fieldset class="field"><legend>Praegused pildid</legend><div class="existing-images">
                @foreach ($program->images as $image)
                    <label class="image-choice"><img src="{{ Storage::disk('public')->url($image) }}" alt=""><span><input type="checkbox" name="remove_images[]" value="{{ $image }}"> Eemalda</span></label>
                @endforeach
            </div></fieldset>
        @endif
        <div class="field"><label for="images">Pildid</label><input id="images" name="images[]" type="file" accept="image/jpeg,image/png,image/webp" multiple class="@error('images') is-invalid @enderror @error('images.*') is-invalid @enderror" aria-invalid="@error('images') true @else false @enderror"> <small>JPG, PNG või WebP; kuni 10 pilti, igaüks kuni 5 MB. Uued pildid lisatakse olemasolevatele.</small>@error('images')<p class="error-text">{{ $message }}</p>@enderror @error('images.*')<p class="error-text">{{ $message }}</p>@enderror</div>
        <div class="field"><label for="date">Kuupäev</label><input id="date" name="date" type="date" value="{{ old('date', $program->date?->format('Y-m-d')) }}" required class="@error('date') is-invalid @enderror" aria-invalid="@error('date') true @else false @enderror">@error('date')<p class="error-text">{{ $message }}</p>@enderror</div>
        <div class="field"><label for="duration">Kestus</label><input id="duration" name="duration" value="{{ old('duration', $program->duration) }}" required maxlength="100" placeholder="nt 2 tundi" class="@error('duration') is-invalid @enderror" aria-invalid="@error('duration') true @else false @enderror">@error('duration')<p class="error-text">{{ $message }}</p>@enderror</div>
        <div class="field"><label for="age_restriction">Vanusepiirang</label><input id="age_restriction" name="age_restriction" value="{{ old('age_restriction', $program->age_restriction) }}" required maxlength="80" placeholder="nt 6+" class="@error('age_restriction') is-invalid @enderror" aria-invalid="@error('age_restriction') true @else false @enderror">@error('age_restriction')<p class="error-text">{{ $message }}</p>@enderror</div>
        <div class="field"><label for="price">Hind (€)</label><input id="price" name="price" type="number" min="0" max="999999.99" step="0.01" value="{{ old('price', $program->price) }}" required class="@error('price') is-invalid @enderror" aria-invalid="@error('price') true @else false @enderror">@error('price')<p class="error-text">{{ $message }}</p>@enderror</div>
        <div class="actions"><button class="button" type="submit">{{ $isEditing ? 'Salvesta muudatused' : 'Loo programm' }}</button><a class="button button-secondary" href="{{ route('admin.programs.index') }}">Tagasi</a></div>
    </form>
@endsection
