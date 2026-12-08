@props(['libelle', 'valeur', 'indication' => null])

<article class="statistique">
    <p class="statistique__libelle">{{ $libelle }}</p>
    <p class="statistique__valeur">{{ $valeur }}</p>
    @if ($indication)
        <p class="statistique__indication">{{ $indication }}</p>
    @endif
</article>
