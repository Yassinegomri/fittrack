@props(['coach'])

@php($profil = $coach->profilCoach)

<article class="carte-coach">
    <img
        class="carte-coach__photo"
        src="{{ $profil?->urlPhoto() ?? asset('images/coach-defaut.svg') }}"
        alt="Coach {{ $coach->name }}"
        loading="lazy"
    >

    <div class="carte-coach__contenu">
        <h3>{{ $coach->name }}</h3>
        <p class="carte-coach__specialite">{{ $profil?->specialite ?? 'Coach polyvalent' }}</p>

        @if ($profil?->biographie)
            <p class="carte-coach__bio">{{ $profil->biographie }}</p>
        @endif

        <div class="carte-coach__meta">
            <span class="note" aria-label="Note de {{ number_format((float) ($profil?->note ?? 5), 1, ',', ' ') }} sur 5">
                ★ {{ number_format((float) ($profil?->note ?? 5), 1, ',', ' ') }}
            </span>
            <span>{{ $coach->programmes_count }} programme{{ $coach->programmes_count > 1 ? 's' : '' }}</span>
        </div>
    </div>
</article>
