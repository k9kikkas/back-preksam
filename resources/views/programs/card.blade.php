<article class="program-card">
    <a class="program-card-link" href="{{ route('programs.show', $program) }}">
        <div class="program-card-image-wrap">
            <img class="program-card-image" src="{{ $program->images ? Storage::disk('public')->url($program->images[0]) : asset('images/planetarium-show.jpg') }}" alt="{{ $program->name }}">
            <span class="program-badge">{{ $program->age_restriction }}</span>
            @if ((float) $program->price === 0.0)<span class="program-badge badge-secondary">Tasuta</span>@endif
        </div>
        <div class="program-card-body">
            <h3>{{ $program->name }}</h3>
            <p>{{ \Illuminate\Support\Str::limit($program->description, 90) }}</p>
            <div class="card-meta"><span>{{ $program->date->format('d.m.Y') }}</span><strong>{{ number_format((float) $program->price, 2, ',', ' ') }} €</strong></div>
        </div>
    </a>
</article>
