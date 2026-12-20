<article class="program-detail">
    <div class="detail-heading">
        <h2>{{ $program->name }}</h2>
        <div class="detail-badges"><span>{{ $program->age_restriction }}</span><span>{{ number_format((float) $program->price, 2, ',', ' ') }} €</span></div>
        <p>{{ $program->date->format('d.m.Y') }} · {{ $program->duration }}</p>
    </div>
    <div class="detail-description">{{ $program->description }}</div>
    <div class="detail-gallery" aria-label="Programmi pildid">
        @forelse ($program->images ?? [] as $image)
            <img src="{{ Storage::disk('public')->url($image) }}" alt="{{ $program->name }}">
        @empty
            <img src="{{ asset('images/planetarium-show.jpg') }}" alt="Planetaariumi tähtede projektsioon">
        @endforelse
    </div>
    @if ($showProgramLink ?? false)
        <a class="detail-buy" href="{{ route('programs.show', $program) }}">Ava programmi detailleht →</a>
    @else
        <a class="detail-buy" href="mailto:info@cosmos.ee?subject={{ rawurlencode('Pilet: '.$program->name) }}">Küsi programmi kohta</a>
    @endif
</article>
