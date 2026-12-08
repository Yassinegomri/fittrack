@props(['utilisateur' => null, 'taille' => 44])

@if ($utilisateur?->avatar)
    <img
        class="avatar"
        src="{{ $utilisateur->urlAvatar() }}"
        alt="Photo de {{ $utilisateur->name }}"
        width="{{ $taille }}"
        height="{{ $taille }}"
        style="--taille-avatar: {{ $taille }}px"
    >
@else
    <span
        class="avatar avatar--initiales"
        style="--taille-avatar: {{ $taille }}px"
        aria-hidden="true"
    >{{ $utilisateur?->initiale() ?? '?' }}</span>
@endif
