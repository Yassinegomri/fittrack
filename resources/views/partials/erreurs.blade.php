@if($errors->any())
    <div class="alerte alerte--erreur" role="alert">
        <strong>Merci de corriger {{ $errors->count() > 1 ? 'les erreurs suivantes' : 'l’erreur suivante' }} :</strong>
        <ul>
            @foreach($errors->all() as $erreur)
                <li>{{ $erreur }}</li>
            @endforeach
        </ul>
    </div>
@endif
